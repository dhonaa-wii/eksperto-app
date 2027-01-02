@props(['job'])
<p class="request-expired-note">The start date has passed. Are you still looking for {{ $job->workers_needed === 1 ? 'a worker' : 'workers' }}? <a href="{{ route('employer.requests.edit', $job) }}#request-date">Set new date</a></p>
