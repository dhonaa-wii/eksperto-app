@php
    $choice = old("items.$key.status", $part['missing'] ? 'problem' : ($part['status'] === 'ok' ? 'ok' : null));
    $selected = old("items.$key.reasons", $part['missing'] ? ['missing'] : []);
    $selected = is_array($selected) ? $selected : [];
    $other = old("items.$key.other");
@endphp
<fieldset class="review-check" data-review-check="{{ $part['label'] }}">
    <legend class="sr-only">Check {{ $part['label'] }}</legend>
    @if ($part['status'] === 'changed')
        <p class="review-previous"><strong>Check this again. The applicant made changes.</strong>@if ($part['note']) Your last note: {{ $part['note'] }}@endif</p>
    @endif
    <div class="review-check-options">
        <label class="is-verify">
            <input class="sr-only" type="radio" form="review-form" name="items[{{ $key }}][status]" value="ok" @checked($choice === 'ok') @disabled($part['missing'])>
            <span class="review-verify">Verify</span>
            <span class="review-verified"><span class="material-symbols-outlined" aria-hidden="true">check_circle</span>Verified</span>
        </label>
        <label><input type="radio" form="review-form" name="items[{{ $key }}][status]" value="problem" @checked($choice === 'problem')>Needs changes</label>
    </div>
    <div class="review-check-reasons" role="group" aria-labelledby="reasons-{{ $key }}">
        <p id="reasons-{{ $key }}">Select all reasons that apply</p>
        @foreach ($part['options'] + ['other' => 'Others'] as $code => $label)
            <label><input type="checkbox" form="review-form" name="items[{{ $key }}][reasons][]" value="{{ $code }}" @checked(in_array($code, $selected, true))>{{ $label }}</label>
        @endforeach
        <div class="review-check-other">
            <label for="other-{{ $key }}">Type the reason</label>
            <textarea class="auth-input" id="other-{{ $key }}" form="review-form" name="items[{{ $key }}][other]" rows="2" maxlength="500">{{ is_string($other) ? $other : '' }}</textarea>
        </div>
    </div>
</fieldset>
