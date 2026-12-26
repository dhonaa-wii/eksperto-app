@php
    $answers = $application->setup_answers ?? [];
    $type = $application->account_type;
    $documents = $application->reviewDocuments();
    $labels = ['authorization_proof' => 'Representative authorization', 'business_permit' => 'Business permit', 'sec_dti' => 'SEC or DTI registration', 'bir' => 'BIR registration', 'id_photo' => 'Photo holding valid ID'];
    $bag = $errors->getBag('review'.$application->id);
@endphp
<article class="review-workspace review-application">
    <header class="review-application-heading">
        <a class="review-link" href="{{ route('admin.dashboard', ['review' => 'accounts', 'type' => $type]) }}">Back</a>
        <div class="review-application-summary">
            <h1 id="application-heading">{{ $answers[$type.'_name'] ?? $application->name }}</h1>
            <p>{{ $type === 'personal' ? 'Personal employer' : ucfirst($type) }} · Pending review · Date submitted: {{ $application->reviewSubmissionDate() ?? 'Not recorded' }}</p>
        </div>
    </header>
    <div class="review-detail" role="region" aria-labelledby="application-heading" tabindex="0">
        <div class="review-panel review-record">
            <section>
                <h2><span class="material-symbols-outlined" aria-hidden="true">badge</span>Application details</h2>
                @if (isset($answers['name_review']))
                    <h3 class="mt-4 font-semibold">Requested name changes</h3>
                    <dl class="space-y-2">
                        @foreach ($answers['name_review']['changes'] as $field => $requested)
                            <div><dt>{{ ucfirst(str_replace('_', ' ', $field)) }}</dt>
                                <dd>Current: {{ $application->employerNames()[$field] }}</dd><dd>Requested: {{ $requested }}</dd></div>
                        @endforeach
                    </dl>
                @endif
                <dl class="mt-5 grid gap-4">
                    @if ($type === 'personal')
                        <div><dt class="text-label-lg text-on-surface-variant">Business owner</dt><dd>{{ ucfirst($answers['owns_business'] ?? 'Not recorded') }}</dd></div>
                        <div><dt class="text-label-lg text-on-surface-variant">Business name</dt><dd>{{ match ($answers['owns_business'] ?? null) {
                            'yes' => filled($answers['business_name'] ?? null) ? $answers['business_name'] : 'Not provided',
                            'no' => 'Not applicable',
                            default => 'Not provided',
                        } }}</dd></div>
                    @else
                        <div>
                            <dt class="text-label-lg text-on-surface-variant">{{ ucfirst($type) }} name</dt>
                            <dd>{{ filled($answers[$type.'_name'] ?? null) ? $answers[$type.'_name'] : 'Not provided' }}</dd>
                        </div>
                    @endif
                    @foreach ([($type === 'personal' ? 'Applicant' : 'Representative') => $application->employerNames()[$type === 'personal' ? 'name' : 'representative_name'], 'Email address' => $application->email, 'Phone number' => $answers['mobile'] ?? $application->mobile, 'Industry' => \App\Support\Industries::label($answers['industry'] ?? null), 'Website or social page' => $answers['organization_link'] ?? null, 'Address' => (($answers['owns_business'] ?? null) === 'yes' ? \App\Support\PhilippineAddress::businessDisplay($answers) : \App\Support\PhilippineAddress::display($answers))] as $label => $value)
                        @if (filled($value))
                            <div><dt class="text-label-lg text-on-surface-variant">{{ $label }}</dt><dd>{{ $value }}</dd></div>
                        @endif
                    @endforeach
                </dl>
            </section>
            <section>
                <h2><span class="material-symbols-outlined" aria-hidden="true">folder_open</span>Supporting documents</h2>
                <ul class="mt-4 space-y-5">
                    @foreach ($documents as $document)
                        <li>
                            @if (!empty($answers[$document]))
                                @php($url = route('admin.applications.document', [$application, $document]))
                                <figure class="review-document">
                                    <figcaption>{{ $labels[$document] }}</figcaption>
                                    @if (strtolower(pathinfo($answers[$document], PATHINFO_EXTENSION)) === 'pdf')
                                        <iframe src="{{ $url }}" title="{{ $labels[$document] }}" class="block h-[65vh] w-full rounded-lg border border-outline-variant"></iframe>
                                        <a href="{{ $url }}" target="_blank" rel="noopener" class="auth-link inline-flex min-h-11 items-center">Open {{ $labels[$document] }} in a new tab</a>
                                    @else
                                        <img src="{{ $url }}" loading="lazy" alt="{{ $labels[$document] }}" class="block h-auto max-h-[80vh] max-w-full rounded-lg object-contain">
                                    @endif
                                </figure>
                            @else
                                {{ $labels[$document] }} (missing)
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>
        <section class="review-panel review-decision">
            <h2><span class="material-symbols-outlined" aria-hidden="true">fact_check</span>Review decision</h2>
            <p class="mb-4 mt-2 text-sm text-on-surface-variant">Check the submitted details and supporting documents before recording your decision.</p>
            <form method="post" data-update-message="Saving decision..." action="{{ route('admin.applications.decide', $application) }}">
                @csrf
                <button class="review-action" name="decision" value="verify"><span class="material-symbols-outlined" aria-hidden="true">verified</span>{{ isset($answers['name_review']) ? 'Approve name change' : 'Verify account' }}</button>
            </form>
            <details class="review-reject" @if ($bag->any()) open @endif>
                <summary>Reject application</summary>
                <form method="post" data-update-message="Saving decision..." action="{{ route('admin.applications.decide', $application) }}">
                    @csrf
                    <label for="reason" class="font-semibold">Reason for rejection</label>
                    <p id="reason-help" class="my-2 text-sm">The applicant will see this reason.</p>
                    <textarea id="reason" name="reason" class="auth-input w-full" aria-describedby="reason-help" required maxlength="2000" rows="3">{{ $bag->any() && is_string(old('reason')) ? old('reason') : '' }}</textarea>
                    @foreach ($bag->all() as $error)
                        <p role="alert" class="text-error">{{ $error }}</p>
                    @endforeach
                    <button class="review-action review-danger" name="decision" value="reject">Confirm rejection</button>
                </form>
            </details>
        </section>
    </div>
</article>
