<x-auth-card title="Create your account">
    <h1>Create your account</h1>
    <form method="post" action="{{ route('register.begin') }}" class="auth-form">
        @csrf
        <x-auth-field name="email" label="Email address" type="email" autocomplete="email" maxlength="255" placeholder="juan@example.com" :value="session('registration_email')" />
        <button class="auth-primary">Continue</button>
    </form>
    <x-google-button />
    <p class="mt-3 text-center">Already have an account? <a class="auth-link" href="{{ route('login') }}">Log In</a></p>
</x-auth-card>
