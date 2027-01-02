@extends(auth()->user()->is_admin ? 'admin.dashboard' : 'jobseeker.layout', ['user' => auth()->user()])

@php
    $closed = $job->status === \App\Enums\RequestStatus::Closed;
    $title = $job->title ?: implode(', ', $job->taskNames());
    $place = $job->publicPlace();
    $mapArea = $job->mapArea();
@endphp
@section('title', $title)

@section('content')
<div class="request-shell">
    <a class="request-link" href="{{ route('employers.show', $employer) }}">
        <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>{{ $employer->employerDisplayName() }}
    </a>
    <article class="request-card job-page">
        <img class="request-row-image" src="{{ $job->coverImageUrl('employers.jobs.image', [$employer]) }}" alt="{{ $job->image_path ? 'Job photo' : '' }}" width="640" height="360">
        <div class="request-row-main">
            <p class="request-category">
                <x-industry-icon :industry="$job->industryRecord?->code ?? $job->industry" />
                <span>{{ $job->industryRecord?->name ?? \App\Support\Industries::label($job->industry) }}</span>
                <span @class(['request-status', 'is-closed' => $closed, 'is-expired' => $job->isExpired()])>
                    <span class="material-symbols-outlined" aria-hidden="true">{{ $job->statusIcon() }}</span>{{ $job->statusLabel() }}
                </span>
            </p>
            <h1 class="request-title">{{ $title }}</h1>
            <p class="request-row-tasks">{{ implode(' · ', $job->taskNames()) }}</p>
            <ul class="request-meta">
                <li><span class="material-symbols-outlined" aria-hidden="true">{{ $place === 'Online' ? 'language' : 'location_on' }}</span>@if ($mapArea)<a class="job-map-link" href="#job-map" data-open-map>{{ $place }}<span class="sr-only"> (show map)</span></a>@else{{ $place }}@endif</li>
                <li><span class="material-symbols-outlined" aria-hidden="true">event</span><time datetime="{{ $job->scheduled_at->format('Y-m-d\TH:i') }}">{{ $job->scheduled_at->format('M j, Y · g:i A') }} (PHT)</time></li>
                @if ($job->durationLabel())<li><span class="material-symbols-outlined" aria-hidden="true">timelapse</span>{{ $job->durationLabel() }}</li>@endif
                <li><span class="material-symbols-outlined" aria-hidden="true">group</span>{{ $job->workers_needed }} {{ $job->workers_needed === 1 ? 'worker' : 'workers' }}</li>
                <li><span class="material-symbols-outlined" aria-hidden="true">payments</span><strong>{{ $job->payLabel() }}</strong></li>
            </ul>
            @if ($job->isExpired() && auth()->id() === $job->user_id)
                <x-expired-job-note :job="$job" />
            @endif
            @if ($details = $job->details())
                <div class="job-details">
                    <dl>
                        @foreach ($details as $label => $value)
                            <dt>{{ $label }}</dt>
                            <dd>{{ $value }}</dd>
                        @endforeach
                    </dl>
                </div>
            @endif
            @if ($mapArea)
                <x-job-map :area="$mapArea" id="job-map" />
            @endif
        </div>
    </article>
</div>
@if ($mapArea) @vite('resources/js/job-map.js') @endif
@endsection
