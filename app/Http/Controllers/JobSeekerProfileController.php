<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\AccountSetup;
use App\Support\Industries;
use App\Support\PhilippineAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JobSeekerProfileController extends Controller
{
    private const SECTIONS = [
        'Personal details' => ['name', 'dob', 'sex', 'nationality', 'working_age', 'disability', 'categories', 'cause'],
        'Contact and address' => ['mobile', 'region', 'area', 'city', 'barangay', 'street'],
        'Education and work' => ['education', 'employment', 'skills', 'experience'],
        'Job preferences' => ['job_preference', 'work_location', 'availability', 'work_schedule'],
    ];

    public function edit(Request $request)
    {
        $user = $request->user();
        abort_unless($user->homeRoute() === 'jobseeker.dashboard', 403);
        $answers = $user->setup_answers + ['name' => $user->name, 'mobile' => $user->mobile];
        if ($request->session()->hasOldInput()) {
            $answers = $request->old();
        }
        $options = PhilippineAddress::choices($answers);
        $options['availability'] = AccountSetup::savedAvailabilityOptions($user->setup_answers);
        foreach (array_merge(...array_values(self::SECTIONS)) as $field) {
            $options[$field] ??= AccountSetup::options($field, []);
        }

        return response()->view('jobseeker.edit-profile', [
            'user' => $user, 'sections' => self::SECTIONS, 'answers' => $answers, 'options' => $options,
        ])->header('Cache-Control', 'no-store');
    }

    public function address(Request $request)
    {
        abort_unless($request->user()->homeRoute() === 'jobseeker.dashboard', 403);

        return response()->json(PhilippineAddress::choices($request->only('region', 'area', 'city')));
    }

    public function update(Request $request)
    {
        abort_unless($request->user()->homeRoute() === 'jobseeker.dashboard', 403);
        $address = PhilippineAddress::choices($request->only('region', 'area', 'city'));
        $rules = [];
        foreach (array_merge(...array_values(self::SECTIONS)) as $field) {
            if ($field === 'job_preference') {
                $rules += Industries::preferenceRules($request->input('job_preference.industry'), $request->user()->setup_answers['job_preference'] ?? []);
                continue;
            }
            if ($field === 'availability') {
                $rules[$field] = ['required', 'string', Rule::in(array_keys(AccountSetup::savedAvailabilityOptions($request->user()->setup_answers)))];
                continue;
            }
            if ($field === 'work_schedule' && $request->input('availability') !== 'work_schedule') {
                continue;
            }
            if ($field === 'city' && !$address['city']) {
                continue;
            }
            if (in_array($field, ['cause', 'categories'], true) && $request->input('disability') !== 'yes') {
                continue;
            }
            $rules += isset($address[$field])
                ? [$field => ['required', 'string', Rule::in(array_keys($address[$field]))]]
                : AccountSetup::rules($field, []);
        }
        $changes = $request->validate($rules + ['bio' => ['sometimes', 'nullable', 'string', 'max:1000']]);
        DB::transaction(function () use ($request, $changes) {
            $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            abort_unless($user->homeRoute() === 'jobseeker.dashboard', 403);
            $answers = Arr::except($user->setup_answers, ['preferred_job', ...array_merge(...array_values(self::SECTIONS))]);
            if ($user->employer_verification_status !== null) {
                $answers['employer_name'] ??= $user->employerNames()['name'];
            }
            $user->setup_answers = $changes + $answers;
            $user->name = $changes['name'];
            $user->mobile = $changes['mobile'];
            $user->save();
        });

        return redirect()->route('jobseeker.profile')->with('status', 'Profile updated.');
    }
}
