<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\AccountSetup;
use App\Support\Industries;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AccountSetupController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        if ($user->homeRoute() !== 'account.setup') {
            return redirect()->route($user->homeRoute());
        }

        $answers = $this->answers($user);
        $steps = AccountSetup::steps($answers);
        $available = $this->availableSteps($steps, $answers);
        $step = $request->query('step', end($available));
        if (!in_array($step, $available, true)) {
            return redirect()->route('account.setup');
        }

        $index = array_search($step, $steps, true);
        $sections = array_map(fn ($field) => AccountSetup::section($field, ($answers['mode'] ?? null) === 'job_seeker', $answers['account_type'] ?? null), $steps);
        $sectionSteps = array_keys($sections, $sections[$index], true);
        $options = AccountSetup::options($step, $answers);
        if ($step === 'account_type' && $user->account_type) {
            $options = array_intersect_key($options, [$user->account_type => true]);
        }

        return response()->view('auth.setup', [
            'optionalIndustry' => AccountSetup::optionalIndustry($answers),
            'step' => $step, 'number' => $index + 1, 'previous' => $steps[$index - 1] ?? null,
            'sections' => array_values(array_unique($sections)),
            'activeSection' => $sections[$index],
            'sectionProgress' => 100 * (array_search($index, $sectionSteps, true) + 1) / count($sectionSteps),
            'label' => AccountSetup::label($step, $answers['account_type'] ?? null), 'options' => $options,
            'value' => $answers[$step] ?? (in_array($step, ['name', 'mobile'], true) ? $user->$step : null),
            'returnsToEmployer' => $user->canReturnToEmployer(),
            'age' => isset($answers['dob']) ? AccountSetup::age($answers['dob']) : null,
            'last' => $step === end($steps) && !in_array($step, ['disability', 'owns_business'], true),
            'submitsVerification' => $step === end($steps) && (in_array($answers['account_type'] ?? null, ['company', 'institution'], true) || $step === 'id_photo'),
        ])->header('Cache-Control', 'no-store');
    }

    public function store(Request $request)
    {
        $uploaded = [];
        $obsolete = [];
        try {
            $response = DB::transaction(function () use ($request, &$uploaded, &$obsolete) {
                return $this->saveAnswer($request, $uploaded, $obsolete);
            });
        } catch (\Throwable $exception) {
            if ($uploaded) {
                Storage::disk('local')->delete($uploaded);
            }
            throw $exception;
        }

        if ($obsolete) {
            Storage::disk('local')->delete(array_values($obsolete));
        }
        $request->user()->refresh();

        return $response;
    }

    private function saveAnswer(Request $request, array &$uploaded, array &$obsolete)
    {
        $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
        if ($user->homeRoute() !== 'account.setup') {
            return redirect()->route($user->homeRoute());
        }

        $answers = $this->answers($user);
        $steps = AccountSetup::steps($answers);
        $available = $this->availableSteps($steps, $answers);
        $step = $request->input('step');
        if (!in_array($step, $available, true)) {
            return redirect()->route('account.setup');
        }

        $data = $request->validate($step === 'job_preference'
            ? Industries::preferenceRules($request->input('job_preference.industry'), $answers['job_preference'] ?? [])
            : AccountSetup::rules($step, $answers));
        $value = $data[$step] ?? null;
        if (in_array($step, AccountSetup::DOCUMENTS, true)) {
            if ($value !== null) {
                $value = $value->store($answers['account_type'].'-verification/'.$user->id, 'local');
                abort_unless($value, 503, 'The document could not be saved. Please try again.');
                $uploaded[] = $value;
            }
            $value ??= $answers[$step];
        } elseif ($step === 'certificates') {
            foreach ($value ?? [] as $file) {
                $path = $file->store('jobseeker-certificates/'.$user->id, 'local');
                abort_unless($path, 503, 'The certificate could not be saved. Please try again.');
                $uploaded[] = $path;
            }
            $value = $uploaded;
        }
        $previousFiles = array_intersect_key($answers, array_flip(AccountSetup::DOCUMENTS));
        if ($step === 'account_type' && $user->account_type && $value !== $user->account_type) {
            return back()->withErrors(['account_type' => 'Please continue with your registered account type.']);
        }
        $index = array_search($step, $steps, true);
        if (array_key_exists($step, $answers) && $answers[$step] !== $value) {
            $dependent = match ($step) {
                'business_region' => ['business_area', 'business_city', 'business_barangay', 'business_street'],
                'business_area' => ['business_city', 'business_barangay', 'business_street'],
                'business_city' => ['business_barangay', 'business_street'],
                'business_barangay' => ['business_street'],
                'region' => ['area', 'city', 'barangay', 'street'],
                'area' => ['city', 'barangay', 'street'],
                'city' => ['barangay', 'street'],
                'barangay' => ['street'],
                'account_type' => ['mode', 'owns_business', 'business_name', 'business_address', 'industry', 'organization_link', 'region', 'area', 'city', 'barangay', 'street', 'representative_name', ...AccountSetup::DOCUMENTS],
                'owns_business' => ['industry'],
                'representative_name' => ['authorization_proof'],
                default => [],
            };
            $answers = array_diff_key($answers, array_flip($dependent));
        }
        $wasAnswered = array_key_exists($step, $answers);
        $answers[$step] = $value;
        $steps = AccountSetup::steps($answers);
        $retained = !empty($answers['completed_modes']['employer'])
            ? [...AccountSetup::personalEmployerSteps($answers), 'business_address', 'photo', 'employer_name', 'name_review_rejection', 'employer_submitted_at', 'employer_media'] : [];
        $answers = array_intersect_key($answers, array_flip([...$steps, ...$retained, 'completed_modes']));
        $remaining = array_diff($steps, array_keys($answers));
        $next = $wasAnswered ? ($steps[$index + 1] ?? null) : (reset($remaining) ?: null);
        $user->setup_answers = $answers;
        if ($next === null) {
            $user->name = $answers['representative_name'] ?? $answers['name'];
            if (($answers['mode'] ?? null) === 'employer') {
                $answers['employer_submitted_at'] = now()->toIso8601String();
                $user->setup_answers = $answers;
                $user->employer_verification_status = 'pending';
            } elseif ($answers['account_type'] === 'company') {
                $user->company_verification_status = 'pending';
            } elseif ($answers['account_type'] === 'institution') {
                $user->institution_verification_status = 'pending';
            }
            $user->mobile = $answers['mobile'] ?? $user->mobile;
            $user->account_type = $answers['account_type'];
            $user->setup_completed_at = now();
        }
        $user->save();
        $obsolete = array_diff($previousFiles, array_intersect_key($answers, array_flip(AccountSetup::DOCUMENTS)));

        return $next === null
            ? redirect()->route($user->homeRoute())
            : redirect()->route('account.setup', ['step' => $next]);
    }

    private function answers(User $user): array
    {
        $answers = $user->setup_answers ?? [];
        if ($user->account_type) {
            $answers['account_type'] = $user->account_type;
        }

        return $answers;
    }

    private function availableSteps(array $steps, array $answers): array
    {
        foreach ($steps as $index => $step) {
            if (!array_key_exists($step, $answers)) {
                return array_slice($steps, 0, $index + 1);
            }
        }

        return $steps;
    }
}
