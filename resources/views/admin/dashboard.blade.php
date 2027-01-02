<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', isset($application) ? 'Account verification' : (request()->routeIs('admin.accounts.verified') ? 'Verified accounts' : (isset($applications) ? 'Pending review' : 'Admin dashboard'))) | EKSPERTO</title>
    <x-font-preload />
    @vite('resources/css/landing.css')
</head>
<body @class(['bg-surface font-body-md text-body-md text-on-surface', 'review-page' => isset($applications) || isset($application)])>
    @php
        $sections = ['posts' => 'Review Post', 'accounts' => 'Pending review'];
        $selected = match (true) {
            isset($application) => 'accounts',
            request()->routeIs('admin.accounts.verified', 'employers.*') => 'verified',
            default => request()->query('review'),
        };
        $accountLinks = [
            ['label' => $sections['accounts'], 'url' => route('admin.dashboard', ['review' => 'accounts']), 'current' => $selected === 'accounts'],
            ['label' => 'Verified', 'url' => route('admin.accounts.verified'), 'current' => $selected === 'verified'],
        ];
    @endphp
    <header class="admin-topbar sticky top-0 z-50 bg-surface-container-lowest border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-margin md:px-margin-tablet lg:px-margin-desktop flex items-center lg:justify-between gap-x-1 lg:gap-x-space-md h-16">
            <button class="admin-menu-button" type="button" aria-label="Admin menu" aria-expanded="false" aria-controls="admin-menu">
                <span class="material-symbols-outlined" aria-hidden="true">menu</span>
            </button>
            <a class="inline-flex h-16 items-center max-lg:mr-auto font-headline-sm text-headline-sm tracking-tight text-primary" href="{{ route('admin.dashboard') }}">EKSPERTO</a>
            <nav id="admin-menu" aria-label="Admin navigation" class="admin-menu flex items-center gap-8 xl:gap-12">
                <a class="inline-flex min-h-11 items-center font-label-lg text-label-lg whitespace-nowrap text-on-surface-variant hover:text-on-surface transition-colors"
                   href="{{ route('admin.dashboard') }}"
                   @if ($selected === null) aria-current="page" @endif><span class="nav-label" data-label="Dashboard">Dashboard</span></a>
                <x-nav-group label="Employer accounts" :links="$accountLinks" :active="in_array($selected, ['accounts', 'verified'], true)" />
            </nav>
            <div class="jobseeker-tools">
                <button class="jobseeker-notifications" type="button" disabled aria-label="Notifications (preview)">
                    <span class="material-symbols-outlined" aria-hidden="true">notifications</span>
                </button>
                <x-profile-dropdown name="administrator">
                    <x-slot:avatar>A</x-slot:avatar>
                    <a href="{{ route('account') }}"><span class="material-symbols-outlined" aria-hidden="true">settings</span>Settings</a>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"><span class="material-symbols-outlined" aria-hidden="true">logout</span>Log out</button>
                    </form>
                </x-profile-dropdown>
            </div>
        </div>
    </header>
    <script>
        const adminMenu = document.getElementById('admin-menu');
        const adminMenuButton = document.querySelector('.admin-menu-button');
        const setAdminMenu = open => adminMenuButton.setAttribute('aria-expanded', String(open));
        const adminMenuIsOpen = () => adminMenuButton.getAttribute('aria-expanded') === 'true';

        adminMenuButton.addEventListener('click', () => setAdminMenu(!adminMenuIsOpen()));
        document.addEventListener('pointerdown', event => {
            if (!adminMenu.contains(event.target) && !adminMenuButton.contains(event.target)) setAdminMenu(false);
        });
        adminMenu.addEventListener('focusout', event => {
            if (event.relatedTarget && !adminMenu.contains(event.relatedTarget) && event.relatedTarget !== adminMenuButton) setAdminMenu(false);
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && adminMenuIsOpen()) {
                setAdminMenu(false);
                adminMenuButton.focus();
            }
        });
    </script>
    <main class="max-w-7xl mx-auto px-margin md:px-margin-tablet lg:px-margin-desktop">
        @hasSection('content')
            <div class="admin-content">@yield('content')</div>
        @elseif (isset($application))
            @include('admin.application')
        @elseif ($selected === 'verified' && isset($applications))
            @include('admin.review-accounts')
        @elseif (is_string($selected) && isset($sections[$selected]))
            @if ($selected === 'accounts')
                @include('admin.review-accounts')
            @else
                <h1 class="my-space-lg font-headline-sm text-headline-sm text-primary">{{ $sections[$selected] }}</h1>
            @endif
        @endif
    </main>
    <x-flash-status />
</body>
</html>
