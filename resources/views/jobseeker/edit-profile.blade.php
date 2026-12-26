@extends('jobseeker.layout')

@section('title', 'Edit profile')

@section('content')
    @php
        $profileRoute ??= 'jobseeker.profile';
    @endphp
    <div class="seeker-profile">
        <aside>
            <h1 class="font-headline-lg text-headline-md text-primary">Edit profile</h1>
            <x-profile-sections>
                @foreach ($sections as $heading => $fields)
                    <a href="#{{ Str::slug($heading) }}">{{ $heading }}</a>
                @endforeach
            </x-profile-sections>
        </aside>
        <form method="post" data-update-message="Saving profile…" action="{{ route($profileRoute.'.update') }}" class="profile-content profile-form"
              data-address-url="{{ route($profileRoute.'.address') }}">
            @csrf
            @method('PATCH')
            @if ($errors->any())
                <ul class="text-error" role="alert">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            @endif
            @if ($profileRoute === 'jobseeker.profile')
            <div class="profile-field">
                <label for="edit-bio">Bio</label>
                <textarea class="auth-input" id="edit-bio" name="bio" rows="4" maxlength="1000">{{ $answers['bio'] ?? '' }}</textarea>
            </div>
            @endif
            @foreach ($sections as $heading => $fields)
                <section id="{{ Str::slug($heading) }}">
                    <h2 class="font-headline-sm text-headline-sm text-primary">{{ $heading }}</h2>
                    @if ($heading === 'Profile names')
                        <p class="text-on-surface-variant">Changing a name sends it to PESO for review. You can access your employer profile again after the review.</p>
                    @endif
                    @foreach ($fields as $field)
                        @php
                            $value = $answers[$field] ?? null;
                            $label = \App\Support\AccountSetup::label($field, $organization ?? null);
                            $dependent = in_array($field, ['categories', 'cause'], true);
                            $hidden = ($dependent && ($answers['disability'] ?? null) !== 'yes')
                                || ($field === 'city' && !$options['city']);
                        @endphp
                        <div class="profile-field" @if($dependent) data-disability-detail @endif @if($hidden) hidden @endif>
                            @if ($field === 'job_preference')
                                <x-job-preference :value="$user->setup_answers['job_preference'] ?? []" />
                            @elseif ($field === 'experience')
                                <fieldset class="min-w-0">
                                    <legend>{{ $label }}</legend>
                                    <x-work-experience :value="$value" />
                                </fieldset>
                            @elseif (in_array($field, ['categories', 'work_schedule'], true))
                                <fieldset id="edit-{{ $field }}">
                                    <legend>{{ $label }}</legend>
                                    @foreach ($options[$field] as $key => $text)
                                        <label class="flex min-h-11 items-center gap-2">
                                            <input type="checkbox" name="{{ $field }}[]" value="{{ $key }}" @checked(in_array($key, (array) $value, true))>
                                            {{ $text }}
                                        </label>
                                    @endforeach
                                </fieldset>
                            @else
                                <label for="edit-{{ $field }}">{{ $label }}{{ $field === 'industry' && !$organization ? ' (optional)' : '' }}</label>
                                @if ($field === 'skills')
                                    <textarea class="auth-input" id="edit-{{ $field }}" name="{{ $field }}" rows="4" maxlength="2000">{{ is_string($value) ? $value : '' }}</textarea>
                                @elseif (in_array($field, ['name', 'nationality', 'business_name', 'company_name', 'institution_name', 'representative_name', 'dob', 'mobile', 'street', 'organization_link'], true))
                                    <input class="auth-input" id="edit-{{ $field }}" name="{{ $field }}"
                                           type="{{ match($field) { 'dob' => 'date', 'mobile' => 'tel', 'organization_link' => 'url', default => 'text' } }}"
                                           value="{{ is_string($value) ? $value : '' }}" @required(!in_array($field, ['street', 'organization_link'], true))>
                                @else
                                    <select class="auth-input" id="edit-{{ $field }}" name="{{ $field }}"
                                            @required($field !== 'industry' || $organization) @disabled($hidden)>
                                        <option value="">Choose from the list</option>
                                        @foreach ($options[$field] as $key => $text)
                                            <option value="{{ $key }}" @selected(is_scalar($value) && (string) $value === (string) $key)>{{ $text }}</option>
                                        @endforeach
                                    </select>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </section>
            @endforeach
            @if ($profileRoute === 'jobseeker.profile')
                <div class="flex flex-wrap gap-x-4">
                    <a class="auth-link inline-flex min-h-11 items-center" href="{{ route('jobseeker.profile') }}#overview">Manage profile photo</a>
                    <a class="auth-link inline-flex min-h-11 items-center" href="{{ route('jobseeker.profile') }}#certificates">Manage certificates</a>
                </div>
            @endif
            <p id="address-feedback" role="status" hidden></p>
            <div class="flex flex-wrap items-center gap-4">
                <button class="setup-next" type="submit">Save changes</button>
                <a href="{{ route($profileRoute) }}" class="auth-link inline-flex min-h-11 items-center">Cancel</a>
            </div>
        </form>
    </div>
    <script>
        const form = document.querySelector('.profile-form');
        const availability = form.elements.availability;
        if (availability) {
            const schedule = document.getElementById('edit-work_schedule');
            function updateSchedule() {
                const scheduled = availability.value === 'work_schedule';
                schedule.closest('.profile-field').hidden = !scheduled;
                schedule.disabled = !scheduled;
            }
            availability.addEventListener('change', updateSchedule);
            window.addEventListener('pageshow', updateSchedule);
            updateSchedule();
        }
        const levels = ['region', 'area', 'city', 'barangay'];
        const feedback = document.getElementById('address-feedback');
        let activeRequest;

        async function refreshAddress(changed) {
            activeRequest?.abort();
            const request = new AbortController();
            activeRequest = request;
            const url = new URL(form.dataset.addressUrl);
            for (const level of levels) {
                const select = form.elements[level];
                if (levels.indexOf(level) <= levels.indexOf(changed)) {
                    if (select.value) url.searchParams.set(level, select.value);
                } else {
                    select.length = 1;
                    select.disabled = true;
                }
            }
            feedback.hidden = true;
            const save = form.querySelector('[type=submit]');
            save.disabled = true;
            try {
                const response = await fetch(url, { signal: request.signal, headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error();
                const choices = await response.json();
                if (request.signal.aborted) return;
                for (const level of levels.slice(levels.indexOf(changed) + 1)) {
                    const select = form.elements[level];
                    const entries = Object.entries(choices[level]);
                    for (const [code, name] of entries) select.add(new Option(name, code));
                    select.disabled = entries.length === 0;
                    if (level === 'city') select.parentElement.hidden = select.disabled;
                }
                save.disabled = false;
            } catch (error) {
                if (request.signal.aborted) return;
                feedback.textContent = 'Address choices could not load. Select the address again to retry.';
                feedback.hidden = false;
            }
        }

        for (const level of levels.slice(0, -1)) {
            form.elements[level].addEventListener('change', () => refreshAddress(level));
        }
        form.elements.disability?.addEventListener('change', () => {
            const hidden = form.elements.disability.value !== 'yes';
            for (const group of form.querySelectorAll('[data-disability-detail]')) {
                group.hidden = hidden;
                for (const input of group.querySelectorAll('input, select')) input.disabled = hidden;
            }
        });
    </script>
@endsection
