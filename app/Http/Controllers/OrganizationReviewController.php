<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrganizationReviewController extends Controller
{
    private function pending(): Builder
    {
        return User::where('is_admin', false)->whereNotNull('setup_completed_at')
            ->when(config('auth.email_verification_required'), fn (Builder $query) => $query->whereNotNull('email_verified_at'))
            ->where(function (Builder $query) {
                $query->where(fn ($q) => $q->where('account_type', 'company')->where('company_verification_status', 'pending'))
                    ->orWhere(fn ($q) => $q->where('account_type', 'institution')->where('institution_verification_status', 'pending'))
                    ->orWhere(fn ($q) => $q->where('account_type', 'personal')->where('employer_verification_status', 'pending'));
            });
    }

    public function index(Request $request)
    {
        $data = [];
        if ($request->query('review') === 'accounts') {
            $types = ['personal' => 'Personal employers', 'company' => 'Companies', 'institution' => 'Institutions'];
            $type = $request->query('type');
            $type = is_string($type) && isset($types[$type]) ? $type : 'personal';
            $counts = $this->pending()->selectRaw('account_type, COUNT(*) AS total')
                ->groupBy('account_type')->pluck('total', 'account_type');
            $applications = $this->pending()->where('account_type', $type)
                ->orderBy('setup_completed_at')->orderBy('id')->get(['id', 'name', 'account_type', 'setup_answers', 'setup_completed_at']);
            $data = compact('type', 'types', 'counts', 'applications');
        }

        return response()->view('admin.dashboard', $data)->header('Cache-Control', 'private, no-store');
    }

    public function show(string $id)
    {
        $application = $this->pending()->findOrFail($id);

        return response()->view('admin.dashboard', compact('application'))->header('Cache-Control', 'private, no-store');
    }

    public function document(string $id, string $document)
    {
        $application = $this->pending()->findOrFail($id);
        $keys = $application->reviewDocuments();
        abort_unless(in_array($document, $keys, true), 404);
        $path = $application->setup_answers[$document] ?? '';
        $directory = $application->account_type.'-verification/'.$application->id;
        abort_unless(dirname($path) === $directory && Storage::disk('local')->exists($path), 404);

        $file = new \Symfony\Component\HttpFoundation\File\File(Storage::disk('local')->path($path));
        $mime = $file->getMimeType();
        abort_unless(in_array($mime, ['application/pdf', 'image/jpeg', 'image/png'], true), 404);

        return response()->file($file, [
            'Content-Type' => $mime, 'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff', 'X-Frame-Options' => 'SAMEORIGIN',
        ])->setContentDisposition('inline', $document.'.'.$file->getExtension());
    }

    public function decide(Request $request, string $id)
    {
        $data = $request->validateWithBag('review'.$id, [
            'decision' => ['required', 'in:verify,reject'],
            'reason' => ['exclude_unless:decision,reject', 'required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($id, $data) {
            $application = $this->pending()->lockForUpdate()->findOrFail($id);
            $type = $application->account_type === 'personal' ? 'employer' : $application->account_type;
            $answers = $application->setup_answers ?? [];
            if (isset($answers['name_review'])) {
                $review = $answers['name_review'];
                unset($answers['name_review']);
                if ($data['decision'] === 'verify') {
                    $answers = array_replace($answers, $review['changes']);
                    if (isset($review['changes']['name'])) {
                        $answers['employer_name'] = $review['changes']['name'];
                    }
                    $application->name = $review['changes']['representative_name'] ?? $review['changes']['name'] ?? $application->name;
                } else {
                    $answers['name_review_rejection'] = $data['reason'];
                }
                $application->setup_answers = $answers;
                $application->{$type.'_verification_status'} = $data['decision'] === 'verify' ? 'verified' : $review['previous_status'];
            } else {
                $application->{$type.'_verification_status'} = $data['decision'] === 'verify' ? 'verified' : 'rejected';
            }
            $application->organization_rejection_reason = $data['reason'] ?? null;
            $application->save();
        });

        return redirect()->route('admin.dashboard', ['review' => 'accounts'])
            ->with('status', $data['decision'] === 'verify' ? 'Account verified.' : 'Application rejected.');
    }
}
