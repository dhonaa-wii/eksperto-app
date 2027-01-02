<?php

namespace App\Models;

use App\Notifications\VerifyEmailCode;
use App\Support\PersonalProfilePhoto;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'verification_digest',
        'setup_answers',
        'organization_rejection_reason',
        'application_review',
        'google_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_admin' => 'boolean',
            'password' => 'hashed',
            'setup_answers' => 'encrypted:array',
            'organization_rejection_reason' => 'encrypted',
            'application_review' => 'encrypted:array',
        ];
    }

    public function bookmarkedJobs(): BelongsToMany
    {
        return $this->belongsToMany(ServiceRequest::class, 'job_bookmarks');
    }

    public function hasCompletedSetup(): bool
    {
        return $this->setup_completed_at && match ($this->account_type) {
            'company' => $this->company_verification_status !== null,
            'institution' => $this->institution_verification_status !== null,
            default => true,
        };
    }

    public function canReturnToEmployer(): bool
    {
        $answers = $this->setup_answers ?? [];

        return !$this->is_admin && $this->account_type === 'personal' && !$this->setup_completed_at
            && ($answers['mode'] ?? null) === 'job_seeker' && !empty($answers['completed_modes']['employer'])
            && $this->employer_verification_status === 'verified';
    }

    public function needsEmailVerification(): bool
    {
        return config('auth.email_verification_required') && !$this->hasVerifiedEmail();
    }

    public function homeRoute(): string
    {
        if ($this->needsEmailVerification()) {
            return 'verification.notice';
        }
        if ($this->is_admin) {
            return 'admin.dashboard';
        }
        if (!$this->hasCompletedSetup()) {
            return 'account.setup';
        }
        if ($this->account_type === 'company' && $this->company_verification_status !== 'verified') {
            return 'company.pending';
        }
        if ($this->account_type === 'institution' && $this->institution_verification_status !== 'verified') {
            return 'institution.pending';
        }

        if ($this->account_type === 'personal' && ($this->setup_answers['mode'] ?? null) === 'employer'
            && in_array($this->employer_verification_status, ['pending', 'returned', 'rejected'], true)) {
            return 'employer.pending';
        }

        if (in_array($this->account_type, ['company', 'institution'], true)) {
            return 'employer.dashboard';
        }

        return $this->account_type === 'personal' ? match ($this->setup_answers['mode'] ?? null) {
            'job_seeker' => 'jobseeker.dashboard',
            'employer' => 'employer.dashboard',
            default => 'account',
        } : 'account';
    }

    public function canAccessEmployerProfile(): bool
    {
        if ($this->is_admin || $this->needsEmailVerification() || !$this->hasCompletedSetup()) {
            return false;
        }

        return match ($this->account_type) {
            'personal' => $this->homeRoute() === 'employer.dashboard',
            'company' => $this->company_verification_status === 'verified',
            'institution' => $this->institution_verification_status === 'verified',
            default => false,
        };
    }

    public function scopeEmployersWithStatus(\Illuminate\Database\Eloquent\Builder $query, string ...$statuses): void
    {
        $query->where('is_admin', false)->where(function ($query) use ($statuses) {
            foreach (['company' => 'company', 'institution' => 'institution', 'personal' => 'employer'] as $type => $prefix) {
                $query->orWhere(fn ($match) => $match->where('account_type', $type)->whereIn($prefix.'_verification_status', $statuses));
            }
        });
    }

    public function isVerifiedEmployer(): bool
    {
        return !$this->is_admin && $this->{$this->verificationColumn()} === 'verified';
    }

    public function employerDisplayName(): string
    {
        $names = $this->employerNames();

        return ($names[$this->employerOrganization().'_name'] ?? null) ?: reset($names);
    }

    // The photo that stands for this employer: a logo for organizations, a portrait for individuals.
    public function employerPhotoKind(): ?string
    {
        if ($this->employerOrganization()) {
            return isset($this->setup_answers['employer_media']['logo']) ? 'logo' : null;
        }

        return PersonalProfilePhoto::path($this) ? 'portrait' : null;
    }

    public function verificationColumn(): string
    {
        return match ($this->account_type) {
            'company', 'institution' => $this->account_type,
            default => 'employer',
        }.'_verification_status';
    }

    public function employerOrganization(): ?string
    {
        return match ($this->account_type) {
            'company', 'institution' => $this->account_type,
            'personal' => ($this->setup_answers['owns_business'] ?? null) === 'yes' ? 'business' : null,
            default => null,
        };
    }

    public function reviewDocuments(): array
    {
        return match ($this->account_type) {
            'company' => \App\Support\AccountSetup::COMPANY_DOCUMENTS,
            'institution' => ['authorization_proof'],
            'personal' => ($this->setup_answers['owns_business'] ?? null) === 'yes'
                ? ['business_permit', 'id_photo'] : ['id_photo'],
            default => [],
        };
    }

    public function employerNames(): array
    {
        $entity = $this->employerOrganization();
        $answers = $this->setup_answers ?? [];
        $person = $this->account_type === 'personal' ? 'name' : 'representative_name';
        $names = [$person => ($person === 'name' ? ($answers['employer_name'] ?? null) : null)
            ?? $answers[$person] ?? $this->name];
        if ($entity) {
            $names[$entity.'_name'] = $answers[$entity.'_name'] ?? '';
        }

        return $names;
    }

    public function applicationSubmittedAt(): ?string
    {
        return $this->account_type === 'personal'
            ? ($this->setup_answers['employer_submitted_at'] ?? null)
            : $this->setup_completed_at;
    }

    public function applicationResubmittedAt(): ?string
    {
        return collect($this->application_review['history'] ?? [])->where('event', 'resubmitted')->last()['at'] ?? null;
    }

    public function reviewSubmissionDate(): ?string
    {
        $submitted = $this->setup_answers['name_review']['submitted_at']
            ?? $this->applicationResubmittedAt() ?? $this->applicationSubmittedAt();

        return $submitted ? \Illuminate\Support\Carbon::parse($submitted)->timezone('Asia/Manila')->format('M j, Y') : null;
    }

    public function verificationDigest(string $code): string
    {
        return hash_hmac('sha256', $this->id.'|'.$this->email.'|'.$code, config('app.key'));
    }

    public function sendEmailVerificationNotification(): void
    {
        if (!$this->needsEmailVerification()) {
            return;
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->forceFill([
            'verification_digest' => $this->verificationDigest($code),
            'verification_expires_at' => now()->addMinutes(10),
        ])->save();
        $this->notify(new VerifyEmailCode($code));
    }
}
