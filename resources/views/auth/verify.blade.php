<x-auth-card title="Verify your account">
    <div class="text-center">
        <span aria-hidden="true" class="material-symbols-outlined rounded-full bg-surface-container-low p-3 text-tertiary-container">verified_user</span>
        <h1 class="mt-5">Verify your account</h1>
        <p class="mt-2">Enter the six-digit verification code sent to your email address.</p>
        <div class="my-5 inline-flex max-w-full items-center gap-2 rounded-full bg-surface-container-low px-4 py-2"><span aria-hidden="true" class="material-symbols-outlined">mail</span><span class="break-all">{{ auth()->user()->email }}</span></div>
    </div>
    <form method="post" action="{{ route('verification.verify') }}" class="auth-form">
        @csrf
        <label class="sr-only" for="code">Six-digit verification code</label>
        <div class="relative" data-verification-code>
            <input class="auth-input text-center tracking-[0.7em]" type="text" name="code" id="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" minlength="6" maxlength="6" required>
            <div hidden aria-hidden="true" class="verification-digits">
                @for($digit = 0; $digit < 6; $digit++) <span></span> @endfor
            </div>
        </div>
        <button class="auth-primary is-verify">Verify Account</button>
    </form>
    <form class="mt-4 text-center" method="post" data-update-icon="mail" data-update-message="Sending verification code…" action="{{ route('verification.send') }}">@csrf <button class="auth-link">Resend code</button></form>
    <form class="mt-3 text-center" method="post" action="{{ route('logout') }}">@csrf <button class="auth-link">Log out</button></form>
</x-auth-card>
