<x-auth-card title="Account successfully created">
    <div class="text-center">
        <span aria-hidden="true" class="material-symbols-outlined mb-5 rounded-full bg-tertiary-fixed p-4 text-on-tertiary-fixed">check</span>
        <h1>Account successfully created</h1>
        <p class="my-4">Your account has been verified.</p>
        <a href="{{ route('account') }}" class="auth-primary flex items-center justify-center">Continue to My Account</a>
    </div>
</x-auth-card>
