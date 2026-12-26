@php($google = session('google_registration'))
<x-auth-card :title="$google ? 'Finish registration' : 'Create your password'">
    <h1>{{ $google ? 'Finish registration' : 'Create your password' }}</h1>
    <p class="auth-intro">{{ $google['email'] ?? session('registration_email') }} · <a class="auth-link" href="{{ route('register') }}">Change email</a></p>
    <form method="post" action="{{ route('register.store') }}" class="auth-form">
        @csrf
        @unless($google)
            <x-auth-field name="password" label="Password" type="password" autocomplete="new-password" minlength="8" aria-describedby="password-guide" />
            <meter id="strength" class="block h-2 w-full" min="0" max="4" value="0" aria-label="Password strength"></meter>
            <p id="password-guide">Use 8+ characters with uppercase, lowercase, a number, and a symbol.</p>
            <x-auth-field name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" />
        @endunless
        <label class="flex items-start gap-2"><input class="mt-1" type="checkbox" name="terms" required value="1" @checked(old('terms'))>
            <span>I agree to the <x-policy-link policy="terms" /> and <x-policy-link policy="privacy" />.</span>
        </label>
        <button class="auth-primary">Create account</button>
    </form>
</x-auth-card>
