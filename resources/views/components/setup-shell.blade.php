@props(['title', 'pageTitle' => null])
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle ?? $title }} | EKSPERTO</title>
    <x-font-preload />
    @vite('resources/css/landing.css')
</head>
<body class="setup-page bg-surface font-body-md text-on-surface">
    <header class="setup-header">
        <div class="setup-header-inner">
            <div class="setup-brand">
                <a href="{{ route('home') }}">EKSPERTO</a>
                <span>{{ $title }}</span>
            </div>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="setup-logout" type="submit">
                    <span class="material-symbols-outlined" aria-hidden="true">logout</span>
                    Log out
                </button>
            </form>
        </div>
    </header>
    {{ $slot }}
    <footer class="setup-footer">
        <div class="setup-footer-inner">
            <span>© {{ now()->year }} EKSPERTO</span>
            <nav aria-label="Footer">
                <x-policy-link policy="terms" />
                <x-policy-link policy="privacy" />
                <a href="{{ route('home') }}#faq">Help Center</a>
            </nav>
        </div>
    </footer>
    <x-mode-switch-confirmation />
</body>
</html>
