@props(['value' => [], 'inputClass' => 'auth-input'])
@php
    $preference = old('job_preference', $value);
    $industry = data_get($preference, 'industry');
    $tasks = (array) data_get($preference, 'tasks', []);
@endphp
<div class="grid min-w-0 gap-3" data-job-preference>
    <label for="preferred-industry">Preferred industry</label>
    <select id="preferred-industry" name="job_preference[industry]" class="{{ $inputClass }} w-full min-w-0" required>
        <option value="">Choose an industry</option>
        @foreach (\App\Support\Industries::NAMES as $key => $name)
            <option value="{{ $key }}" @selected($industry === $key)>{{ $name }}</option>
        @endforeach
    </select>
    @foreach (\App\Support\Industries::NAMES as $key => $name)
        <fieldset class="min-w-0" data-industry="{{ $key }}" @if ($key !== $industry) hidden disabled @endif>
            <legend>Select the tasks you want to do</legend>
            @foreach (\App\Support\Industries::taskOptions($key, $value ?? []) as $task)
                <label class="flex min-h-11 items-center gap-2">
                    <input type="checkbox" name="job_preference[tasks][]" value="{{ $task }}"
                           @checked($key === $industry && in_array($task, $tasks, true))>
                    {{ $task }}
                </label>
            @endforeach
        </fieldset>
    @endforeach
</div>
<script>
    document.getElementById('preferred-industry').addEventListener('change', function () {
        for (const group of this.closest('[data-job-preference]').querySelectorAll('fieldset')) {
            group.hidden = group.disabled = group.dataset.industry !== this.value;
            if (group.disabled) {
                for (const input of group.elements) input.checked = false;
            }
        }
    });
</script>
