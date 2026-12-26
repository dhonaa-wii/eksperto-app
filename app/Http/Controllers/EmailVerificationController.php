<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class EmailVerificationController extends Controller
{
    public function notice(Request $request)
    {
        return !$request->user()->needsEmailVerification()
            ? redirect()->route('account')
            : view('auth.verify');
    }

    public function resend(Request $request)
    {
        if (!$request->user()->needsEmailVerification()) {
            return redirect()->route('account');
        }

        try {
            $request->user()->sendEmailVerificationNotification();
        } catch (TransportExceptionInterface) {
            return back()->withErrors(['code' => 'We could not send the verification email. Please try again in a minute.']);
        }

        return back()->with('status', 'A new verification code has been sent.');
    }

    public function verify(Request $request)
    {
        $user = $request->user();
        if (!$user->needsEmailVerification()) {
            return redirect()->route('account');
        }

        $request->validate(['code' => ['required', 'digits:6']]);
        $updated = User::whereKey($user->id)->whereNull('email_verified_at')
            ->where('verification_digest', $user->verificationDigest($request->string('code')->toString()))
            ->where('verification_expires_at', '>', now())
            ->update(['email_verified_at' => now(), 'verification_digest' => null, 'verification_expires_at' => null]);

        if (!$updated) {
            throw ValidationException::withMessages(['code' => 'The code is incorrect or expired.']);
        }

        event(new Verified($user->refresh()));

        if ($user->is_admin) {
            return redirect()->route($user->homeRoute());
        }

        return redirect()->route($user->setup_completed_at ? 'registration.success' : 'account.setup');
    }
}
