@props(['policy'])
@php
    $url = config("app.{$policy}_url");
    $label = $policy === 'terms' ? 'Terms of Use' : 'Privacy Policy';
@endphp
@if($url)
    <a class="auth-link" href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $label }}</a>
@else
    <span>{{ $label }}</span>
@endif
