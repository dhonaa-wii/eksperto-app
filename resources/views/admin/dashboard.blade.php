<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($application) ? 'Account verification' : 'Admin dashboard' }} | EKSPERTO</title>
    @vite('resources/css/landing.css')
</head>
<body @class(['bg-surface font-body-md text-body-md text-on-surface', 'review-page' => isset($applications) || isset($application)])>
    @php
        $sections = ['posts' => 'Review Post', 'accounts' => 'Review Accounts'];
        $selected = isset($application) ? 'accounts' : request()->query('review');
    @endphp
    <header class="admin-topbar sticky top-0 z-50 bg-surface-container-lowest border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-margin max-[360px]:px-2 md:px-margin-tablet lg:px-margin-desktop flex flex-wrap sm:flex-nowrap items-center justify-between gap-x-space-md max-[360px]:gap-x-1 sm:h-16">
            <a class="inline-flex h-16 items-center font-headline-sm text-headline-sm tracking-tight text-primary" href="{{ route('admin.dashboard') }}">EKSPERTO</a>
            <nav aria-label="Admin navigation" class="order-last sm:order-none flex w-full sm:w-auto items-center gap-8 xl:gap-12">
                <a class="inline-flex min-h-11 items-center font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors"
                   href="{{ route('admin.dashboard') }}"
                   @if ($selected === null) aria-current="page" @endif>Dashboard</a>
                <a class="inline-flex min-h-11 items-center font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors"
                   href="{{ route('admin.dashboard', ['review' => 'accounts']) }}"
                   @if ($selected === 'accounts') aria-current="page" @endif>{{ $sections['accounts'] }}</a>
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
    <main class="max-w-7xl mx-auto px-margin md:px-margin-tablet lg:px-margin-desktop">
        @if (isset($application))
            @include('admin.application')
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
