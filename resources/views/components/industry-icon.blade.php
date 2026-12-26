@props(['industry'])
<span {{ $attributes->class('material-symbols-outlined') }} aria-hidden="true">{{ \App\Support\Industries::icon($industry) }}</span>
