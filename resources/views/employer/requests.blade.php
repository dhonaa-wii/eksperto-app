@extends('jobseeker.layout', ['user' => auth()->user()])
@section('title', 'Posted jobs')

@section('content')
@php use App\Enums\RequestStatus; @endphp
<div class="request-shell">
    <div class="request-heading">
        <h1 class="request-title">Posted jobs</h1>
        <a class="setup-next request-cta" href="{{ route('employer.requests.create') }}">Post a job <span class="material-symbols-outlined" aria-hidden="true">add</span></a>
    </div>
    @if ($published)
        <p class="request-published" role="status">
            <span class="material-symbols-outlined" aria-hidden="true">check_circle</span>
            <span>“{{ $published->title }}” is published.</span>
            <a class="request-link" href="{{ route('employer.requests.copy', $published) }}"><span class="material-symbols-outlined" aria-hidden="true">content_copy</span>Post another job</a>
        </p>
    @endif
    <ul class="request-list job-cards">
        @forelse ($posts as $post)
            @php
                $closed = $post->status === RequestStatus::Closed;
                $expired = $post->isExpired();
                $title = $post->title ?: implode(', ', $post->taskNames());
                $mapArea = $post->mapArea();
                $details = Illuminate\Support\Arr::except($post->details(), 'Description');
            @endphp
            <li @class(['request-row job-row posted-job', 'is-closed' => $closed])>
                <img class="request-row-image" src="{{ $post->coverImageUrl() }}" alt="{{ $post->image_path ? 'Job photo' : '' }}" width="640" height="360" loading="lazy">
                <details class="job-menu">
                    <summary aria-label="Actions for {{ $title }}" title="Actions"><span class="material-symbols-outlined" aria-hidden="true">more_vert</span></summary>
                    <div class="jobseeker-profile-options">
                        @unless ($closed)
                            <a href="{{ route('employer.requests.edit', $post) }}{{ $expired ? '#request-date' : '' }}"><span class="material-symbols-outlined" aria-hidden="true">{{ $expired ? 'edit_calendar' : 'edit' }}</span>{{ $expired ? 'Set new date' : 'Edit' }}</a>
                        @endunless
                        <a href="{{ route('employer.requests.copy', $post) }}"><span class="material-symbols-outlined" aria-hidden="true">content_copy</span>Post another job</a>
                        @unless ($closed)
                            <form method="post" action="{{ route('employer.requests.close', $post) }}" data-confirm data-message="“{{ $title }}” will be closed. You can’t edit or reopen it after closing.">
                                @csrf
                                @method('PATCH')
                                <button class="is-danger" type="submit"><span class="material-symbols-outlined" aria-hidden="true">block</span>Close</button>
                            </form>
                        @endunless
                    </div>
                </details>
                <div class="request-row-main">
                    <p class="request-category">
                        <x-industry-icon :industry="$post->industryRecord?->code ?? $post->industry" />
                        <span>{{ $post->industryRecord?->name ?? \App\Support\Industries::label($post->industry) }}</span>
                        <span @class(['request-status', 'is-closed' => $closed, 'is-expired' => $expired])>
                            <span class="material-symbols-outlined" aria-hidden="true">{{ $post->statusIcon() }}</span>{{ $post->statusLabel() }}
                        </span>
                    </p>
                    <h2>{{ $title }}</h2>
                    <p class="request-row-tasks">{{ implode(' · ', $post->taskNames()) }}</p>
                    <p class="job-row-price"><span class="material-symbols-outlined" aria-hidden="true">payments</span><strong>{{ $post->payLabel() }}</strong></p>
                </div>
                <div class="job-row-facts">
                    <ul class="request-meta">
                        <li><span class="material-symbols-outlined" aria-hidden="true">{{ $post->place() === 'Online' ? 'language' : 'location_on' }}</span>@if ($mapArea)<a class="job-map-link" href="#job-map-{{ $post->id }}" data-open-map>{{ $post->place() }}<span class="sr-only"> (show map)</span></a>@else{{ $post->place() ?: '—' }}@endif</li>
                        <li><span class="material-symbols-outlined" aria-hidden="true">event</span><time datetime="{{ $post->scheduled_at->format('Y-m-d\TH:i') }}">{{ $post->scheduled_at->format('M j, Y · g:i A') }} (PHT)</time></li>
                        @if ($post->durationLabel())<li><span class="material-symbols-outlined" aria-hidden="true">timelapse</span>{{ $post->durationLabel() }}</li>@endif
                        <li><span class="material-symbols-outlined" aria-hidden="true">group</span>{{ $post->workers_needed }} {{ $post->workers_needed === 1 ? 'worker' : 'workers' }}</li>
                        @if ($post->postedLabel())<li><span class="material-symbols-outlined" aria-hidden="true">schedule</span><time datetime="{{ $post->published_at->toIso8601String() }}" title="{{ $post->published_at->timezone('Asia/Manila')->format('M j, Y · g:i A') }} (PHT)">{{ $post->postedLabel() }}</time></li>@endif
                    </ul>
                    @if ($expired || filled($post->description))
                        <div class="posted-job-copy">
                            @if ($expired)<x-expired-job-note :job="$post" />@endif
                            @if (filled($post->description))<p class="job-row-description">{{ $post->description }}</p>@endif
                        </div>
                    @endif
                    @if ($details || $mapArea)
                        <details class="job-details">
                            <summary class="request-link">Job details<span class="sr-only"> for {{ $title }}</span><span class="material-symbols-outlined" aria-hidden="true">expand_more</span></summary>
                            <dl>
                                @foreach ($details as $label => $value)
                                    <dt>{{ $label }}</dt>
                                    <dd>{{ $value }}</dd>
                                @endforeach
                            </dl>
                            @if ($mapArea)
                                <x-job-map :area="$mapArea" :id="'job-map-'.$post->id" />
                            @endif
                        </details>
                    @endif
                    <a class="setup-next request-cta posted-job-applicants" href="{{ route('employer.requests.applicants', $post) }}">View applicants<span class="sr-only"> for {{ $title }}</span> <span class="material-symbols-outlined" aria-hidden="true">group</span></a>
                </div>
            </li>
        @empty
            <li class="request-empty-row">
                <span class="material-symbols-outlined" aria-hidden="true">work_off</span>
                You haven’t posted any jobs yet.
            </li>
        @endforelse
    </ul>
    {{ $posts->links() }}
</div>
@include('employer.confirm-dialog', ['icon' => 'block', 'heading' => 'Close this job?', 'confirm' => 'Close job'])
<script>
(() => {
    const menus = [...document.querySelectorAll('.job-menu')];
    document.addEventListener('pointerdown', event => {
        menus.forEach(menu => { if (!menu.contains(event.target)) menu.open = false; });
    });
    menus.forEach(menu => {
        menu.addEventListener('focusout', event => {
            if (event.relatedTarget && !menu.contains(event.relatedTarget)) menu.open = false;
        });
        menu.addEventListener('keydown', event => {
            if (event.key !== 'Escape' || !menu.open) return;
            menu.open = false;
            menu.querySelector('summary').focus();
        });
    });
})();
</script>
@if ($posts->contains(fn ($post) => $post->mapArea())) @vite('resources/js/job-map.js') @endif
@endsection
