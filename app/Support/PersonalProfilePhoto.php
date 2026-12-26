<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PersonalProfilePhoto
{
    public const RULES = ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'];

    private static function paths(User $user): array
    {
        if ($user->account_type !== 'personal') {
            return [];
        }
        $answers = $user->setup_answers ?? [];
        $candidates = [
            'jobseeker-photo/'.$user->id => $answers['photo'] ?? null,
            'employer-photos/'.$user->id.'/portrait' => $answers['employer_media']['portrait'] ?? null,
        ];

        return array_filter($candidates, fn ($path, $directory) => is_string($path)
            && dirname($path) === $directory, ARRAY_FILTER_USE_BOTH);
    }

    public static function path(User $user): ?string
    {
        foreach (self::paths($user) as $path) {
            if (Storage::disk('local')->exists($path)) {
                return $path;
            }
        }

        return null;
    }

    public static function show(User $user)
    {
        $path = self::path($user);
        abort_unless($path, 404);
        $disk = Storage::disk('local');
        $mime = $disk->mimeType($path);
        abort_unless(in_array($mime, ['image/jpeg', 'image/png'], true), 404);

        return response()->file($disk->path($path), [
            'Content-Type' => $mime, 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public static function replace(User $user, UploadedFile $file): void
    {
        $mode = $user->homeRoute();
        $disk = Storage::disk('local');
        $path = null;
        try {
            $previous = DB::transaction(function () use ($user, $file, $mode, &$path) {
                $owner = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
                abort_unless($owner->account_type === 'personal' && $owner->homeRoute() === $mode
                    && in_array($mode, ['jobseeker.dashboard', 'employer.dashboard'], true), 403);
                $previous = self::paths($owner);
                $path = $file->store('jobseeker-photo/'.$owner->id, 'local');
                abort_unless($path, 503, 'Your photo could not be saved.');
                $answers = $owner->setup_answers;
                $answers['photo'] = $path;
                unset($answers['employer_media']['portrait']);
                $owner->setup_answers = $answers;
                $owner->save();

                return $previous;
            });
        } catch (\Throwable $exception) {
            if ($path) {
                $disk->delete($path);
            }
            throw $exception;
        }
        $disk->delete(array_values($previous));
    }
}
