<?php

namespace App\Models;

use App\Enums\DurationUnit;
use App\Enums\ExperienceLevel;
use App\Enums\MaterialsProvider;
use App\Enums\PayType;
use App\Enums\RequestStatus;
use App\Enums\WorkSetup;
use App\Support\Industries;
use App\Support\PhilippineAddress;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ServiceRequest extends Model
{
    // user_id, status, and published_at are set explicitly by the controller, never mass-assigned.
    protected $fillable = [
        'industry', 'tasks', 'location', 'description', 'scheduled_at', 'price',
        'title', 'industry_id', 'other_task', 'experience_level', 'work_setup',
        'region_code', 'area_code', 'city_code', 'barangay_code', 'street',
        'latitude', 'longitude',
        'duration_value', 'duration_unit', 'workers_needed', 'pay_type', 'materials',
        'provides_meals', 'provides_transport',
    ];

    protected $attributes = ['workers_needed' => 1, 'status' => 'open'];

    protected function casts(): array
    {
        return [
            'tasks' => 'array', 'scheduled_at' => 'datetime', 'published_at' => 'datetime', 'price' => 'decimal:2',
            'experience_level' => ExperienceLevel::class, 'work_setup' => WorkSetup::class,
            'duration_unit' => DurationUnit::class, 'pay_type' => PayType::class,
            'materials' => MaterialsProvider::class, 'status' => RequestStatus::class,
            'duration_value' => 'integer', 'workers_needed' => 'integer',
            'provides_meals' => 'boolean', 'provides_transport' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Open jobs from other accounts that have not started. scheduled_at holds Philippine wall-clock time.
    public function scopeAvailableTo(Builder $query, User $user): void
    {
        $query->where('status', RequestStatus::Open)->where('user_id', '!=', $user->id)
            ->where('scheduled_at', '>', self::manilaNow());
    }

    // An open job expires at its start time and is public again once the employer sets a later one.
    public function scopeNotExpired(Builder $query): void
    {
        $query->where(fn (Builder $query) => $query->where('status', '!=', RequestStatus::Open)
            ->orWhere('scheduled_at', '>', self::manilaNow()));
    }

    public function scopeExpired(Builder $query): void
    {
        $query->where('status', RequestStatus::Open)->where('scheduled_at', '<=', self::manilaNow());
    }

    public function isExpired(): bool
    {
        return $this->status === RequestStatus::Open && $this->scheduled_at
            && $this->scheduled_at->format('Y-m-d H:i:s') <= self::manilaNow();
    }

    public function statusLabel(): string
    {
        return $this->isExpired() ? 'Expired' : $this->status->label();
    }

    public function statusIcon(): string
    {
        return match (true) {
            $this->isExpired() => 'event_busy',
            $this->status === RequestStatus::Closed => 'lock',
            default => 'radio_button_checked',
        };
    }

    private static function manilaNow(): string
    {
        return now('Asia/Manila')->format('Y-m-d H:i:s');
    }

    public function industryRecord(): BelongsTo
    {
        return $this->belongsTo(Industry::class, 'industry_id');
    }

    // Named jobTasks because the legacy `tasks` JSON column still exists on this table.
    public function jobTasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class, 'service_request_task');
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'service_request_skill');
    }

    public function taskNames(): array
    {
        if (!$this->jobTasks->count()) {
            return $this->tasks ?? [];
        }

        return $this->jobTasks->map(fn (Task $task) => $task->name === Task::OTHERS && $this->other_task
            ? 'Others: '.$this->other_task : $task->name)->all();
    }

    // Without the street; old posts saved before address codes keep their typed location text.
    public function place(): string
    {
        if ($this->work_setup === WorkSetup::Online) {
            return 'Online';
        }
        if (!$this->region_code) {
            return (string) $this->location;
        }

        return PhilippineAddress::display([
            'region' => $this->region_code, 'area' => $this->area_code,
            'city' => $this->city_code, 'barangay' => $this->barangay_code,
        ]) ?: (string) $this->location;
    }

    // Old posts have typed location text that may hold an exact address, so it is not shown to other accounts.
    public function publicPlace(): string
    {
        return $this->work_setup === WorkSetup::Online || $this->region_code ? $this->place() : 'On-site';
    }

    // Other accounts see the exact pin, but never the street.
    public function mapArea(): ?array
    {
        if ($this->work_setup === WorkSetup::Online) {
            return null;
        }
        if ($this->latitude === null || $this->longitude === null) {
            $boundary = PhilippineAddress::barangayBoundary($this->barangay_code);

            return $boundary ? ['pinned' => false, 'boundary' => $boundary] : null;
        }

        return ['pinned' => true, 'latitude' => (float) $this->latitude, 'longitude' => (float) $this->longitude];
    }

    public function details(): array
    {
        $provided = fn (?bool $value) => $value === null ? null : ($value ? 'Provided' : 'Not provided');

        return array_filter([
            'Description' => $this->description,
            'Skills' => $this->skills->pluck('name')->implode(', '),
            'Experience' => $this->experience_level?->label(),
            'Tools and materials' => $this->materials?->label(),
            'Meals' => $provided($this->provides_meals),
            'Transportation' => $provided($this->provides_transport),
        ], 'filled');
    }

    public function payLabel(): string
    {
        return '₱'.number_format((float) $this->price, 2).' '.($this->pay_type ?? PayType::Fixed)->unit();
    }

    public function postedLabel(): ?string
    {
        if (!$this->published_at) {
            return null;
        }

        return $this->published_at->gt(now()->subMinute()) ? 'Posted just now' : 'Posted '.$this->published_at->diffForHumans();
    }

    public function durationLabel(): ?string
    {
        return $this->duration_value && $this->duration_unit ? $this->duration_unit->label($this->duration_value) : null;
    }

    // The default photo route is owner-only; pages for other accounts pass their own route.
    public function coverImageUrl(string $imageRoute = 'employer.requests.image', array $parameters = []): string
    {
        return $this->image_path
            ? route($imageRoute, [...$parameters, $this])
            : Industries::cover($this->industryRecord?->code ?? $this->industry);
    }
}
