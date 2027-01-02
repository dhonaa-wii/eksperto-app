<x-setup-layout title="Employer setup" :sections="['Business', 'Documents', 'Review']" activeSection="Review" sectionProgress="100" questionIcon="verified" success label="Employer application approved">
    <form id="mode-switch-form" method="post" action="{{ route('employer.switch') }}">@csrf</form>
    <x-mode-switch-loading destination="Employer" />
    <x-slot:navigation>
        <a class="setup-back" href="{{ route('jobseeker.dashboard') }}">
            <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>Back to Job Seeker
        </a>
        <button class="setup-next" type="submit" form="mode-switch-form">
            Switch to employer
            <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
        </button>
    </x-slot:navigation>
</x-setup-layout>
