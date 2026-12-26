<?php

namespace App\Http\Controllers;

use App\Models\User;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class GoogleSessionController extends Controller
{
    public function redirect(Request $request)
    {
        $request->session()->forget(['google_registration', 'google_link_user', 'registration_email']);
        if (!config('services.google.client_id') || !config('services.google.client_secret')) {
            return back()->withErrors(['google' => 'Google sign-in is unavailable. Please continue with email.']);
        }

        return Socialite::driver('google')->redirect();
    }

    public function link(Request $request)
    {
        $response = $this->redirect($request);
        if (config('services.google.client_id') && config('services.google.client_secret')) {
            $request->session()->put('google_link_user', $request->user()->id);
        }

        return $response;
    }

    public function callback(Request $request)
    {
        $linkUser = $request->session()->pull('google_link_user');
        $returnRoute = $request->user() ? 'account' : 'login';
        if (!$request->filled('code') || !config('services.google.client_id') || !config('services.google.client_secret')) {
            return redirect()->route($returnRoute)->withErrors(['google' => 'Google sign-in was not completed. Please try again.']);
        }

        try {
            $profile = Socialite::driver('google')->user();
        } catch (InvalidStateException|GuzzleException) {
            return redirect()->route($returnRoute)->withErrors(['google' => 'Google sign-in expired or is unavailable. Please try again.']);
        }

        if (!$profile->getId() || !filter_var($profile->getEmail(), FILTER_VALIDATE_EMAIL) || ($profile->user['email_verified'] ?? false) !== true) {
            return redirect()->route($returnRoute)->withErrors(['google' => 'A verified Google email address is required.']);
        }

        if ($linkUser !== null || $request->user()) {
            $local = $request->user();
            if (!$local || $local->id !== $linkUser || !$local->hasVerifiedEmail() || strcasecmp($local->email, $profile->getEmail()) !== 0) {
                return redirect()->route($returnRoute)->withErrors(['google' => 'Choose the Google account with your verified EKSPERTO email.']);
            }

            try {
                $linked = User::whereKey($local->id)->whereNull('google_id')->update(['google_id' => $profile->getId()]);
            } catch (UniqueConstraintViolationException) {
                $linked = false;
            }
            return $linked ? redirect()->route('account')->with('status', 'Google sign-in connected.')
                : redirect()->route('account')->withErrors(['google' => 'This Google sign-in is already connected.']);
        }

        $user = User::where('google_id', $profile->getId())->first();
        if ($user) {
            Auth::login($user);
            $request->session()->regenerate();
            if ($user->is_admin) {
                $request->session()->forget('url.intended');
            }
            return redirect()->intended(route($user->homeRoute()));
        }

        $email = Str::lower($profile->getEmail());
        if (User::whereRaw('LOWER(email) = ?', [$email])->exists()) {
            return redirect()->route('login')->withErrors(['google' => 'Sign in with your password first, then connect Google from My account.']);
        }

        $request->session()->regenerate();
        $request->session()->put('google_registration', [
            'id' => $profile->getId(), 'email' => $email, 'name' => $profile->getName(),
            'expires_at' => now()->addMinutes(15)->timestamp,
        ]);

        return redirect()->route('register.password');
    }
}
