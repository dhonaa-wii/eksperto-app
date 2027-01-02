<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\AccountSetup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EmployerSetupController extends Controller
{
    private function requireMode(User $user, string $mode): void
    {
        abort_unless(!$user->is_admin && $user->account_type === 'personal'
            && ($user->setup_answers['mode'] ?? null) === $mode, 403);
    }

    public function edit(Request $request)
    {
        $user = $request->user()->refresh();
        $this->requireMode($user, 'job_seeker');
        if (!in_array($user->employer_verification_status, [null, 'verified'], true)) {
            return app(EmployerApplicationController::class)->show($request);
        }
        if ($user->employer_verification_status === 'verified') {
            return response()->view('auth.employer-setup')->header('Cache-Control', 'private, no-store');
        }

        $answers = $user->setup_answers;
        $steps = AccountSetup::personalEmployerSteps($answers, true);
        $step = collect($steps)->first(fn ($field) => !array_key_exists($field, $answers)) ?? 'id_photo';
        $sections = array_map(fn ($field) => AccountSetup::section($field), $steps);
        $index = array_search($step, $steps, true);
        $sectionSteps = array_keys($sections, $sections[$index], true);

        return response()->view('auth.setup', [
            'optionalIndustry' => AccountSetup::optionalIndustry(['account_type' => 'personal'] + $answers),
            'title' => 'Employer setup', 'formAction' => route('employer.setup.store'),
            'step' => $step, 'number' => $index + 1, 'sections' => array_values(array_unique($sections)),
            'activeSection' => $sections[$index], 'label' => AccountSetup::label($step),
            'sectionProgress' => 100 * (array_search($index, $sectionSteps, true) + 1) / count($sectionSteps),
            'options' => AccountSetup::options($step, $answers), 'value' => $answers[$step] ?? null,
            'age' => null, 'last' => $step === 'id_photo', 'submitsVerification' => $step === 'id_photo',
        ])->header('Cache-Control', 'private, no-store');
    }

    public function switchMode(Request $request)
    {
        return DB::transaction(function () use ($request) {
            $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            $toJobSeeker = $request->routeIs('jobseeker.switch');
            $target = $toJobSeeker ? 'job_seeker' : 'employer';
            $this->requireMode($user, $toJobSeeker ? 'employer' : 'job_seeker');
            $answers = $user->setup_answers;
            $completed = $answers['completed_modes'] ?? [];
            $completed[$answers['mode']] = true;
            $status = $user->employer_verification_status;
            if (!$toJobSeeker && $status !== 'verified' && ($status !== null || empty($completed['employer']))) {
                return redirect()->route('employer.setup');
            }

            if ($toJobSeeker) {
                $answers['employer_name'] ??= $user->employerNames()['name'];
            }
            $answers['mode'] = $target;
            $answers['completed_modes'] = $completed;
            if ($toJobSeeker && empty($completed['job_seeker'])
                && array_diff(AccountSetup::steps($answers), array_keys($answers))) {
                $user->setup_completed_at = null;
            }
            $user->setup_answers = $answers;
            $user->save();

            return redirect()->route($user->homeRoute())->with('mode_switched', $toJobSeeker ? 'Job Seeker' : 'Employer');
        });
    }

    public function returnToEmployer(Request $request)
    {
        return DB::transaction(function () use ($request) {
            $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            abort_unless($user->canReturnToEmployer(), 403);
            // Unfinished Job Seeker answers are kept so the next switch resumes where the user stopped.
            $user->setup_answers = ['mode' => 'employer'] + $user->setup_answers;
            $user->setup_completed_at = now();
            $user->save();

            return redirect()->route($user->homeRoute())->with('mode_switched', 'Employer');
        });
    }

    public function store(Request $request)
    {
        $path = null;
        try {
            return DB::transaction(function () use ($request, &$path) {
                $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
                $this->requireMode($user, 'job_seeker');
                $answers = $user->setup_answers;
                $steps = AccountSetup::personalEmployerSteps($answers, true);
                $step = collect($steps)->first(fn ($field) => !array_key_exists($field, $answers)) ?? 'id_photo';
                if ($user->employer_verification_status !== null || $request->input('step') !== $step) {
                    return redirect()->route('employer.setup');
                }

                $value = $request->validate(AccountSetup::rules($step, ['account_type' => 'personal'] + $answers))[$step] ?? null;
                if (in_array($step, AccountSetup::DOCUMENTS, true)) {
                    $path = $value->store('personal-verification/'.$user->id, 'local');
                    abort_unless($path, 503, 'The upload could not be saved. Please try again.');
                    $value = $path;
                }
                $answers[$step] = $value;
                if ($step === 'id_photo') {
                    $answers['employer_name'] = $user->employerNames()['name'];
                    $answers['employer_submitted_at'] = now()->toIso8601String();
                    $user->employer_verification_status = 'pending';
                }
                $user->setup_answers = $answers;
                $user->save();

                return redirect()->route('employer.setup');
            });
        } catch (\Throwable $exception) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            throw $exception;
        }
    }
}
