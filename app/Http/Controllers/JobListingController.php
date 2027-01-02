<?php

namespace App\Http\Controllers;

use App\Models\Industry;
use App\Models\ServiceRequest;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JobListingController extends Controller
{
    private const RECOMMENDED = 'recommended';
    private const ALL = 'all';
    private const BOOKMARKED = 'bookmarked';

    public function index(Request $request)
    {
        $user = $request->user();
        $filter = $request->query('industry', self::RECOMMENDED);
        abort_unless(is_string($filter), 404);
        $industries = Industry::active()->orderBy('name')->get();
        $preferred = $industries->firstWhere('code', $user->setup_answers['job_preference']['industry'] ?? null);
        $selected = $filter === self::RECOMMENDED ? $preferred : $industries->firstWhere('code', $filter);
        abort_unless($selected || in_array($filter, [self::RECOMMENDED, self::ALL, self::BOOKMARKED], true), 404);

        $bookmarkedIds = $user->bookmarkedJobs()->pluck('service_requests.id');
        $jobs = ServiceRequest::availableTo($user)->with(['jobTasks', 'skills', 'industryRecord', 'user']);
        if ($filter === self::RECOMMENDED) {
            $this->recommend($jobs, $user, $preferred);
        } elseif ($filter === self::BOOKMARKED) {
            $jobs->whereKey($bookmarkedIds);
        } elseif ($filter === self::ALL) {
            $jobs->orderByDesc('published_at')->orderByDesc('id');
        } elseif ($selected) {
            $jobs->where('industry_id', $selected->id);
        }

        return response()->view('jobseeker.jobs', [
            'user' => $user, 'filter' => $filter, 'industries' => $industries, 'preferred' => $preferred,
            'bookmarkedIds' => $bookmarkedIds,
            'counts' => ServiceRequest::availableTo($user)->selectRaw('industry_id, COUNT(*) AS total')
                ->groupBy('industry_id')->pluck('total', 'industry_id'),
            'jobs' => $jobs->orderBy('scheduled_at')->orderByDesc('id')->paginate(12)->withQueryString(),
        ])->header('Cache-Control', 'no-store');
    }

    public function bookmark(Request $request, int $id)
    {
        $user = $request->user();
        $user->bookmarkedJobs()->syncWithoutDetaching([ServiceRequest::availableTo($user)->findOrFail($id)->id]);

        return $request->expectsJson() ? response()->noContent() : back();
    }

    public function removeBookmark(Request $request, int $id)
    {
        $request->user()->bookmarkedJobs()->detach($id);

        return $request->expectsJson() ? response()->noContent() : back();
    }

    public function image(Request $request, int $id)
    {
        $path = ServiceRequest::availableTo($request->user())->findOrFail($id)->image_path;
        $disk = Storage::disk('local');
        abort_unless($path && $disk->exists($path), 404);

        return $disk->response($path, null, ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    // Jobs in the preferred industry: preferred tasks first, then the nearest when the job seeker prefers nearby work.
    private function recommend(Builder $jobs, User $user, ?Industry $preferred): void
    {
        $answers = $user->setup_answers;
        $tasks = array_diff($answers['job_preference']['tasks'] ?? [], [Task::OTHERS]);
        $jobs->where('industry_id', $preferred?->id ?? 0)
            ->withCount(['jobTasks as matched_tasks' => fn ($query) => $query->whereIn('tasks.name', $tasks)])
            ->orderByDesc('matched_tasks');
        if (($answers['work_location'] ?? null) === 'nearby') {
            $jobs->orderByRaw(
                "CASE WHEN city_code = ? THEN 0 WHEN area_code = ? OR work_setup = 'online' THEN 1 ELSE 2 END",
                [$answers['city'] ?? '', $answers['area'] ?? '']
            );
        }
    }
}
