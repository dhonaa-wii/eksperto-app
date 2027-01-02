@props(['title', 'sections', 'activeSection', 'sectionProgress', 'questionIcon', 'label', 'number' => null, 'success' => false])
@php
    $sectionIcons = ['Account' => 'manage_accounts', 'Contact' => 'contact_phone', 'Address' => 'location_on', 'Personal details' => 'person', 'Business' => 'storefront', 'Documents' => 'upload_file', 'Review' => 'fact_check'];
@endphp
<x-setup-shell :$title :pageTitle="$title.($number ? ' · Step '.$number : '')">
    <main class="setup-workspace">
        <ol class="setup-progress" aria-label="{{ $title }} sections" style="--section-progress: {{ $sectionProgress }}%">
            @foreach ($sections as $index => $section)
                <li @class(['is-complete' => $index < array_search($activeSection, $sections, true)])
                    @if ($section === $activeSection) aria-current="step" @endif>
                    <span class="setup-progress-icon material-symbols-outlined" aria-hidden="true">{{ $sectionIcons[$section] ?? 'check' }}</span>
                    <span class="setup-progress-copy">
                        <span class="setup-track" aria-hidden="true"></span>
                        <span class="setup-progress-label">{{ $section }}</span>
                    </span>
                    @if ($index < array_search($activeSection, $sections, true))
                        <span class="material-symbols-outlined setup-progress-check" aria-hidden="true">check_circle</span>
                    @endif
                </li>
            @endforeach
        </ol>
        <section class="setup-question-panel" aria-labelledby="setup-question">
            <div class="setup-question-topline">
                <span @class(['setup-question-icon material-symbols-outlined', 'is-success' => $success]) aria-hidden="true">{{ $questionIcon }}</span>
                <div>
                    <p class="setup-question-kicker">{{ $activeSection }} @if ($number)<span aria-hidden="true">·</span> Step {{ $number }}@endif</p>
                    @if ($number)<p class="setup-question-caption">A few quick details</p>@endif
                </div>
            </div>
            <h2 id="setup-question">{{ $label }}</h2>
            {{ $slot }}
        </section>
        <nav class="setup-navigation" aria-label="Setup navigation">
            {{ $navigation }}
        </nav>
    </main>
</x-setup-shell>
