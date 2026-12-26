@extends('jobseeker.layout')

@section('title', isset($resume) ? 'My resume' : 'My profile')

@section('content')
    @php($sectionIcons = ['Personal details' => 'badge', 'Address' => 'location_on', 'Contact' => 'contact_phone', 'Job preferences' => 'tune', 'Skills' => 'construction', 'Work experience' => 'work'])
    <div @class(['seeker-profile', 'profile-view' => !isset($resume)])>
        <aside>
            <h1 class="font-headline-lg text-headline-md text-primary">
                @unless(isset($resume))<span class="material-symbols-outlined" aria-hidden="true">account_circle</span>@endunless
                My profile
            </h1>
            <x-profile-sections>
                @php($profileUrl = isset($resume) ? route('jobseeker.profile') : '')
                <a href="{{ $profileUrl }}#overview">Overview</a>
                @foreach ($sections as $heading => $fields)
                    <a href="{{ $profileUrl }}#{{ Str::slug($heading) }}">{{ $heading }}</a>
                @endforeach
                @isset($work)
                    <a href="{{ $profileUrl }}#certificates">Certificates</a>
                    <a href="{{ route('jobseeker.resume') }}" @isset($resume) aria-current="page" class="bg-surface-container font-bold" @endisset>Resume</a>
                @endisset
            </x-profile-sections>
        </aside>
        @isset($resume)
            <div class="resume-preview">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-headline-sm text-headline-sm text-primary">My resume</h2>
                    <button type="submit" form="resume-editor" id="resume-save" hidden class="min-h-11 rounded-md bg-primary px-4 text-sm font-bold text-white">Save changes</button>
                    <a class="inline-flex min-h-11 items-center gap-2 rounded-md bg-primary px-3 text-sm font-bold text-white sm:px-5" href="{{ route('jobseeker.resume.download', $resume['includePersonal'] ? ['personal' => 1] : []) }}">
                        <span class="material-symbols-outlined" aria-hidden="true">download</span>Download PDF
                    </a>
                </div>
                @if ($resume['hasPersonal'])
                    <a class="auth-link inline-flex min-h-11 items-center text-sm" href="{{ route('jobseeker.resume', $resume['includePersonal'] ? [] : ['personal' => 1]) }}">
                        {{ $resume['includePersonal'] ? 'Hide' : 'Include' }} age, birth date, sex, working age and disability details
                    </a>
                @endif
                <form id="resume-editor" method="post" data-update-message="Saving resume…" action="{{ route('jobseeker.resume.update', $resume['includePersonal'] ? ['personal' => 1] : []) }}">
                    @csrf
                    @method('PATCH')
                    @include('jobseeker.resume-document', ['editing' => true])
                    <noscript><button type="submit">Save changes</button></noscript>
                </form>
                <script>
                    const editor = document.getElementById('resume-editor');
                    const inputs = Array.from(editor.querySelectorAll('textarea'));
                    const save = document.getElementById('resume-save');
                    const download = save.nextElementSibling;
                    let submitting = false;
                    const changed = input => input.value !== input.dataset.saved.replace(/\r\n?/g, '\n');
                    function refreshEditor() {
                        save.hidden = !inputs.some(changed);
                        download.hidden = !save.hidden;
                        editor.querySelector('[data-applicant]').textContent = editor.elements['fields[name]'].value;
                        for (const input of inputs) {
                            input.style.height = 'auto';
                            input.style.height = input.scrollHeight + 2 + 'px';
                        }
                    }
                    editor.addEventListener('input', refreshEditor);
                    window.addEventListener('resize', refreshEditor);
                    window.addEventListener('pageshow', () => {
                        submitting = false;
                        inputs.forEach(input => input.disabled = false);
                        refreshEditor();
                    });
                    editor.addEventListener('submit', () => {
                        submitting = true;
                        inputs.forEach(input => input.disabled = !changed(input));
                    });
                    window.addEventListener('beforeunload', event => {
                        if (!submitting && inputs.some(changed)) event.preventDefault();
                    });
                    refreshEditor();
                </script>
            </div>
        @else
        <div class="profile-content">
            <section id="overview" aria-label="Profile overview" @class(['profile-summary', 'profile-summary-rated' => isset($work)])>
                <div class="profile-identity">
                    @if ($errors->any())
                        <ul role="alert" class="text-error">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    @endif
                    <div @class(['profile-portrait relative', 'profile-portrait-seeker' => isset($work)])>
                        @if (isset($work) && \App\Support\PersonalProfilePhoto::path($user))
                            <img class="size-full rounded-full object-cover" src="{{ route('jobseeker.media.show', 'photo') }}" alt="Profile photo">
                        @else
                            <span class="material-symbols-outlined" aria-hidden="true">person</span>
                        @endif
                        @isset($work)
                            <form method="post" data-update-icon="photo_camera" data-update-message="Updating photo…" enctype="multipart/form-data" action="{{ route('jobseeker.media.store', 'photo') }}">
                                @csrf
                                <label class="profile-photo-pencil" title="Upload profile photo">
                                    <span class="material-symbols-outlined" aria-hidden="true">edit</span>
                                    <input class="sr-only" type="file" name="photo" accept="image/jpeg,image/png" aria-label="Upload profile photo" data-profile-upload>
                                </label>
                                <noscript><button type="submit">Save photo</button></noscript>
                            </form>
                        @endisset
                    </div>
                    <h2 class="font-headline-lg text-headline-md text-primary">{{ $sections['Personal details']['Full name'] ?: 'My profile' }}</h2>
                    @isset($work)
                        <p>Job Seeker</p>
                        @if (filled($user->setup_answers['bio'] ?? null))
                            <p class="whitespace-pre-line">{{ $user->setup_answers['bio'] }}</p>
                        @endif
                    @else
                        <p>{{ $sections['Account and work']['Operating mode'] }}</p>
                        @if ($user->employer_verification_status === 'verified')
                            <span class="inline-flex items-center gap-1 text-label-lg text-primary"><span class="material-symbols-outlined" aria-hidden="true">verified</span>Verified employer</span>
                        @endif
                    @endisset
                    @if (request()->routeIs('jobseeker.profile'))
                        <x-edit-profile-link :href="route('jobseeker.profile.edit')" />
                    @endif
                </div>
                @isset($work)
                    <div class="profile-rating">
                        <h2 class="font-headline-sm font-bold text-primary">Overall rating</h2>
                        <div class="profile-rating-stars" aria-hidden="true">
                            @for ($star = 0; $star < 5; $star++)
                                <span class="material-symbols-outlined">star</span>
                            @endfor
                        </div>
                        <p class="text-sm text-on-surface-variant">pleys huldir</p>
                    </div>
                @endisset
            </section>
            @foreach ($sections as $heading => $fields)
                <section id="{{ Str::slug($heading) }}" class="profile-details" aria-labelledby="{{ Str::slug($heading) }}-title">
                    <h2 id="{{ Str::slug($heading) }}-title" class="font-headline-sm text-headline-sm text-primary">
                        <span class="material-symbols-outlined" aria-hidden="true">{{ $sectionIcons[$heading] ?? 'article' }}</span>{{ $heading }}
                    </h2>
                    <dl>
                        @foreach ($fields as $label => $value)
                            <div>
                                <dt>{{ $label }}</dt>
                                <dd>{{ filled($value) ? $value : '—' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endforeach
            @isset($work)
                <div class="grid min-w-0 gap-[inherit] md:grid-cols-2">
                    @foreach ($work as $heading => $value)
                        <section id="{{ Str::slug($heading) }}" class="min-w-0">
                            <h2 class="font-headline-sm text-headline-sm text-primary">
                                <span class="material-symbols-outlined" aria-hidden="true">{{ $sectionIcons[$heading] ?? 'article' }}</span>{{ $heading }}
                            </h2>
                            <p class="mt-2 whitespace-pre-line">{{ filled($value) ? $value : '—' }}</p>
                        </section>
                    @endforeach
                </div>
                <section id="certificates">
                    @php($certificates = $user->setup_answers['certificates'] ?? [])
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-headline-sm text-headline-sm text-primary"><span class="material-symbols-outlined" aria-hidden="true">workspace_premium</span>Certificates</h2>
                        @if (count($certificates) < 5)
                            <form method="post" data-update-icon="upload_file" data-update-message="Uploading certificates…" enctype="multipart/form-data" action="{{ route('jobseeker.media.store', 'certificates') }}">
                                @csrf
                                <label title="Upload certificates" class="flex min-h-11 min-w-11 cursor-pointer items-center justify-end rounded-md focus-within:outline-2">
                                    <span class="inline-flex h-8 min-w-8 items-center justify-center gap-1 rounded-md bg-primary px-2 text-xs font-medium text-white sm:px-3">
                                        <span class="material-symbols-outlined text-[1rem]!" aria-hidden="true">upload</span>
                                        <span class="sr-only sm:not-sr-only">Upload certificates</span>
                                    </span>
                                    <input class="sr-only" type="file" name="certificates[]" multiple accept=".pdf,.jpg,.jpeg,.png" aria-describedby="certificate-limit" data-profile-upload>
                                </label>
                                <noscript><button type="submit">Save certificates</button></noscript>
                            </form>
                        @endif
                    </div>
                    @if (count($certificates) < 5)
                        <p id="certificate-limit" class="mt-2 text-sm">PDF, JPG or PNG · 5 MB per file · {{ count($certificates) }} of 5 uploaded</p>
                    @endif
                    <div class="mt-3 grid grid-cols-1 gap-3">
                        @foreach ($certificates as $index => $path)
                            <div class="relative min-h-14">
                            <a class="auth-link block min-w-0" href="{{ route('jobseeker.media.show', ['certificates', $index]) }}">
                                @if (in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png'], true))
                                    <img class="w-full rounded-lg" loading="lazy" src="{{ route('jobseeker.media.show', ['certificates', $index]) }}" alt="Certificate {{ $loop->iteration }}">
                                @else
                                    <span class="block py-3 pr-14">Certificate {{ $loop->iteration }} (PDF)</span>
                                @endif
                            </a>
                            <details name="certificate-actions" class="certificate-actions absolute right-1 top-1">
                                <summary aria-label="Options for certificate {{ $loop->iteration }}" class="ml-auto flex size-11 cursor-pointer list-none items-center justify-center rounded-full border border-outline-variant bg-white text-primary shadow-sm">
                                    <span class="material-symbols-outlined" aria-hidden="true">more_horiz</span>
                                </summary>
                                <form class="certificate-delete-menu" method="post" data-update-icon="delete" data-update-message="Deleting certificate…" action="{{ route('jobseeker.certificates.destroy', basename($path)) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Delete certificate {{ $loop->iteration }}">
                                        <span class="material-symbols-outlined" aria-hidden="true">delete</span>
                                        Delete
                                    </button>
                                </form>
                            </details>
                            </div>
                        @endforeach
                    </div>
                </section>
                <script>
                    const menus = document.querySelectorAll('.certificate-actions');
                    menus.forEach(menu => {
                        let hoverOpened = false;
                        menu.addEventListener('pointerenter', event => {
                            if (event.pointerType === 'mouse' && !menu.open) {
                                hoverOpened = true;
                                menu.open = true;
                            }
                        });
                        menu.querySelector('summary').addEventListener('click', event => {
                            if (hoverOpened && menu.open) event.preventDefault();
                            hoverOpened = false;
                        });
                        menu.addEventListener('pointerleave', () => {
                            if (hoverOpened && !menu.contains(document.activeElement)) menu.open = false;
                            hoverOpened = false;
                        });
                        menu.addEventListener('keydown', event => {
                            if (event.key === 'Escape') {
                                menu.open = false;
                                menu.querySelector('summary').focus();
                            }
                        });
                    });
                    document.addEventListener('pointerdown', event => {
                        menus.forEach(menu => {
                            if (!menu.contains(event.target)) menu.open = false;
                        });
                    });
                    document.querySelectorAll('[data-profile-upload]').forEach(input => {
                        input.addEventListener('change', () => {
                            if (input.files.length) input.form.requestSubmit();
                        });
                    });
                </script>
            @endisset
        </div>
        @endisset
    </div>
@endsection
