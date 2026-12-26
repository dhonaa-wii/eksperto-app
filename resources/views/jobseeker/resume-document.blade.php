@php($editing = $editing ?? false)
<article class="resume-sheet" aria-label="Resume for {{ $resume['name'] }}">
    <header>
        @if ($resume['photo'])
            <img class="resume-photo" src="{{ $resume['photo'] }}" alt="Profile photo">
        @endif
        <div class="resume-heading-copy">
        <div class="resume-name">@include('jobseeker.resume-field', ['key' => 'name'])</div>
        @include('jobseeker.resume-field', ['key' => 'address'])
        @include('jobseeker.resume-field', ['key' => 'postal_code'])
        </div>
    </header>
    @if ($editing || filled($resume['fields']['objective'] ?? null))
        <section><h3>Objectives</h3>
            @include('jobseeker.resume-field', ['key' => 'objective', 'hint' => 'Describe the role you are seeking and what you can contribute.'])
        </section>
    @endif
    @if ($editing || $resume['personal'] || filled($resume['fields']['religion'] ?? null) || filled($resume['fields']['civil_status'] ?? null))
        <section><h3>Personal information</h3>
            <div class="resume-personal">
                @foreach ($resume['personal'] as $label => $value)
                    <p><strong>{{ $label }}</strong> &middot; {{ $value }}</p>
                @endforeach
                @include('jobseeker.resume-field', ['key' => 'religion', 'showLabel' => true, 'hint' => 'Optional'])
                @include('jobseeker.resume-field', ['key' => 'civil_status', 'showLabel' => true, 'hint' => 'Optional'])
            </div>
        </section>
    @endif
    @if ($editing || filled($resume['fields']['attainment'] ?? null) || filled($resume['fields']['education_history'] ?? null))
        <section><h3>Education</h3>
            @include('jobseeker.resume-field', ['key' => 'attainment'])
            @include('jobseeker.resume-field', ['key' => 'education_history', 'hint' => 'Enter school name, location, program and years attended. Separate schools with a blank line.'])
        </section>
    @endif
    @if ($editing || filled($resume['fields']['technical'] ?? null) || filled($resume['fields']['soft'] ?? null))
        <section><h3>Skills</h3>
            @foreach (['technical', 'soft'] as $skill)
                @include('jobseeker.resume-field', ['key' => $skill, 'showLabel' => true, 'hint' => 'Enter one skill per line'])
            @endforeach
        </section>
    @endif
    @if ($editing || filled($resume['fields']['experience'] ?? null))
        <section><h3>Work experience</h3>
            @include('jobseeker.resume-field', ['key' => 'experience'])
        </section>
    @endif
    @foreach ($resume['sections'] as $heading => $details)
        <section><h3>{{ $heading }}</h3>
            @if (is_array($details))
                @foreach ($details as $label => $detail)
                    <p><strong>{{ $label }}</strong> &middot; {{ $detail }}</p>
                @endforeach
            @else
                <p>{{ $details }}</p>
            @endif
        </section>
    @endforeach
    <section><h3>Contact</h3>
        @include('jobseeker.resume-field', ['key' => 'phone'])
        @include('jobseeker.resume-field', ['key' => 'email'])
    </section>
    <div class="resume-signature"><strong data-applicant>{{ $resume['name'] }}</strong><br>Applicant</div>
</article>
