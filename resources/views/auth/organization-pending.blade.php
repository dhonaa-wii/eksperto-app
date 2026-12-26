@php
    $applicant = auth()->user();
    $type = $applicant->account_type === 'personal' ? 'employer' : $applicant->account_type;
    $rejected = $applicant->{$type.'_verification_status'} === 'rejected';
    $title = $rejected ? 'Application rejected' : 'Awaiting PESO verification';
@endphp
<x-auth-card :title="$title">
    <div class="text-center">
        <span aria-hidden="true" class="material-symbols-outlined mb-5 rounded-full bg-surface-container-low p-4">{{ $rejected ? 'info' : 'hourglass_top' }}</span>
        <h1>{{ $title }}</h1>
        @if ($rejected)
            <p class="mt-4 text-label-lg">Reason for rejection</p>
            <p class="mb-4 whitespace-pre-line [overflow-wrap:anywhere]">{{ $applicant->organization_rejection_reason }}</p>
        @elseif (isset($applicant->setup_answers['name_review']))
            <p class="my-4">PESO is reviewing your requested name changes.</p>
        @else
        <p class="my-4">Your application for {{ $applicant->setup_answers[$type.'_name'] ?? $applicant->name }} has been submitted. PESO will review your {{ $type }} details and supporting documents.</p>
        @endif
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="auth-primary">Log out</button>
        </form>
    </div>
</x-auth-card>
