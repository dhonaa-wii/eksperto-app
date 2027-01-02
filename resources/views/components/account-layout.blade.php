@props(['title'])
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | EKSPERTO</title>
    <x-font-preload />
    @vite('resources/css/landing.css')
</head>
<body class="min-h-screen bg-surface font-body-md text-on-surface">
    <header class="border-b border-outline-variant bg-white">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-5 md:px-12">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-headline-sm text-headline-sm text-primary">
                EKSPERTO
            </a>
            <a href="{{ route('home') }}" class="text-label-lg text-primary hover:underline">Home</a>
        </div>
    </header>
    <main class="mx-auto my-5 grid grid-cols-[minmax(0,1fr)] max-w-5xl px-4 sm:my-16 md:grid-cols-2">
        <div aria-hidden="true" class="overflow-hidden rounded-t-xl bg-primary md:rounded-l-xl md:rounded-tr-none">
            <img src="{{ asset('images/landing/hero.svg') }}" alt="" class="h-24 w-full sm:h-32 object-cover object-right md:h-full">
        </div>
        <div class="rounded-b-xl border border-outline-variant min-w-0 wrap-anywhere bg-white p-4 sm:p-6 md:rounded-r-xl md:rounded-bl-none lg:p-12">
            {{ $slot }}
        </div>
    </main>
</body>
</html>
