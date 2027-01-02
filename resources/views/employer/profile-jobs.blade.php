<section class="employer-jobs" aria-labelledby="employer-jobs-heading">
    <h2 id="employer-jobs-heading"><span class="material-symbols-outlined" aria-hidden="true">work</span>Posted jobs</h2>
    <ul class="employer-job-list">
        @forelse ($jobs as $job)
            @php
                $closed = $job->status === \App\Enums\RequestStatus::Closed;
                $title = $job->title ?: implode(', ', $job->taskNames());
            @endphp
            <li @class(['employer-job', 'is-closed' => $closed])>
                <img src="{{ $job->coverImageUrl('employers.jobs.image', [$employer]) }}" alt="{{ $job->image_path ? 'Job photo' : '' }}" width="640" height="360" loading="lazy">
                <p @class(['employer-job-status', 'is-expired' => $job->isExpired()])>
                    <span class="material-symbols-outlined" aria-hidden="true">{{ $job->statusIcon() }}</span>{{ $job->statusLabel() }}
                </p>
                <h3>{{ $title }}</h3>
                <p class="employer-job-pay">{{ $job->payLabel() }}</p>
                <p>{{ $job->publicPlace() }}</p>
                <p><time datetime="{{ $job->scheduled_at->format('Y-m-d\TH:i') }}">{{ $job->scheduled_at->format('M j, Y · g:i A') }}</time></p>
                <div class="employer-job-actions">
                    <a class="employer-job-view" href="{{ route('employers.jobs.show', [$employer, $job]) }}">View<span class="sr-only"> {{ $title }}</span></a>
                    @if ($isOwner && !$closed)
                        <a class="auth-link" href="{{ route('employer.requests.edit', $job) }}{{ $job->isExpired() ? '#request-date' : '' }}">{{ $job->isExpired() ? 'Set new date' : 'Edit' }}<span class="sr-only"> {{ $title }}</span></a>
                    @endif
                </div>
            </li>
        @empty
            <li class="employer-job-empty">No posted jobs yet.</li>
        @endforelse
    </ul>
    {{ $jobs->links() }}
</section>
