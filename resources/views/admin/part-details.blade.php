@foreach ($keys as $key)
    @if ($parts[$key]['status'] === 'changed')
        <p class="review-previous mt-3"><strong>{{ $parts[$key]['label'] }} updated by the applicant.</strong> Your last note: {{ $parts[$key]['note'] }}</p>
    @endif
@endforeach
<dl class="mt-3 grid gap-3">
    @foreach ($keys as $key)
        @foreach ($parts[$key]['values'] as $label => $value)
            <div><dt class="text-label-lg text-on-surface-variant">{{ $label }}</dt><dd>{{ filled($value) ? $value : 'Not provided' }}</dd></div>
        @endforeach
    @endforeach
</dl>
