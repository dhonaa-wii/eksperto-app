<x-auth-card title="Log in">
    <h1>Welcome back</h1>
    <p class="auth-intro">Sign in to your EKSPERTO account to continue.</p>
    <form class="auth-form login-form" method="post" action="{{ route('login.store') }}">
        @csrf
        <x-auth-field name="email" label="Email address" type="email" autocomplete="username" icon="mail" placeholder="name@company.com" />
        <x-auth-field name="password" label="Password" type="password" autocomplete="current-password" icon="lock" placeholder="Enter your password" />
        <div class="flex flex-wrap items-center justify-between gap-2">
            <label class="flex items-center gap-2"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Remember me</label>
            <a class="auth-link" href="{{ route('password.request') }}">Forgot password?</a>
        </div>
        <button class="auth-primary">Log In</button>
    </form>
    <x-google-button />
    <p class="mt-6 text-center">Don't have an account? <a class="auth-link" href="{{ route('register') }}">Create an account</a></p>
</x-auth-card>
