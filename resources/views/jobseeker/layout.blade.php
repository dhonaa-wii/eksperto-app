<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | EKSPERTO</title>
    <x-font-preload />
    @vite('resources/css/landing.css')
</head>
<body class="jobseeker-page font-body-md text-on-surface">
    @php
        $employerMode = $user->canAccessEmployerProfile();
        $jobPostLinks = collect([
            'employer.requests.create' => 'Post a job',
            'employer.requests.index' => 'Posted jobs',
            'employer.requests.drafts' => 'Drafts',
        ])->map(fn ($label, $route) => ['label' => $label, 'url' => route($route), 'current' => request()->routeIs($route)]);
    @endphp
    <header class="jobseeker-header">
        <div class="jobseeker-header-inner">
            <button class="nav-menu-button" type="button" aria-label="Main menu" aria-expanded="false" aria-controls="dashboard-menu">
                <span class="material-symbols-outlined" aria-hidden="true">menu</span>
            </button>
            <a class="jobseeker-brand" href="{{ route($user->homeRoute()) }}">
                <span class="jobseeker-brand-copy"><strong>EKSPERTO</strong></span>
            </a>
            <nav id="dashboard-menu" class="jobseeker-nav" aria-label="Dashboard navigation">
                <a href="{{ route($user->homeRoute()) }}" @if(request()->routeIs($user->homeRoute())) class="is-active" aria-current="page" @endif><span class="nav-label" data-label="Home">Home</span></a>
                @if ($employerMode)
                    <x-nav-group label="Job post" :links="$jobPostLinks" :active="request()->routeIs('employer.requests.*')" />
                @else
                    <a href="{{ route('jobseeker.jobs.index') }}" @if(request()->routeIs('jobseeker.jobs.*')) class="is-active" aria-current="page" @endif><span class="nav-label" data-label="Find Jobs">Find Jobs</span></a>
                    <a role="link" aria-disabled="true"><span class="nav-label" data-label="Applications">Applications</span> <span class="material-symbols-outlined" aria-hidden="true">expand_more</span></a>
                @endif
            </nav>
            <div class="jobseeker-tools">
                @if ($employerMode)
                    <x-employer-notifications :user="$user" />
                @else
                    <button class="jobseeker-notifications" type="button" disabled aria-label="Notifications (preview)">
                        <span class="material-symbols-outlined" aria-hidden="true">notifications</span>
                    </button>
                @endif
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
    <script>
        (() => {
            const menu = document.getElementById('dashboard-menu');
            const button = document.querySelector('.nav-menu-button');
            const isOpen = () => button.getAttribute('aria-expanded') === 'true';
            const setOpen = open => button.setAttribute('aria-expanded', String(open));

            button.addEventListener('click', () => setOpen(!isOpen()));
            document.addEventListener('pointerdown', event => {
                if (!menu.contains(event.target) && !button.contains(event.target)) setOpen(false);
            });
            document.querySelector('.jobseeker-profile').addEventListener('pointerenter', event => {
                if (event.pointerType === 'mouse') setOpen(false);
            });
            menu.addEventListener('focusout', event => {
                if (event.relatedTarget && !menu.contains(event.relatedTarget) && event.relatedTarget !== button) setOpen(false);
            });
            document.addEventListener('keydown', event => {
                if (event.key === 'Escape' && isOpen()) {
                    setOpen(false);
                    button.focus();
                }
            });
            window.matchMedia('(min-width: 64rem)').addEventListener('change', () => setOpen(false));
        })();
    </script>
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
