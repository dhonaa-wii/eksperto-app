@props(['id', 'icon'])
<dialog id="{{ $id }}" aria-labelledby="{{ $id }}-label"
    class="loading-dialog fixed inset-0 m-auto w-fit max-w-[calc(100%-2rem)] rounded-2xl border border-outline-variant bg-surface px-6 py-5 text-center text-primary shadow-xl sm:px-10 sm:py-7">
    <span class="mode-switch-symbol material-symbols-outlined" aria-hidden="true">{{ $icon }}</span>
    <p id="{{ $id }}-label" class="mt-3 font-headline-sm text-base sm:text-lg">{{ $slot }}</p>
</dialog>
