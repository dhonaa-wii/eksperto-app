@php([$class, $statusIcon, $statusLabel] = $partStatus($part))
<span class="application-status {{ $class }}"><span class="material-symbols-outlined" aria-hidden="true">{{ $statusIcon }}</span>{{ $statusLabel }}</span>
