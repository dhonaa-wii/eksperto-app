@php
    $status = $user->employer_verification_status;
    $sections = ['Business', 'Documents', 'Review'];
    $label = match ($status) {
        'pending' => 'Employer application under review',
        'rejected' => 'Employer application declined',
        'verified' => 'Employer application approved',
    };
@endphp
<x-setup-layout title="Employer setup" :$sections activeSection="Review" sectionProgress="100" questionIcon="fact_check" :$label>
    @if ($status === 'pending')
        <p class="setup-hint">You can keep using your Job Seeker account while an administrator reviews your documents.</p>
    @elseif ($status === 'rejected')
        <p class="setup-hint whitespace-pre-line wrap-anywhere">{{ $user->organization_rejection_reason }}</p>
    @elseif ($status === 'verified')
        <form id="mode-switch-form" method="post" action="{{ route('employer.switch') }}">@csrf</form>
        <x-mode-switch-loading destination="Employer" />
    @endif
    <x-slot:navigation>
        <a class="setup-back" href="{{ route('jobseeker.dashboard') }}">
            <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>Back to Job Seeker
        </a>
        @if ($status === 'verified')
            <button class="setup-next" type="submit" form="mode-switch-form">
                Switch to employer
                <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
            </button>
        @endif
    </x-slot:navigation>
</x-setup-layout>
