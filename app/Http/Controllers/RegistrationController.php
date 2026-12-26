<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class RegistrationController extends Controller
{
    public function begin(Request $request)
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => Str::lower(trim($request->input('email')))]);
        }
        $data = $request->validate(['email' => ['required', 'email', 'max:255', 'unique:users,email']]);
        $request->session()->forget('google_registration');
        $request->session()->put('registration_email', $data['email']);

        return redirect()->route('register.password');
    }

    public function password(Request $request)
    {
        return $request->session()->has('registration_email') || $request->session()->has('google_registration')
            ? view('auth.register-password')
            : redirect()->route('register');
    }

    public function store(Request $request)
    {
        $google = $request->session()->get('google_registration');
        if ($google && $google['expires_at'] < now()->timestamp) {
            $request->session()->forget('google_registration');
            return redirect()->route('register')->withErrors(['google' => 'Your Google sign-in expired. Please continue with Google again.']);
        }

        $email = $google['email'] ?? $request->session()->get('registration_email');
        if (!$email) {
            return redirect()->route('register');
        }
        $request->merge(['email' => $email]);
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => $google ? ['prohibited'] : ['required', 'string', 'confirmed', 'max:72', Password::min(8)->mixedCase()->numbers()->symbols()],
            'terms' => ['accepted'],
        ]);

        $user = new User(['name' => $google['name'] ?? '', 'email' => $email, 'password' => $data['password'] ?? Str::random(64)]);
        $user->terms_accepted_at = now();
        $user->google_id = $google['id'] ?? null;
        try {
            $user->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => 'This account already exists. Please log in.']);
        }

        $request->session()->forget(['registration_email', 'google_registration']);
        Auth::login($user);
        $request->session()->regenerate();
        try {
            event(new Registered($user));
        } catch (TransportExceptionInterface) {
            return redirect()->route('verification.notice')->withErrors(['code' => 'Your account was created, but the email could not be delivered. Please resend the code.']);
        }

        return redirect()->route($user->homeRoute());
    }
}
