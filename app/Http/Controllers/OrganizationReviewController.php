<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\EmployerApplication;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrganizationReviewController extends Controller
{
    private function pending(): Builder
    {
        return User::employersWithStatus('pending')->whereNotNull('setup_completed_at')
            ->when(config('auth.email_verification_required'), fn (Builder $query) => $query->whereNotNull('email_verified_at'));
    }

    public function index(Request $request)
    {
        $data = $request->query('review') === 'accounts' ? $this->accountList($request, $this->pending()) : [];

        return response()->view('admin.dashboard', $data)->header('Cache-Control', 'private, no-store');
    }

    public function verified(Request $request)
    {
        return response()->view('admin.dashboard', $this->accountList($request, User::employersWithStatus('verified')))
            ->header('Cache-Control', 'private, no-store');
    }

    private function accountList(Request $request, Builder $accounts): array
    {
        $types = ['personal' => 'Personal employers', 'company' => 'Companies', 'institution' => 'Institutions'];
        $type = $request->query('type');
        $type = is_string($type) && isset($types[$type]) ? $type : 'personal';
        $counts = (clone $accounts)->selectRaw('account_type, COUNT(*) AS total')
            ->groupBy('account_type')->pluck('total', 'account_type');
        $applications = $accounts->where('account_type', $type)
            ->orderBy('setup_completed_at')->orderBy('id')->get(['id', 'name', 'account_type', 'setup_answers', 'setup_completed_at', 'application_review']);

        return compact('type', 'types', 'counts', 'applications');
    }

    public function show(string $id)
    {
        $application = $this->pending()->findOrFail($id);

        $parts = EmployerApplication::parts($application);
        $timeline = EmployerApplication::timeline($application);
        $reviewers = User::whereKey(array_filter(array_column($timeline, 'reviewer')))->pluck('name', 'id');

        return response()->view('admin.dashboard', compact('application', 'parts', 'timeline', 'reviewers'))->header('Cache-Control', 'private, no-store');
    }

    public function document(string $id, string $document)
    {
        return EmployerApplication::documentResponse($this->pending()->findOrFail($id), $document);
    }

    public function decide(Request $request, string $id)
    {
        return DB::transaction(function () use ($request, $id) {
            $application = $this->pending()->lockForUpdate()->findOrFail($id);

            return isset($application->setup_answers['name_review'])
                ? $this->decideNames($request, $application) : $this->decideApplication($request, $application);
        });
    }

    private function decideNames(Request $request, User $application)
    {
        $data = $request->validateWithBag('review'.$application->id, [
            'decision' => ['required', 'in:verify,reject'],
            'reason' => ['exclude_unless:decision,reject', 'required', 'string', 'max:2000'],
        ]);
        $verified = $data['decision'] === 'verify';
        $answers = $application->setup_answers;
        $review = $answers['name_review'];
        unset($answers['name_review']);
        if ($verified) {
            $answers = array_replace($answers, $review['changes']);
            if (isset($review['changes']['name'])) {
                $answers['employer_name'] = $review['changes']['name'];
            }
            $application->name = $review['changes']['representative_name'] ?? $review['changes']['name'] ?? $application->name;
        } else {
            $answers['name_review_rejection'] = $data['reason'];
        }
        $application->setup_answers = $answers;
        $application->{$application->verificationColumn()} = $verified ? 'verified' : $review['previous_status'];
        $application->organization_rejection_reason = $data['reason'] ?? null;
        $application->save();

        return $this->decided($verified ? 'Name change approved.' : 'Name change rejected.', $verified);
    }

    private function decideApplication(Request $request, User $application)
    {
        if ((int) $request->input('revision', -1) !== EmployerApplication::revision($application)) {
            return redirect()->route('admin.applications.show', $application)
                ->with(['status' => 'This application has changed. Please check it again.', 'status_info' => true]);
        }

        $bag = 'review'.$application->id;
        $parts = EmployerApplication::parts($application);
        $documents = array_filter($parts, fn ($part) => $part['document']);
        $rejecting = $request->input('decision') === 'reject';
        $rules = ['decision' => ['required', 'in:verify,return,reject']];
        $messages = [];
        foreach ($documents as $key => $part) {
            $item = "items.$key";
            $problem = $request->input("$item.status") === 'problem';
            $reasons = $request->input("$item.reasons");
            $rules["$item.status"] = [$rejecting ? 'nullable' : 'required', $part['missing'] ? 'in:problem' : 'in:ok,problem'];
            $messages["$item.status.required"] = "Check {$part['label']}.";
            $messages["$item.status.in"] = $part['missing'] ? "{$part['label']} is missing." : "Check {$part['label']}.";
            if ($problem) {
                $rules["$item.reasons"] = ['required', 'array', 'list'];
                $rules["$item.reasons.*"] = ['string', Rule::in([...array_keys($part['options']), 'other'])];
                $messages["$item.reasons.required"] = "Select at least one reason for {$part['label']}.";
                $messages["$item.reasons.*.in"] = "Select a reason from the list for {$part['label']}.";
            }
            if ($problem && is_array($reasons) && in_array('other', $reasons, true)) {
                $rules["$item.other"] = ['required', 'string', 'max:500'];
                $messages["$item.other.required"] = "Type the other reason for {$part['label']}.";
                $messages["$item.other.max"] = "Keep the other reason for {$part['label']} within 500 characters.";
            }
        }
        $data = $request->validateWithBag($bag, $rules, $messages);

        $items = EmployerApplication::review($parts, $data['items'] ?? []);
        $problems = in_array('problem', array_column($items, 'status'), true);
        if ($data['decision'] === 'verify' && $problems) {
            throw ValidationException::withMessages(['decision' => 'Every document must be verified before you verify the account.'])->errorBag($bag);
        }
        if ($data['decision'] !== 'verify' && !$problems) {
            throw ValidationException::withMessages(['decision' => 'Mark at least one document that needs changes and select a reason.'])->errorBag($bag);
        }

        $status = ['verify' => 'verified', 'return' => 'returned', 'reject' => 'rejected'][$data['decision']];
        EmployerApplication::record($application, $status, $items, $request->user()->id);
        $application->{$application->verificationColumn()} = $status;
        $application->organization_rejection_reason = $rejecting ? EmployerApplication::rejectionReason($parts, $items) : null;
        $application->save();

        return $this->decided(['verified' => 'Account verified.', 'returned' => 'Application returned for changes.',
            'rejected' => 'Application rejected.'][$status], $status === 'verified');
    }

    private function decided(string $message, bool $success)
    {
        return redirect()->route('admin.dashboard', ['review' => 'accounts'])
            ->with(['status' => $message] + ($success ? [] : ['status_info' => true]));
    }
}
