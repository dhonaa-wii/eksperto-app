@foreach ([
    'resources/fonts/material-symbols-outlined.woff2',
    'node_modules/@fontsource-variable/inter/files/inter-latin-wght-normal.woff2',
    'node_modules/@fontsource-variable/plus-jakarta-sans/files/plus-jakarta-sans-latin-wght-normal.woff2',
] as $font)
    <link rel="preload" href="{{ Vite::asset($font) }}" as="font" type="font/woff2" crossorigin>
@endforeach
