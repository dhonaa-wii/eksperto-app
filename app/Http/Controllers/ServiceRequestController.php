<?php

namespace App\Http\Controllers;

use App\Enums\RequestStatus;
use App\Enums\WorkSetup;
use App\Http\Requests\ServiceRequestRequest;
use App\Models\Industry;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Support\PhilippineAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ServiceRequestController extends Controller
{
    private const COPIED_FIELDS = [
        'work_setup', 'region_code', 'area_code', 'city_code', 'barangay_code', 'street', 'latitude', 'longitude',
        'duration_value', 'duration_unit', 'provides_meals', 'provides_transport',
    ];

    private function owned(Request $request)
    {
        return ServiceRequest::where('user_id', $request->user()->id);
    }

    public function index(Request $request)
    {
        return view('employer.requests', [
            'posts' => $this->owned($request)->where('status', '!=', RequestStatus::Draft)
                ->with(['jobTasks', 'industryRecord', 'skills'])->latest('id')->paginate(12),
            'published' => $request->session()->has('published_id')
                ? $this->owned($request)->find($request->session()->get('published_id')) : null,
        ]);
    }

    public function drafts(Request $request)
    {
        return view('employer.drafts', [
            'drafts' => $this->owned($request)->where('status', RequestStatus::Draft)
                ->with(['jobTasks', 'industryRecord'])->latest('updated_at')->latest('id')->paginate(12),
        ]);
    }

    public function destroy(Request $request, int $id)
    {
        $path = DB::transaction(function () use ($request, $id) {
            $draft = $this->owned($request)->where('status', RequestStatus::Draft)->lockForUpdate()->findOrFail($id);
            $draft->delete();

            return $draft->image_path;
        });
        if ($path) Storage::disk('local')->delete($path);

        return redirect()->route('employer.requests.drafts')->with('status', 'Draft deleted.');
    }

    public function create(Request $request)
    {
        return $this->form($request, new ServiceRequest(
            $this->profileAddress($request->user()) + ['industry_id' => $this->profileIndustryId($request->user())]
        ));
    }

    public function copy(Request $request, int $id)
    {
        $source = $this->owned($request)->findOrFail($id);
        $post = new ServiceRequest(['industry_id' => $this->profileIndustryId($request->user())]);
        foreach (self::COPIED_FIELDS as $field) {
            $post->$field = $source->$field;
        }
        if ($source->scheduled_at?->format('Y-m-d H:i:s') > now(ServiceRequestRequest::TIMEZONE)->format('Y-m-d H:i:s')) {
            $post->scheduled_at = $source->scheduled_at;
        }
        if ($post->work_setup !== WorkSetup::Online && !$post->region_code) {
            $post->fill($this->profileAddress($request->user()) + ['street' => null]);
        }

        return $this->form($request, $post);
    }

    public function edit(Request $request, int $id)
    {
        $post = $this->owned($request)->with(['jobTasks', 'skills'])->findOrFail($id);
        if ($post->status === RequestStatus::Closed) {
            return redirect()->route('employer.requests.index')->with(['status' => 'Closed jobs can’t be edited.', 'status_info' => true]);
        }
        if ($post->work_setup !== WorkSetup::Online && !$post->region_code) {
            $post->fill(array_filter($this->profileAddress($request->user())) + ['street' => $post->street]);
        }

        return $this->form($request, $post);
    }

    public function applicants(Request $request, int $id)
    {
        $post = $this->owned($request)->where('status', '!=', RequestStatus::Draft)->findOrFail($id);

        return view('employer.request-applicants', ['post' => $post]);
    }

    public function image(Request $request, int $id)
    {
        $path = $this->owned($request)->findOrFail($id)->image_path;
        $disk = Storage::disk('local');
        abort_unless($path && $disk->exists($path), 404);

        return $disk->response($path, null, ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    public function address(Request $request)
    {
        $codes = array_filter($request->only('region', 'area', 'city'), 'is_string');

        return response()->json(PhilippineAddress::choices($codes));
    }

    public function barangayBoundary(Request $request)
    {
        $barangay = $request->validate(['barangay' => ['required', 'digits:10']])['barangay'];

        return response()->json(['boundary' => PhilippineAddress::barangayBoundary($barangay)]);
    }

    public function pinAddress(Request $request)
    {
        $pin = $request->validate([
            'latitude' => ['required', 'numeric', 'between:'.implode(',', ServiceRequestRequest::LATITUDES)],
            'longitude' => ['required', 'numeric', 'between:'.implode(',', ServiceRequestRequest::LONGITUDES)],
        ]);
        $codes = PhilippineAddress::codesAt((float) $pin['latitude'], (float) $pin['longitude']);

        return response()->json($codes
            ? ['codes' => $codes, 'address' => PhilippineAddress::display($codes), 'choices' => PhilippineAddress::choices($codes)]
            : ['codes' => null]);
    }

    public function store(ServiceRequestRequest $request)
    {
        return $this->save($request, null);
    }

    public function update(ServiceRequestRequest $request, int $id)
    {
        return $this->save($request, $id);
    }

    public function close(Request $request, int $id)
    {
        DB::transaction(function () use ($request, $id) {
            $post = $this->owned($request)->where('status', '!=', RequestStatus::Draft)->lockForUpdate()->findOrFail($id);
            $post->status = RequestStatus::Closed;
            $post->save();
        });

        return redirect()->route('employer.requests.index')->with('status', 'Job closed.');
    }

    private function form(Request $request, ServiceRequest $post)
    {
        $industries = Industry::active()->orderBy('name')
            ->with(['tasks' => fn ($query) => $query->active()->orderByRaw("CASE WHEN name = 'Others' THEN 1 ELSE 0 END")->orderBy('id')])
            ->get();
        $codes = [
            'region' => old('region_code', $post->region_code), 'area' => old('area_code', $post->area_code),
            'city' => old('city_code', $post->city_code),
        ];

        return view('employer.request-form', [
            'post' => $post, 'industries' => $industries,
            'addressChoices' => PhilippineAddress::choices(array_filter($codes, 'is_string')),
            'minDate' => now(ServiceRequestRequest::TIMEZONE)->format('Y-m-d'),
            'maxDate' => now(ServiceRequestRequest::TIMEZONE)->addYear()->format('Y-m-d'),
        ]);
    }

    private function profileIndustryId(User $user): ?int
    {
        $code = $user->setup_answers['industry'] ?? null;

        return $code ? Industry::active()->where('code', $code)->value('id') : null;
    }

    private function profileAddress(User $user): array
    {
        $answers = $user->setup_answers ?? [];
        $address = $user->employerOrganization() === 'business'
            ? PhilippineAddress::businessFields($answers)
            : array_intersect_key($answers, array_flip(['region', 'area', 'city', 'barangay', 'street']));

        return [
            'region_code' => $address['region'] ?? null, 'area_code' => $address['area'] ?? null,
            'city_code' => $address['city'] ?? null, 'barangay_code' => $address['barangay'] ?? null,
            'street' => $address['street'] ?? null,
        ];
    }

    private function save(ServiceRequestRequest $request, ?int $id)
    {
        $data = $request->jobData();
        $newPath = $request->file('image')?->store('service-requests/'.$request->user()->id, 'local');
        abort_if($newPath === false, 503, 'The image could not be saved.');

        try {
            [$post, $oldPath, $published] = DB::transaction(function () use ($request, $id, $data, $newPath) {
                $post = $id ? $this->owned($request)->lockForUpdate()->findOrFail($id) : new ServiceRequest;
                abort_if($post->status === RequestStatus::Closed, 403, 'Closed jobs can’t be edited.');
                $isDraft = !$post->exists || $post->status === RequestStatus::Draft;
                abort_if($request->isDraft() && !$isDraft, 403, 'Published jobs can’t be moved to drafts.');
                $oldPath = $post->image_path;
                $post->fill($data);
                $post->user_id ??= $request->user()->id;
                if ($isDraft) {
                    $post->status = $request->isDraft() ? RequestStatus::Draft : RequestStatus::Open;
                    $post->published_at = $request->isDraft() ? null : now();
                }
                if ($newPath || $request->boolean('remove_image')) {
                    $post->image_path = $newPath;
                }
                $post->save();
                $post->jobTasks()->sync($request->taskIds());
                $post->skills()->sync($request->skillIds());

                return [$post, $post->image_path !== $oldPath ? $oldPath : null, $isDraft && !$request->isDraft()];
            });
        } catch (Throwable $error) {
            if ($newPath) Storage::disk('local')->delete($newPath);
            throw $error;
        }
        if ($oldPath) Storage::disk('local')->delete($oldPath);

        if ($request->isDraft() && $request->expectsJson()) {
            return response()->json([
                'update_url' => route('employer.requests.update', $post),
                'edit_url' => route('employer.requests.edit', $post),
                'image_url' => $post->image_path ? route('employer.requests.image', $post) : null,
            ]);
        }
        if ($request->isDraft()) {
            return redirect()->route('employer.requests.drafts')->with('status', 'Draft saved.');
        }
        $redirect = redirect()->route('employer.requests.index');

        return $published
            ? $redirect->with(['status' => 'Job published.', 'published_id' => $post->id])
            : $redirect->with('status', 'Job updated.');
    }
}
