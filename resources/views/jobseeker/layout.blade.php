<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | EKSPERTO</title>
    @vite('resources/css/landing.css')
</head>
<body class="jobseeker-page font-body-md text-on-surface">
    @php($employerMode = $user->canAccessEmployerProfile())
    <header class="jobseeker-header">
        <div class="jobseeker-header-inner">
            <a class="jobseeker-brand" href="{{ route($user->homeRoute()) }}">
                <span class="jobseeker-brand-copy"><strong>EKSPERTO</strong></span>
            </a>
            <nav class="jobseeker-nav" aria-label="Dashboard navigation">
                <a href="{{ route($user->homeRoute()) }}" @if(request()->routeIs($user->homeRoute())) class="is-active" aria-current="page" @endif>Home</a>
                @if ($employerMode)
                    <details class="service-request-nav">
                        <summary @class(['is-active' => request()->routeIs('employer.requests.*')])>Request service <span class="material-symbols-outlined" aria-hidden="true">expand_more</span></summary>
                        <div class="jobseeker-profile-options">
                            <a href="{{ route('employer.requests.index') }}" @if(request()->routeIs('employer.requests.index')) aria-current="page" @endif>Posted request</a>
                            <a href="{{ route('employer.requests.create') }}" @if(request()->routeIs('employer.requests.create')) aria-current="page" @endif>New request</a>
                        </div>
                    </details>
                    <script>
                        const serviceNav = document.querySelector('.service-request-nav');
                        const serviceTrigger = serviceNav.querySelector('summary');
                        let openedOnHover = false;

                        serviceNav.addEventListener('pointerenter', event => {
                            if (event.pointerType === 'mouse' && !serviceNav.open) {
                                openedOnHover = true;
                                serviceNav.open = true;
                            }
                        });
                        serviceNav.addEventListener('pointerleave', event => {
                            if (event.pointerType === 'mouse' && openedOnHover && !serviceNav.querySelector('a:focus')) {
                                serviceNav.open = false;
                            }
                            openedOnHover = false;
                        });
                        serviceTrigger.addEventListener('click', event => {
                            if (openedOnHover && serviceNav.open && event.detail > 0) event.preventDefault();
                            openedOnHover = false;
                        });
                        document.addEventListener('pointerdown', event => {
                            if (!serviceNav.contains(event.target)) serviceNav.open = false;
                        });
                        serviceNav.addEventListener('focusout', event => {
                            if (!serviceNav.contains(event.relatedTarget)) serviceNav.open = false;
                        });
                        document.addEventListener('keydown', event => {
                            if (event.key === 'Escape' && serviceNav.open) {
                                serviceNav.open = false;
                                serviceTrigger.focus();
                            }
                        });
                    </script>
                @else
                    <a role="link" aria-disabled="true">Find Jobs</a>
                    <a role="link" aria-disabled="true">Applications <span class="material-symbols-outlined" aria-hidden="true">expand_more</span></a>
                    <a role="link" aria-disabled="true">Job Orders</a>
                    <a role="link" aria-disabled="true">Completed Projects <span class="material-symbols-outlined" aria-hidden="true">expand_more</span></a>
                @endif
            </nav>
            <label class="jobseeker-search">
                <span class="material-symbols-outlined" aria-hidden="true">search</span>
                <span class="sr-only">Search jobs, skills, or credentials</span>
                <input type="search" placeholder="Search jobs, skills, credentials" readonly>
                <span class="material-symbols-outlined jobseeker-search-tune" aria-hidden="true">tune</span>
            </label>
            <div class="jobseeker-tools">
                <button class="jobseeker-notifications" type="button" disabled aria-label="Notifications (preview)">
                    <span class="material-symbols-outlined" aria-hidden="true">notifications</span>
                    <span class="jobseeker-notification-dot" aria-hidden="true"></span>
                </button>
                <x-profile-dropdown :name="$user->name" :role="$employerMode ? 'Employer' : 'Job Seeker'" :employer-mode="$employerMode">
                    <x-slot:avatar>
                        @if (\App\Support\PersonalProfilePhoto::path($user))
                            <img class="size-full rounded-full object-cover" src="{{ $employerMode ? route('employer.photos.show', 'portrait') : route('jobseeker.media.show', 'photo') }}" alt="">
                        @else
                            {{ mb_substr($user->name, 0, 1) }}
                        @endif
                    </x-slot:avatar>
                    <a href="{{ route($employerMode ? 'employer.profile' : 'jobseeker.profile') }}"><span class="material-symbols-outlined" aria-hidden="true">person</span>Profile</a>
                    @if ($user->account_type === 'personal')
                    <form id="mode-switch-form" method="post" action="{{ route($employerMode ? 'jobseeker.switch' : 'employer.switch') }}">
                        @csrf
                        <button type="submit"><span class="material-symbols-outlined" aria-hidden="true">swap_horiz</span>{{ $employerMode ? 'Switch to Job Seeker' : 'Switch to employer' }}</button>
                    </form>
                    @endif
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"><span class="material-symbols-outlined" aria-hidden="true">logout</span>Log out</button>
                    </form>
                    <a href="{{ route('account') }}"><span class="material-symbols-outlined" aria-hidden="true">settings</span>Settings</a>
                </x-profile-dropdown>
            </div>
        </div>
    </header>
    <main class="jobseeker-main">@yield('content')</main>
    <footer class="jobseeker-footer">
        <div class="jobseeker-footer-inner">
            <span>© {{ now()->year }} EKSPERTO</span>
            <nav aria-label="Footer">
                <x-policy-link policy="terms" />
                <x-policy-link policy="privacy" />
                <a href="{{ route('home') }}#faq">Help Center</a>
            </nav>
        </div>
    </footer>
    @if ($user->account_type === 'personal')
        <x-mode-switch-loading :destination="$employerMode ? 'Job Seeker' : 'Employer'" />
    @endif
    <x-mode-switch-confirmation />
    <x-flash-status />
</body>
</html>
