@extends('jobseeker.layout', ['user' => auth()->user()])
@section('title', $post->exists ? 'Edit request' : 'New request')

@section('content')
@php
    use App\Support\Industries;
    $steps = [
        ['Industry', 'domain', 'Which industry is this for?', 'job_preference.industry'],
        ['Tasks', 'checklist', 'What work do you need?', 'job_preference.tasks'],
        ['Location', 'location_on', 'Where will the work take place?', 'location'],
        ['Schedule', 'event', 'When should the work start?', 'scheduled_at'],
        ['Price', 'payments', 'What is your total budget?', 'price'],
        ['Description', 'notes', 'What else should the worker know?', 'description'],
        ['Photo', 'add_photo_alternate', 'Add a photo of the job', 'image'],
        ['Review', 'fact_check', 'Review your request', ''],
    ];
    $industry = old('job_preference.industry', $post->industry);
    $selectedTasks = (array) old('job_preference.tasks', $post->tasks ?? []);
@endphp
<div class="request-shell request-wizard">
    <a class="request-back" href="{{ route('employer.requests.index') }}"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>Posted requests</a>
    <div class="request-heading"><h1>{{ $post->exists ? 'Edit request' : 'New request' }}</h1></div>
    <form class="request-card" id="request-form" method="post" enctype="multipart/form-data"
          action="{{ $post->exists ? route('employer.requests.update', $post) : route('employer.requests.store') }}">
        @csrf
        @if ($post->exists) @method('PATCH') @endif
        <div class="request-progress" hidden><span aria-live="polite"></span><progress max="8" value="1" aria-label="Request progress"></progress></div>
        @if ($errors->any())
            <ul class="setup-errors" role="alert">@foreach ($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul>
        @endif
        @foreach ($steps as $index => [$label, $icon, $question, $field])
            <section class="request-step" data-label="{{ $label }}" @if ($field && ($errors->has($field) || $errors->has($field.'.*'))) data-invalid @endif aria-labelledby="step-{{ $index }}">
                <span class="request-icon material-symbols-outlined" aria-hidden="true">{{ $icon }}</span>
                <h2 id="step-{{ $index }}" tabindex="-1">{{ $question }}</h2>
                @switch($label)
                    @case('Industry')
                        <label for="request-industry">Industry</label>
                        <select id="request-industry" name="job_preference[industry]" required>
                            <option value="">Select an industry</option>
                            @foreach (Industries::NAMES as $key => $name)<option value="{{ $key }}" @selected($industry === $key)>{{ $name }}</option>@endforeach
                        </select>
                        @break
                    @case('Tasks')
                        <p>Select one or more tasks.</p>
                        @foreach (Industries::NAMES as $key => $name)
                            <details data-task-group="{{ $key }}" @if ($industry !== $key) hidden @endif>
                                <summary><span data-task-label>Select tasks</span><span class="material-symbols-outlined" aria-hidden="true">expand_more</span></summary>
                                <fieldset><legend class="sr-only">{{ $name }} tasks</legend>
                                    @foreach (Industries::taskOptions($key) as $task)
                                        <label><input type="checkbox" name="job_preference[tasks][]" value="{{ $task }}" @disabled($industry !== $key) @checked($industry === $key && in_array($task, $selectedTasks, true))>{{ $task }}</label>
                                    @endforeach
                                </fieldset>
                            </details>
                        @endforeach
                        <p data-task-error class="setup-errors" role="alert" hidden>Choose at least one task.</p>
                        @break
                    @case('Location')
                        <label for="request-location">Job address</label>
                        <input id="request-location" name="location" maxlength="500" required value="{{ old('location', $post->location) }}">
                        <p>Changes apply only to this request.</p>
                        @break
                    @case('Schedule')
                        <label for="request-schedule">Service date and start time (Philippine time)</label>
                        <input id="request-schedule" type="datetime-local" name="scheduled_at" required value="{{ old('scheduled_at', $post->scheduled_at?->format('Y-m-d\TH:i')) }}">
                        @break
                    @case('Price')
                        <label for="request-price">Total price (₱)</label>
                        <input id="request-price" name="price" type="number" min="0.01" max="9999999999.99" step="0.01" required placeholder="0.00" value="{{ old('price', $post->price) }}">
                        <p class="request-price-note"><span class="material-symbols-outlined" aria-hidden="true">lightbulb</span>EKSPERTO recommended price: not yet available</p>
                        @break
                    @case('Description')
                        <label for="request-description">Description (optional)</label>
                        <textarea id="request-description" name="description" maxlength="1000" rows="4" placeholder="Add details about the work, materials, or access.">{{ old('description', $post->description) }}</textarea>
                        <p><span data-description-count>0</span> / 1,000 characters</p>
                        @break
                    @case('Photo')
                        <label for="request-image">Job photo (optional)</label>
                        @if ($post->image_path)
                            <img class="request-preview" src="{{ route('employer.requests.image', $post) }}" alt="Current job photo">
                            <label><input name="remove_image" type="checkbox" value="1" @checked(old('remove_image'))> Remove current photo</label>
                        @endif
                        <input type="file" id="request-image" name="image" accept="image/jpeg,image/png,image/webp">
                        <p>One JPG, PNG, or WebP image, up to 5 MB.</p>
                        @break
                    @case('Review')
                        <dl class="request-review" data-review></dl>
                        @break
                @endswitch
            </section>
        @endforeach
        <div class="request-actions">
            <button class="request-secondary" type="button" data-back hidden>Back</button>
            <button class="request-primary" type="button" data-next hidden>Next <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></button>
            <button class="request-primary" type="submit">{{ $post->exists ? 'Save changes' : 'Publish request' }}</button>
        </div>
    </form>
</div>
@include('employer.request-wizard-script')
@endsection
