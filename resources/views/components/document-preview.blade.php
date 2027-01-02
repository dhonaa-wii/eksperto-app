@props(['url', 'label', 'path'])
<div class="review-document">
    @if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'pdf')
        <iframe src="{{ $url }}" title="{{ $label }}" class="block h-[65vh] w-full rounded-lg border border-outline-variant"></iframe>
        <a href="{{ $url }}" target="_blank" rel="noopener" class="auth-link inline-flex min-h-11 items-center">Open {{ $label }} in a new tab</a>
    @else
        <img src="{{ $url }}" loading="lazy" alt="{{ $label }}" class="block h-auto max-h-[80vh] max-w-full rounded-lg object-contain">
    @endif
</div>
