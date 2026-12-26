<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use App\Support\Industries;
use App\Support\PhilippineAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ServiceRequestController extends Controller
{
    private function owned(Request $request)
    {
        return ServiceRequest::where('user_id', $request->user()->id);
    }

    public function index(Request $request)
    {
        return view('employer.requests', ['posts' => $this->owned($request)->latest('id')->paginate(12)]);
    }

    public function create(Request $request)
    {
        $user = $request->user();
        $answers = $user->setup_answers ?? [];
        $location = $user->employerOrganization() === 'business'
            ? PhilippineAddress::businessDisplay($answers) : PhilippineAddress::display($answers);

        return view('employer.request-form', ['post' => new ServiceRequest(['location' => $location])]);
    }

    public function edit(Request $request, int $id)
    {
        return view('employer.request-form', ['post' => $this->owned($request)->findOrFail($id)]);
    }

    public function applicants(Request $request, int $id)
    {
        return view('employer.request-applicants', ['post' => $this->owned($request)->findOrFail($id)]);
    }

    public function image(Request $request, int $id)
    {
        $path = $this->owned($request)->findOrFail($id)->image_path;
        $disk = Storage::disk('local');
        abort_unless($path && $disk->exists($path), 404);

        return $disk->response($path, null, ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    public function store(Request $request)
    {
        return $this->save($request, new ServiceRequest);
    }

    public function update(Request $request, int $id)
    {
        return $this->save($request, $this->owned($request)->findOrFail($id));
    }

    private function save(Request $request, ServiceRequest $post)
    {
        $data = $request->validate(Industries::preferenceRules($request->input('job_preference.industry')) + [
            'location' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:1000'],
            'scheduled_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'price' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:9999999999.99'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_image' => ['sometimes', 'boolean'],
        ]);
        $newPath = $request->file('image')?->store('service-requests/'.$request->user()->id, 'local');
        abort_if($newPath === false, 503, 'The image could not be saved.');

        try {
            $oldPath = DB::transaction(function () use ($request, $post, $data, $newPath) {
                if ($post->exists) {
                    $post = $this->owned($request)->lockForUpdate()->findOrFail($post->id);
                }
                $oldPath = $post->image_path;
                $post->fill($data['job_preference'] + $data);
                $post->user_id = $request->user()->id;
                if ($newPath || $request->boolean('remove_image')) {
                    $post->image_path = $newPath;
                }
                $post->save();

                return $post->image_path !== $oldPath ? $oldPath : null;
            });
        } catch (Throwable $error) {
            if ($newPath) Storage::disk('local')->delete($newPath);
            throw $error;
        }
        if ($oldPath) Storage::disk('local')->delete($oldPath);

        return redirect()->route('employer.requests.index')->with('status', $request->isMethod('patch') ? 'Request updated.' : 'Request published.');
    }
}
