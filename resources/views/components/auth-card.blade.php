@props(['title', 'wide' => false])
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | EKSPERTO</title>
    <x-font-preload />
    @vite(['resources/css/landing.css', 'resources/js/auth.js'])
</head>
<body class="min-h-screen flex flex-col bg-surface font-body-md text-body-md text-on-surface">
<header class="fixed top-0 w-full z-50 bg-surface-container-lowest border-b border-outline-variant">
<div class="h-16 max-w-7xl mx-auto px-margin md:px-margin-tablet lg:px-margin-desktop flex items-center justify-between">
<a class="flex items-center gap-space-sm text-primary" href="{{ route('home') }}">
<span class="font-headline-sm text-headline-sm tracking-tight text-primary">EKSPERTO</span>
</a>
<div class="flex flex-wrap items-center gap-space-md sm:gap-space-lg">
<nav class="flex flex-wrap items-center gap-space-md sm:gap-space-lg">
<a class="font-body-md text-body-md text-on-surface-variant hover:text-on-surface transition-colors" href="{{ route('home') }}">Back to Home</a>
<a class="font-body-md text-body-md text-on-surface-variant hover:text-on-surface transition-colors" href="{{ route('home') }}#faq">Help</a>
</nav>
<div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
<span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
</div>
</div>
</div>
</header>
<main class="flex flex-1 items-center justify-center px-4 pt-20 pb-5 sm:pt-24 sm:pb-8">
    <div @class(['auth-card', 'auth-card-wide' => $wide])>
        <x-flash-status />
        @if($errors->any())
            <ul class="auth-message text-error" role="alert">
                @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        @endif
        {{ $slot }}
    </div>
</main>
<footer class="w-full bg-surface-container-lowest border-t border-outline-variant py-space-lg">
<div class="max-w-7xl mx-auto px-margin md:px-margin-tablet lg:px-margin-desktop flex flex-col sm:flex-row items-center justify-between gap-space-md font-body-sm text-body-sm text-on-surface-variant">
<span>© {{ now()->year }} EKSPERTO</span>
<div class="flex flex-wrap items-center gap-space-md sm:gap-space-lg">
<x-policy-link policy="terms" />
<x-policy-link policy="privacy" />
<a class="text-on-surface-variant hover:text-on-surface transition-colors" href="{{ route('home') }}#faq">Help Center</a>
</div>
</div>
</footer>
</body>
</html>
