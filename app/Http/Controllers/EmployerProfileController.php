<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\AccountSetup;
use App\Support\Industries;
use App\Support\PersonalProfilePhoto;
use App\Support\PhilippineAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EmployerProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        abort_unless($user->canAccessEmployerProfile(), 403);
        $organization = $user->employerOrganization();
        $answers = $user->setup_answers ?? [];
        $tab = $request->query('tab', 'overview');
        if ($tab === 'photos') {
            return redirect()->route('employer.profile');
        }
        abort_unless(in_array($tab, ['overview', 'verification'], true), 404);
        $industry = Industries::label($answers['industry'] ?? null);
        $address = $organization === 'business'
            ? PhilippineAddress::businessDisplay($answers) : PhilippineAddress::display($answers);
        $status = $user->{($user->account_type === 'personal' ? 'employer' : $user->account_type).'_verification_status'};

        return response()->view('employer.profile', compact('user', 'organization', 'answers', 'tab', 'industry', 'address', 'status'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function edit(Request $request)
    {
        $user = $request->user();
        abort_unless($user->canAccessEmployerProfile(), 403);
        $organization = $user->employerOrganization();
        $answers = ($user->setup_answers ?? []) + ['mobile' => $user->mobile];
        if ($organization === 'business') {
            $answers = array_diff_key($answers, array_flip(PhilippineAddress::BUSINESS_FIELDS))
                + PhilippineAddress::businessFields($answers);
        }
        $names = $user->employerNames();
        $answers = array_replace($answers, $names, $request->old());
        $options = PhilippineAddress::choices($answers);
        $sections = ['Profile names' => array_keys($names),
            'Contact and address' => ['mobile', 'region', 'area', 'city', 'barangay', 'street']];
        if ($organization) {
            $sections[ucfirst($organization).' details'] = ['industry', 'organization_link'];
        } else {
            $sections['Employer details'] = ['industry'];
        }
        $options['industry'] = AccountSetup::options('industry', []);

        return response()->view('jobseeker.edit-profile', compact('user', 'organization', 'answers', 'options', 'sections')
            + ['profileRoute' => 'employer.profile'])->header('Cache-Control', 'private, no-store');
    }

    public function address(Request $request)
    {
        abort_unless($request->user()->canAccessEmployerProfile(), 403);

        return response()->json(PhilippineAddress::choices($request->only('region', 'area', 'city')));
    }

    public function update(Request $request)
    {
        $destination = DB::transaction(function () use ($request) {
            $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            abort_unless($user->canAccessEmployerProfile(), 403);
            $organization = $user->employerOrganization();
            $choices = PhilippineAddress::choices($request->only('region', 'area', 'city'));
            $rules = AccountSetup::rules('mobile', []) + AccountSetup::rules('street', []);
            foreach ($choices as $level => $options) {
                $rules[$level] = $level === 'city' && !$options
                    ? ['prohibited'] : ['required', 'string', Rule::in(array_keys($options))];
            }
            $rules += AccountSetup::rules('industry', ['account_type' => $user->account_type, 'owns_business' => $organization ? 'yes' : 'no']);
            if ($organization) {
                $rules += AccountSetup::rules('organization_link', []);
            }
            $names = $user->employerNames();
            foreach ($names as $field => $current) {
                $rules += AccountSetup::rules($field, []);
            }
            $changes = $request->validate($rules);
            $requested = array_diff_assoc(array_intersect_key($changes, $names), $names);
            $changes = array_diff_key($changes, $names);
            $changes['city'] ??= null;
            $changes['street'] ??= null;
            $answers = $user->setup_answers ?? [];
            foreach ($changes as $field => $value) {
                $key = $organization === 'business' && in_array($field, PhilippineAddress::BUSINESS_FIELDS, true)
                    ? 'business_'.$field : $field;
                $answers[$key] = $value;
            }
            if ($requested) {
                $type = $user->account_type === 'personal' ? 'employer' : $user->account_type;
                $status = $type.'_verification_status';
                $answers['name_review'] = ['changes' => $requested, 'submitted_at' => now()->toIso8601String(),
                    'previous_status' => $user->$status];
                unset($answers['name_review_rejection']);
                $user->$status = 'pending';
            }
            $user->setup_answers = $answers;
            $user->mobile = $changes['mobile'];
            $user->save();

            return $requested ? $user->homeRoute() : 'employer.profile';
        });

        return redirect()->route($destination)->with('status', $destination === 'employer.profile'
            ? 'Profile updated.' : 'Name changes submitted for review.');
    }

    private function authorizePhoto(User $user, string $kind): void
    {
        abort_unless($user->canAccessEmployerProfile() && ($kind === 'portrait' || $user->employerOrganization()), 403);
    }

    public function upload(Request $request, string $kind)
    {
        $this->authorizePhoto($request->user(), $kind);
        $file = $request->validate(['photo' => PersonalProfilePhoto::RULES])['photo'];
        if ($kind === 'portrait' && $request->user()->account_type === 'personal') {
            PersonalProfilePhoto::replace($request->user(), $file);

            return redirect()->route('employer.profile')->with('status', 'Profile photo updated.');
        }
        $directory = 'employer-photos/'.$request->user()->id.'/'.$kind;
        $path = null;
        $disk = Storage::disk('local');
        try {
            $previous = DB::transaction(function () use ($request, $kind, $directory, $file, &$path) {
                $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
                $this->authorizePhoto($user, $kind);
                $path = $file->store($directory, 'local');
                abort_unless($path, 503, 'Your photo could not be saved.');
                $answers = $user->setup_answers ?? [];
                $previous = $answers['employer_media'][$kind] ?? null;
                $answers['employer_media'][$kind] = $path;
                $user->setup_answers = $answers;
                $user->save();

                return $previous;
            });
        } catch (\Throwable $exception) {
            if ($path) {
                $disk->delete($path);
            }
            throw $exception;
        }
        if ($previous && dirname($previous) === $directory) {
            $disk->delete($previous);
        }

        return redirect()->route('employer.profile')->with('status', 'Profile image updated.');
    }

    public function photo(Request $request, string $kind)
    {
        $user = $request->user();
        $this->authorizePhoto($user, $kind);
        if ($kind === 'portrait' && $user->account_type === 'personal') {
            return PersonalProfilePhoto::show($user);
        }
        $path = $user->setup_answers['employer_media'][$kind] ?? null;
        $disk = Storage::disk('local');
        abort_unless(is_string($path) && dirname($path) === 'employer-photos/'.$user->id.'/'.$kind && $disk->exists($path), 404);
        $mime = $disk->mimeType($path);
        abort_unless(in_array($mime, ['image/jpeg', 'image/png'], true), 404);

        return response()->file($disk->path($path), [
            'Content-Type' => $mime, 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
