@extends('jobseeker.layout')
@section('title', 'Find jobs')

@section('content')
@php use App\Enums\WorkSetup; @endphp
<div class="request-shell">
    <div class="request-heading"><h1 class="request-title">Find jobs</h1></div>
    <div class="job-filters">
        <nav class="job-filter-links" aria-label="Job lists">
            <a class="is-recommended" href="{{ route('jobseeker.jobs.index') }}" @if ($filter === 'recommended') aria-current="page" @endif><span class="material-symbols-outlined" aria-hidden="true">recommend</span>Recommended</a>
            <a href="{{ route('jobseeker.jobs.index', ['industry' => 'all']) }}" @if ($filter === 'all') aria-current="page" @endif>All jobs ({{ $counts->sum() }})</a>
            <a class="is-icon-only" href="{{ route('jobseeker.jobs.index', ['industry' => 'bookmarked']) }}" aria-label="Bookmarked jobs" title="Bookmarked jobs" @if ($filter === 'bookmarked') aria-current="page" @endif><span class="material-symbols-outlined" aria-hidden="true">bookmarks</span></a>
        </nav>
        <form class="job-filter-form" method="get" action="{{ route('jobseeker.jobs.index') }}">
            <label class="sr-only" for="job-industry">Industry</label>
            <div class="setup-input-wrap">
                <span class="setup-input-icon material-symbols-outlined" aria-hidden="true">domain</span>
                <select class="setup-field setup-select" id="job-industry" name="industry" required autocomplete="off">
                    <option value="">Choose an industry</option>
                    @foreach ($industries as $industry)
                        <option value="{{ $industry->code }}" @selected($filter === $industry->code)>{{ $industry->name }} ({{ $counts[$industry->id] ?? 0 }})</option>
                    @endforeach
                </select>
                <span class="setup-select-arrow material-symbols-outlined" aria-hidden="true">expand_more</span>
            </div>
            <button class="job-filter-submit" type="submit">Show jobs</button>
        </form>
    </div>
    @if ($filter === 'recommended' && $preferred)
        <p class="job-filter-note">Based on your preferred industry, {{ $preferred->name }}, and your job preferences. <a href="{{ route('jobseeker.profile.edit') }}">Change preferences</a></p>
    @endif
    <ul class="request-list job-cards">
        @forelse ($jobs as $job)
            @php($online = $job->work_setup === WorkSetup::Online)
            @php($mapArea = $job->mapArea())
            @php($bookmarked = $bookmarkedIds->contains($job->id))
            <li class="request-row job-row">
                @if ($job->user->isVerifiedEmployer())
                    @php($photoKind = $job->user->employerPhotoKind())
                    @php($organization = $job->user->employerOrganization())
                    <div class="job-poster">
                        <a href="{{ route('employers.show', $job->user) }}" title="View profile">
                            <span @class(['job-poster-photo', 'is-logo' => $photoKind === 'logo'])>
                                @if ($photoKind)
                                    <img src="{{ route('employers.photo', [$job->user, $photoKind]) }}" alt="" width="40" height="40" loading="lazy">
                                @else
                                    <span class="material-symbols-outlined" aria-hidden="true">{{ ['institution' => 'account_balance', 'company' => 'storefront', 'business' => 'storefront'][$organization] ?? 'person' }}</span>
                                @endif
                            </span>
                            <span class="job-poster-name">{{ $job->user->employerDisplayName() }}</span>
                        </a>
                        <span class="material-symbols-outlined job-verified" title="Verified employer" aria-hidden="true">verified</span><span class="sr-only">Verified employer</span>
                    </div>
                @endif
                <img class="request-row-image" src="{{ $job->coverImageUrl('jobseeker.jobs.image') }}" alt="{{ $job->image_path ? 'Job photo' : '' }}" width="640" height="360" loading="lazy">
                <form class="job-bookmark" method="post" action="{{ route('jobseeker.jobs.bookmark', $job) }}" data-bookmark>
                    @csrf
                    <input type="hidden" name="_method" value="{{ $bookmarked ? 'DELETE' : 'PUT' }}">
                    <button type="submit" aria-label="Bookmark {{ $job->title }}" title="{{ $bookmarked ? 'Remove bookmark' : 'Bookmark' }}" aria-pressed="{{ $bookmarked ? 'true' : 'false' }}"><span class="material-symbols-outlined" aria-hidden="true">{{ $bookmarked ? 'bookmark_added' : 'bookmark' }}</span></button>
                </form>
                <div class="request-row-main">
                    <p class="request-category">
                        <x-industry-icon :industry="$job->industryRecord?->code" />
                        <span>{{ $job->industryRecord?->name }}</span>
                        @if ($job->matched_tasks)
                            <span class="job-match"><span class="material-symbols-outlined" aria-hidden="true">check</span>Matches your preferred tasks</span>
                        @endif
                    </p>
                    <h2>{{ $job->title }}</h2>
                    <p class="request-row-tasks">{{ implode(' · ', $job->taskNames()) }}</p>
                    <p class="job-row-price"><span class="material-symbols-outlined" aria-hidden="true">payments</span><strong>{{ $job->payLabel() }}</strong></p>
                </div>
                <div class="job-row-facts">
                    <ul class="request-meta">
                        <li><span class="material-symbols-outlined" aria-hidden="true">{{ $online ? 'language' : 'location_on' }}</span>@if ($mapArea)<a class="job-map-link" href="#job-map-{{ $job->id }}" data-open-map>{{ $job->publicPlace() }}<span class="sr-only"> (show map)</span></a>@else{{ $job->publicPlace() }}@endif</li>
                        <li><span class="material-symbols-outlined" aria-hidden="true">event</span><time datetime="{{ $job->scheduled_at->format('Y-m-d\TH:i') }}">{{ $job->scheduled_at->format('M j, Y · g:i A') }} (PHT)</time></li>
                        @if ($job->durationLabel())<li><span class="material-symbols-outlined" aria-hidden="true">timelapse</span>{{ $job->durationLabel() }}</li>@endif
                        <li><span class="material-symbols-outlined" aria-hidden="true">group</span>{{ $job->workers_needed }} {{ $job->workers_needed === 1 ? 'worker' : 'workers' }}</li>
                    </ul>
                    @if (filled($job->description))
                        <p class="job-row-description">{{ $job->description }}</p>
                    @endif
                    @if ($job->postedLabel())
                        <time class="job-row-posted" datetime="{{ $job->published_at->toIso8601String() }}" title="{{ $job->published_at->timezone('Asia/Manila')->format('M j, Y · g:i A') }} (PHT)">{{ $job->postedLabel() }}</time>
                    @endif
                    @php($details = Illuminate\Support\Arr::except($job->details(), 'Description'))
                    @if ($details || $mapArea)
                        <details class="job-details">
                            <summary class="request-link">Job details<span class="sr-only"> for {{ $job->title }}</span><span class="material-symbols-outlined" aria-hidden="true">expand_more</span></summary>
                            <dl>
                                @foreach ($details as $label => $value)
                                    <dt>{{ $label }}</dt>
                                    <dd>{{ $value }}</dd>
                                @endforeach
                            </dl>
                            @if ($mapArea)
                                <x-job-map :area="$mapArea" :id="'job-map-'.$job->id" />
                            @endif
                        </details>
                    @endif
                </div>
            </li>
        @empty
            <li class="request-empty-row">
                <span class="material-symbols-outlined" aria-hidden="true">work_off</span>
                @if ($filter === 'recommended' && !$preferred)
                    <span>Choose a preferred industry to get recommended jobs. <a class="job-inline-link" href="{{ route('jobseeker.profile.edit') }}">Set preferences</a></span>
                @elseif ($filter === 'recommended')
                    <span>No open jobs in your preferred industry right now. <a class="job-inline-link" href="{{ route('jobseeker.jobs.index', ['industry' => 'all']) }}">See all jobs</a></span>
                @elseif ($filter === 'bookmarked')
                    <span>No bookmarked jobs that are still open. <a class="job-inline-link" href="{{ route('jobseeker.jobs.index', ['industry' => 'all']) }}">See all jobs</a></span>
                @else
                    <span>No open jobs {{ $filter === 'all' ? '' : 'in this industry ' }}right now.</span>
                @endif
            </li>
        @endforelse
    </ul>
    {{ $jobs->links() }}
</div>
<script>
    const jobIndustry = document.querySelector('#job-industry');
    jobIndustry.form.classList.add('is-enhanced');
    jobIndustry.addEventListener('change', () => { if (jobIndustry.value) jobIndustry.form.requestSubmit(); });
    document.querySelectorAll('[data-bookmark]').forEach(form => form.addEventListener('submit', async event => {
        event.preventDefault();
        if (form.dataset.busy) return;
        form.dataset.busy = 'true';
        const button = form.querySelector('button');
        const adding = button.getAttribute('aria-pressed') === 'false';
        try {
            const response = await fetch(form.action, {method: 'POST', body: new FormData(form), headers: {Accept: 'application/json'}});
            if (!response.ok) throw new Error();
            button.setAttribute('aria-pressed', adding);
            button.firstElementChild.textContent = adding ? 'bookmark_added' : 'bookmark';
            button.title = adding ? 'Remove bookmark' : 'Bookmark';
            form.elements._method.value = adding ? 'DELETE' : 'PUT';
        } catch {
            // A normal submit shows the server's response, such as the sign-in page.
            form.submit();
        } finally {
            delete form.dataset.busy;
        }
    }));
</script>
@if ($jobs->contains(fn ($job) => $job->mapArea())) @vite('resources/js/job-map.js') @endif
@endsection
