@props(['name', 'label', 'type' => 'text', 'icon' => null, 'value' => null])
<div>
    <label for="{{ $name }}">{{ $label }}</label>
    <div class="relative flex items-center">
        @if($icon)<span aria-hidden="true" @class(['auth-icon material-symbols-outlined', 'is-security' => $icon === 'lock'])>{{ $icon }}</span>@endif
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" required
            @if($type !== 'password') value="{{ old($name, $value) }}" @endif
            @error($name) aria-invalid="true" @enderror
            {{ $attributes->class(['auth-input', 'with-icon' => $icon, 'with-toggle' => $type === 'password']) }}>
        @if($type === 'password')
            <button type="button" class="auth-toggle" aria-label="Show {{ strtolower($label) }}" aria-pressed="false" data-toggle-password="{{ $name }}">
                <span aria-hidden="true" class="material-symbols-outlined">visibility</span>
            </button>
        @endif
    </div>
</div>
