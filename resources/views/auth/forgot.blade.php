<x-auth-card title="Forgot your password?">
    <h1>Forgot your password?</h1>
    <p class="auth-intro">Enter your registered email address to recover your account.</p>
    <form class="auth-form" method="post" data-update-icon="mail" data-update-message="Sending reset instructions…" action="{{ route('password.email') }}">
        @csrf
        <x-auth-field name="email" type="email" label="Email Address" autocomplete="email" icon="mail" />
        <button class="auth-primary">Send Reset Instructions</button>
    </form>
    <p class="mt-6 text-center"><a class="auth-link" href="{{ route('login') }}">Back to Login</a></p>
</x-auth-card>
