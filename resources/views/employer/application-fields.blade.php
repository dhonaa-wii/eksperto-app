@php
    use App\Support\AccountSetup;
    use App\Support\EmployerApplication;
@endphp
@if ($part['status'] === 'problem' && $part['note'])
    <p class="application-note" id="note-{{ $key }}">{{ $part['note'] }}</p>
@endif
@if ($status === 'returned' && $part['status'] === 'problem')
    @if (EmployerApplication::canKeepDocument($part))
        <p class="application-choice">Correct the details above to match this document, or upload a new document. You don’t need to do both.</p>
    @endif
    @foreach ($part['fields'] as $field)
        @php
            $value = $answers[$field] ?? null;
            $photo = $field === 'id_photo';
            $keepable = EmployerApplication::canKeepDocument($part);
            $optional = $keepable || in_array($field, ['street', 'organization_link'], true) || ($field === 'industry' && !$organization);
        @endphp
        <div class="profile-field" @if ($field === 'city' && !$options['city']) hidden @endif>
            <label for="edit-{{ $field }}">{{ AccountSetup::label($field, $organization) }}{{ $optional ? ' (optional)' : '' }}</label>
            @if ($part['document'])
                <input class="auth-input" id="edit-{{ $field }}" name="{{ $field }}" type="file" data-saved="" @required(!$keepable)
                       accept="{{ $photo ? '.jpg,.jpeg,.png' : '.pdf,.jpg,.jpeg,.png' }}" aria-describedby="hint-{{ $field }}{{ $part['note'] ? ' note-'.$key : '' }}">
                <p class="setup-hint" id="hint-{{ $field }}">{{ $photo ? 'JPG or PNG' : 'PDF, JPG, or PNG' }}, up to 5 MB.</p>
            @elseif (isset($options[$field]))
                <select class="auth-input" id="edit-{{ $field }}" name="{{ $field }}" data-saved="{{ $saved[$field] ?? '' }}" @required(!$optional) @disabled(!$options[$field])>
                    <option value="">Choose from the list</option>
                    @foreach ($options[$field] as $code => $text)
                        <option value="{{ $code }}" @selected(is_scalar($value) && (string) $value === (string) $code)>{{ $text }}</option>
                    @endforeach
                </select>
            @else
                <input class="auth-input" id="edit-{{ $field }}" name="{{ $field }}" value="{{ is_string($value) ? $value : '' }}" data-saved="{{ $saved[$field] ?? '' }}" @required(!$optional)
                       type="{{ match ($field) { 'mobile' => 'tel', 'organization_link' => 'url', default => 'text' } }}"
                       maxlength="{{ match ($field) { 'mobile' => 24, 'organization_link' => 2048, default => 255 } }}">
            @endif
        </div>
    @endforeach
    @if ($key === 'address')
        <p id="address-feedback" role="status" hidden></p>
    @endif
@elseif (!$part['document'])
    <dl class="application-values">
        @foreach ($part['values'] as $label => $value)
            <div><dt>{{ $label }}</dt><dd>{{ filled($value) ? $value : 'Not provided' }}</dd></div>
        @endforeach
    </dl>
@endif
