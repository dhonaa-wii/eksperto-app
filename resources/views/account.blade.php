<x-account-layout title="My account">
    <h1 class="font-headline-lg text-headline-lg text-primary">My account</h1>
    <x-flash-status />
    @error('google') <p role="alert" class="text-error">{{ $message }}</p> @enderror
    <dl id="profile" class="my-5 space-y-3 sm:my-8 sm:space-y-4">
        <div><dt class="text-label-lg text-on-surface-variant">Name</dt><dd>{{ auth()->user()->name }}</dd></div>
        <div><dt class="text-label-lg text-on-surface-variant">Email address</dt><dd class="break-all">{{ auth()->user()->email }}</dd></div>
    </dl>
    @if (auth()->user()->account_type === 'personal' && auth()->user()->employer_verification_status === 'verified' && (auth()->user()->setup_answers['mode'] ?? null) === 'employer')
        <p class="mb-3 text-label-lg">Employer mode</p>
        <form id="mode-switch-form" method="post" action="{{ route('jobseeker.switch') }}" class="mb-4">
            @csrf
            <button class="auth-link min-h-11">Switch to Job Seeker</button>
        </form>
        <x-mode-switch-loading destination="Job Seeker" />
    @endif
    @if (auth()->user()->canAccessEmployerProfile())
        <a href="{{ route('employer.profile') }}" class="auth-link mb-4 inline-flex min-h-11 items-center">Employer profile</a>
    @endif
    @can('access-admin')
        <a class="auth-link mb-4 inline-block" href="{{ route('admin.dashboard') }}">Admin dashboard</a>
    @endcan
    @unless(auth()->user()->google_id)
        <form method="POST" data-update-icon="link" data-update-message="Connecting to Google…" action="{{ route('google.link') }}" class="mb-4">
            @csrf
            <button class="auth-link">Connect Google sign-in</button>
        </form>
    @endunless
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="rounded-lg tap-target bg-primary px-4 py-2 text-label-lg text-white hover:bg-primary-container">Log out</button>
    </form>
</x-account-layout>
