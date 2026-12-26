<x-auth-card title="Reset your password">
    <h1>Reset your password</h1>
    <p class="auth-intro">Use 8+ characters with uppercase, lowercase, a number, and a symbol.</p>
    <form class="auth-form" method="post" data-update-icon="lock" data-update-message="Updating password…" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-auth-field name="email" type="email" label="Email Address" autocomplete="email" :value="$email" />
        <x-auth-field name="password" type="password" label="New Password" autocomplete="new-password" />
        <x-auth-field name="password_confirmation" type="password" label="Confirm New Password" autocomplete="new-password" />
        <button class="auth-primary">Reset Password</button>
    </form>
</x-auth-card>
