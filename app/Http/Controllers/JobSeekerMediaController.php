<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\AccountSetup;
use App\Support\PersonalProfilePhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class JobSeekerMediaController extends Controller
{
    public function store(Request $request, string $kind)
    {
        $user = $request->user();
        abort_unless($user->homeRoute() === 'jobseeker.dashboard', 403);
        if ($kind === 'photo') {
            $data = $request->validate(['photo' => PersonalProfilePhoto::RULES]);
            PersonalProfilePhoto::replace($user, $data['photo']);

            return redirect()->route('jobseeker.profile')->with('status', 'Profile photo updated.');
        }
        $data = $request->validate(['certificates' => ['required', 'array', 'min:1', 'max:5']] + AccountSetup::rules('certificates', []));
        $files = $data['certificates'];
        $disk = Storage::disk('local');
        $stored = [];
        try {
            DB::transaction(function () use ($user, $files, $kind, &$stored) {
                $owner = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
                abort_unless($owner->homeRoute() === 'jobseeker.dashboard', 403);
                $answers = $owner->setup_answers;
                $certificates = $answers['certificates'] ?? [];
                if (count($certificates) + count($files) > 5) {
                    throw ValidationException::withMessages(['certificates' => 'You can upload up to five certificates in total.']);
                }
                foreach ($files as $file) {
                    $path = $file->store('jobseeker-'.$kind.'/'.$owner->id, 'local');
                    abort_unless($path, 503, 'The file could not be saved.');
                    $stored[] = $path;
                }
                $answers[$kind] = [...$certificates, ...$stored];
                $owner->setup_answers = $answers;
                $owner->save();
            });
        } catch (\Throwable $exception) {
            $disk->delete($stored);
            throw $exception;
        }

        return redirect()->route('jobseeker.profile')->with('status', 'Certificates uploaded.');
    }

    public function show(Request $request, string $kind, ?string $index = null)
    {
        $user = $request->user();
        abort_unless($user->homeRoute() === 'jobseeker.dashboard', 403);
        if ($kind === 'photo') {
            abort_unless($index === null, 404);
            return PersonalProfilePhoto::show($user);
        }
        $path = $user->setup_answers['certificates'][$index] ?? null;
        $disk = Storage::disk('local');
        abort_unless(is_string($path) && dirname($path) === 'jobseeker-'.$kind.'/'.$user->id && $disk->exists($path), 404);
        $mime = $disk->mimeType($path);
        abort_unless(in_array($mime, ['image/jpeg', 'image/png'], true) || ($kind === 'certificates' && $mime === 'application/pdf'), 404);

        return response()->file($disk->path($path), [
            'Content-Type' => $mime, 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function destroyCertificate(Request $request, string $filename)
    {
        $path = DB::transaction(function () use ($request, $filename) {
            $owner = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            abort_unless($owner->homeRoute() === 'jobseeker.dashboard', 403);
            $path = 'jobseeker-certificates/'.$owner->id.'/'.$filename;
            $answers = $owner->setup_answers;
            $index = array_search($path, $answers['certificates'] ?? [], true);
            abort_if($index === false, 404);
            unset($answers['certificates'][$index]);
            $answers['certificates'] = array_values($answers['certificates']);
            $owner->setup_answers = $answers;
            $owner->save();
            return $path;
        });
        Storage::disk('local')->delete($path);

        return redirect()->to(route('jobseeker.profile').'#certificates')->with('status', 'Certificate deleted.');
    }
}
