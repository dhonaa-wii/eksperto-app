<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\AccountSetup;
use App\Support\EmployerApplication;
use App\Support\PhilippineAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EmployerApplicationController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user()->refresh();
        $status = $user->{$user->verificationColumn()};
        $organization = $user->employerOrganization();
        $saved = $this->savedAnswers($user);
        $answers = array_replace($saved, $request->old());

        return response()->view('employer.application', [
            'user' => $user, 'status' => $status, 'organization' => $organization, 'answers' => $answers, 'saved' => $saved,
            'parts' => EmployerApplication::parts($user), 'timeline' => EmployerApplication::timeline($user),
            'options' => $status === 'returned'
                ? PhilippineAddress::choices($answers) + ['industry' => AccountSetup::options('industry', [])] : [],
            'fromJobSeeker' => $user->homeRoute() === 'jobseeker.dashboard',
        ])->header('Cache-Control', 'private, no-store');
    }

    private function savedAnswers(User $user): array
    {
        $answers = ($user->setup_answers ?? []) + ['mobile' => $user->mobile];
        unset($answers['employer_name']);
        if ($user->employerOrganization() === 'business') {
            $answers = array_diff_key($answers, array_flip(PhilippineAddress::BUSINESS_FIELDS))
                + PhilippineAddress::businessFields($answers);
        }

        return array_replace($answers, $user->employerNames());
    }

    public function document(Request $request, string $document)
    {
        return EmployerApplication::documentResponse($request->user(), $document);
    }

    public function address(Request $request)
    {
        $user = $request->user();
        abort_unless($user->{$user->verificationColumn()} === 'returned', 403);

        return response()->json(PhilippineAddress::choices($request->only('region', 'area', 'city')));
    }

    public function resubmit(Request $request)
    {
        $uploaded = [];
        $replaced = [];
        try {
            $route = DB::transaction(function () use ($request, &$uploaded, &$replaced) {
                $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
                $column = $user->verificationColumn();
                $route = $user->homeRoute() === 'jobseeker.dashboard' ? 'employer.setup' : $user->homeRoute();
                if ($user->$column === 'pending') {
                    return $route;
                }
                abort_unless($user->$column === 'returned', 403);

                $parts = EmployerApplication::parts($user);
                $open = array_filter($parts, fn ($part) => $part['status'] === 'problem');
                $changes = $request->validate($this->rules($request, $user, $open));
                $saved = array_filter($this->savedAnswers($user));
                $this->apply($user, $open, $changes, $uploaded, $replaced);
                if ($saved == array_filter($this->savedAnswers($user))) {
                    throw ValidationException::withMessages(['application' => 'Change the parts that need changes before you resubmit.']);
                }
                $updated = EmployerApplication::parts($user);
                foreach ($open as $key => $part) {
                    if (EmployerApplication::canKeepDocument($part) && !isset($changes[$key])
                        && !EmployerApplication::mismatchCorrected($part, $parts, $updated)) {
                        throw ValidationException::withMessages([$key => "{$part['label']}: correct the details that do not match, or upload a new document."]);
                    }
                }

                $items = [];
                foreach ($parts as $key => $part) {
                    $recheck = isset($open[$key]) || ($part['document'] && EmployerApplication::needsRecheck($part, $parts, $updated));
                    $items[$key] = ['status' => $recheck ? 'changed' : $part['status'], 'note' => $part['note']];
                }
                EmployerApplication::record($user, 'resubmitted', $items);
                $user->$column = 'pending';
                $user->save();

                return $route;
            });
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($uploaded);
            throw $exception;
        }
        Storage::disk('local')->delete($replaced);

        return redirect()->route($route)->with('status', 'Application submitted for review.');
    }

    private function rules(Request $request, User $user, array $open): array
    {
        $context = ['account_type' => $user->account_type, 'owns_business' => $user->employerOrganization() ? 'yes' : 'no'];
        $rules = [];
        foreach ($open as $key => $part) {
            if ($key === 'address') {
                foreach (PhilippineAddress::choices($request->only('region', 'area', 'city')) as $level => $options) {
                    $rules[$level] = $level === 'city' && !$options
                        ? ['prohibited'] : ['required', 'string', Rule::in(array_keys($options))];
                }
                $rules += AccountSetup::rules('street', []);
                continue;
            }
            foreach ($part['fields'] as $field) {
                $rules += AccountSetup::rules($field, $context + (EmployerApplication::canKeepDocument($part) ? [$field => true] : []));
            }
        }

        return $rules;
    }

    private function apply(User $user, array $open, array $changes, array &$uploaded, array &$replaced): void
    {
        $answers = $user->setup_answers ?? [];
        $directory = $user->account_type.'-verification/'.$user->id;
        foreach ($open as $key => $part) {
            foreach ($part['fields'] as $field) {
                $value = $changes[$field] ?? null;
                if ($part['document']) {
                    if (!$value) {
                        continue;
                    }
                    $value = $value->store($directory, 'local');
                    abort_unless($value, 503, 'The document could not be saved. Please try again.');
                    $uploaded[] = $value;
                    $previous = $answers[$field] ?? null;
                    if ($previous && dirname($previous) === $directory) {
                        $replaced[] = $previous;
                    }
                }
                if ($key === 'address' && $user->employerOrganization() === 'business') {
                    $field = 'business_'.$field;
                }
                if ($field === 'name') {
                    $answers['employer_name'] = $value;
                    if (($answers['mode'] ?? null) === 'job_seeker') {
                        continue;
                    }
                }
                $answers[$field] = $value;
                if (in_array($field, ['name', 'representative_name'], true)) {
                    $user->name = $value;
                } elseif ($field === 'mobile') {
                    $user->mobile = $value;
                }
            }
        }
        $user->setup_answers = $answers;
    }
}
