@php
    use App\Support\EmployerApplication;

    $nameReview = $user->setup_answers['name_review']['changes'] ?? null;
    $verifying = $status === 'pending';
    [$icon, $title, $message] = match (true) {
        $nameReview !== null => ['hourglass_top', 'Name change under review', 'PESO is reviewing your requested name changes. You can access your employer profile again after the review.'],
        $status === 'returned' => ['edit_note', 'Changes needed', 'PESO checked your application and needs changes. Update the parts below, then resubmit. The verified parts are locked.'],
        $status === 'rejected' => ['block', 'Application rejected', 'This decision is final. You can no longer edit or resubmit this application.'],
        default => ['hourglass_top', 'Awaiting PESO verification', 'Your application has been submitted. PESO will review your details and supporting documents.'],
    };
    $partStatus = fn (array $part) => match (true) {
        $part['status'] === 'ok' => ['is-verified', 'verified', 'Verified'],
        $part['status'] === 'problem' => ['is-problem', 'error', $status === 'rejected' ? 'Not accepted' : 'Needs changes'],
        $verifying => ['', 'schedule', 'Under review'],
        default => ['', 'remove', 'Not checked'],
    };
    $cards = EmployerApplication::cards($parts);
    $cardPart = fn (array $keys) => collect($keys)->map(fn ($key) => $parts[$key])
        ->sortBy(fn ($part) => ['problem' => 0, 'ok' => 2][$part['status']] ?? 1)->first();
@endphp
<x-setup-shell title="Employer application">
    <main class="application-page">
        <x-flash-status />
        <header class="application-heading">
            <span @class(['material-symbols-outlined', 'is-problem' => $status === 'rejected']) aria-hidden="true">{{ $icon }}</span>
            <div>
                <h1>{{ $title }}</h1>
                <p>{{ $message }}</p>
                @if ($fromJobSeeker)
                    <p>You can keep using your Job Seeker account.</p>
                @endif
            </div>
        </header>
        @if ($status === 'rejected' && $user->organization_rejection_reason)
            <section class="application-note">
                <h2>Reason for rejection</h2>
                <p>{{ $user->organization_rejection_reason }}</p>
            </section>
        @endif
        @if ($errors->any())
            <ul class="setup-errors" role="alert">
                @foreach ($errors->all() as $error)
                    <li><span class="material-symbols-outlined" aria-hidden="true">error</span>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        <div class="application-layout">
            @if ($nameReview !== null)
                <section class="application-card" aria-labelledby="parts-heading">
                    <h2 id="parts-heading">Requested names</h2>
                    @foreach ($nameReview as $field => $requested)
                        <div class="application-part"><h3>{{ ucfirst(str_replace('_', ' ', $field)) }}</h3><p>{{ $requested }}</p></div>
                    @endforeach
                </section>
            @else
                <form class="application-parts" method="post" enctype="multipart/form-data" action="{{ route('application.resubmit') }}"
                      aria-label="Your application" data-update-icon="upload_file" data-update-message="Submitting application…"
                      data-address-url="{{ route('application.address') }}">
                    @csrf
                    @foreach ($cards as $card)
                        <section class="application-card" aria-labelledby="card-{{ $loop->index }}">
                            <div class="application-part-heading">
                                <h2 id="card-{{ $loop->index }}"><span class="material-symbols-outlined" aria-hidden="true">{{ $card['icon'] }}</span>{{ $card['title'] }}</h2>
                                @if ($card['details'])
                                    @include('employer.application-status', ['part' => $cardPart($card['details'])])
                                @endif
                            </div>
                            @foreach ($card['details'] as $key)
                                @include('employer.application-fields', ['part' => $parts[$key]])
                            @endforeach
                            @foreach ($card['documents'] as $key)
                                @php($part = $parts[$key])
                                <div class="application-part">
                                    <div class="application-part-heading">
                                        <h3>{{ $part['label'] }}</h3>
                                        @include('employer.application-status')
                                    </div>
                                    @if ($part['missing'])
                                        <p class="application-value">Not uploaded</p>
                                    @else
                                        <x-document-preview :url="route('application.document', $key)" :label="$part['label']" :path="$user->setup_answers[$key]" />
                                    @endif
                                    @include('employer.application-fields')
                                </div>
                            @endforeach
                        </section>
                    @endforeach
                    @if ($status === 'returned')
                        <p class="application-value" id="resubmit-help" hidden>Make a change first to resubmit.</p>
                        <button class="setup-next" type="submit" aria-describedby="resubmit-help">Resubmit application <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></button>
                    @endif
                </form>
                @if ($status === 'returned')
                    <x-address-script />
                    <script>
                        (() => {
                            const form = document.querySelector('form[data-address-url]');
                            const fields = [...form.querySelectorAll('[data-saved]')];
                            const help = document.getElementById('resubmit-help');
                            function update() {
                                const changed = fields.some(field => field.value.trim() !== field.dataset.saved);
                                help.hidden = changed;
                                form.querySelector('[type=submit]').disabled = !changed || form.hasAttribute('data-address-loading');
                            }
                            form.addEventListener('input', update);
                            form.addEventListener('change', update);
                            window.addEventListener('pageshow', update);
                            update();
                        })();
                    </script>
                @endif
                <aside class="application-progress" aria-labelledby="progress-heading" tabindex="0">
                    <h2 id="progress-heading">Progress</h2>
                    <x-application-timeline :$timeline :waiting="$verifying" />
                </aside>
            @endif
        </div>
        @if ($fromJobSeeker)
            <a class="setup-back application-back" href="{{ route('jobseeker.dashboard') }}">
                <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>Back to Job Seeker
            </a>
        @endif
    </main>
    @if ($verifying && !$fromJobSeeker)
        <script>
            (() => {
                // The server redirects this page once the account is verified.
                async function checkVerification() {
                    if (document.hidden) return;
                    try {
                        const response = await fetch(@json(route($user->homeRoute())), { redirect: 'manual', cache: 'no-store' });
                        if (response.type === 'opaqueredirect') location.reload();
                    } catch {}
                }
                setInterval(checkVerification, 30000);
                document.addEventListener('visibilitychange', checkVerification);
            })();
        </script>
    @endif
</x-setup-shell>
