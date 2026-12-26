@php
    $label = \App\Support\ResumeFields::LABELS[$key];
    $saved = $resume['fields'][$key] ?? '';
    $value = $editing ? old("fields.$key", $saved) : $saved;
    $value = is_string($value) ? $value : '';
@endphp
@if ($editing || filled($value))
    <div class="resume-field">
        @if ($showLabel ?? false)
            <strong>{{ $label }}</strong>
        @endif
        @if ($editing)
            <textarea rows="1" name="fields[{{ $key }}]" aria-label="{{ $label }}" maxlength="{{ \App\Support\ResumeFields::limit($key) }}"
                placeholder="{{ $hint ?? $label }}" data-saved="{{ $saved }}">{{ $value }}</textarea>
            @error("fields.$key") <small role="alert" class="text-error">{{ $message }}</small> @enderror
        @elseif (in_array($key, ['technical', 'soft'], true))
            <ul>@foreach (preg_split('/\R/u', $value, -1, PREG_SPLIT_NO_EMPTY) as $skill)<li>{{ $skill }}</li>@endforeach</ul>
        @elseif ($key === 'education_history')
            @foreach (preg_split('/(?:\R\h*){2,}/u', trim($value)) as $school)
                @php($lines = preg_split('/\R/u', $school))
                <div class="resume-school"><strong>{{ array_shift($lines) }}</strong>
                    @foreach ($lines as $line)<div>{{ $line }}</div>@endforeach
                </div>
            @endforeach
        @else
            <div>{!! nl2br(e($value)) !!}</div>
        @endif
    </div>
@endif
