@php
    $answers = $application->setup_answers ?? [];
    $type = $application->account_type;
    $nameReview = isset($answers['name_review']);
    $bag = $errors->getBag('review'.$application->id);
    $cards = \App\Support\EmployerApplication::cards($parts);
@endphp
<article class="review-workspace review-application">
    <header class="review-application-heading">
        <a class="review-link" href="{{ route('admin.dashboard', ['review' => 'accounts', 'type' => $type]) }}">Back</a>
        <div class="review-application-summary">
            <h1 id="application-heading">{{ $answers[$type.'_name'] ?? $application->name }}</h1>
            <p>{{ $type === 'personal' ? 'Personal employer' : ucfirst($type) }} · Pending review<span class="max-md:hidden"> · </span><span class="max-md:block">Date submitted: {{ $application->reviewSubmissionDate() ?? 'Not recorded' }}</span></p>
        </div>
    </header>
    <div class="review-detail">
        <div class="review-record" role="region" aria-labelledby="application-heading" tabindex="0">
            @foreach ($cards as $card)
                <section class="review-panel" @if ($loop->last) id="documents" tabindex="-1" @endif>
                    <h2><span class="material-symbols-outlined" aria-hidden="true">{{ $card['icon'] }}</span>{{ $card['title'] }}</h2>
                    @if ($loop->first && $nameReview)
                        <h3 class="mt-4 font-semibold">Requested name changes</h3>
                        <dl class="space-y-2">
                            @foreach ($answers['name_review']['changes'] as $field => $requested)
                                <div><dt>{{ ucfirst(str_replace('_', ' ', $field)) }}</dt>
                                    <dd>Current: {{ $application->employerNames()[$field] }}</dd><dd>Requested: {{ $requested }}</dd></div>
                            @endforeach
                        </dl>
                    @endif
                    @includeWhen($card['details'], 'admin.part-details', ['keys' => $card['details']])
                    @if ($loop->first)
                        <a class="review-documents-link" href="#documents">View documents</a>
                    @endif
                    @foreach ($card['documents'] as $key)
                        @include('admin.part-document', ['part' => $parts[$key]])
                    @endforeach
                </section>
            @endforeach
        </div>
        <section class="review-panel review-decision">
            <h2><span class="material-symbols-outlined" aria-hidden="true">fact_check</span>Review decision</h2>
            <form id="review-form" method="post" data-update-message="Saving decision..." action="{{ route('admin.applications.decide', $application) }}">
                @csrf
                @if ($nameReview)
                    <p class="mb-4 mt-2 text-sm text-on-surface-variant">Compare the current and requested names before recording your decision.</p>
                @else
                    <input type="hidden" name="revision" value="{{ \App\Support\EmployerApplication::revision($application) }}">
                    <p class="mt-2 text-sm text-on-surface-variant">Verify each document or mark it as needs changes. You can change these until you submit a decision.</p>
                    <p class="review-checked" role="status" data-review-count hidden></p>
                @endif
                @if ($bag->any())
                    <ul role="alert" class="mb-3 text-sm text-error">
                        @foreach ($bag->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                @endif
                <button class="review-action is-verify" name="decision" value="verify"><span class="material-symbols-outlined" aria-hidden="true">verified</span>{{ $nameReview ? 'Approve name change' : 'Verify account' }}</button>
                @unless ($nameReview)
                    <button class="review-action mt-2" name="decision" value="return"><span class="material-symbols-outlined" aria-hidden="true">edit_note</span>Return for changes</button>
                    <div class="review-reasons" data-review-reasons hidden>
                        <h3>Selected reasons</h3>
                        <ul></ul>
                    </div>
                @endunless
                <details class="review-reject" @if ($bag->has('reason')) open @endif>
                    <summary>{{ $nameReview ? 'Reject name change' : 'Reject application' }}</summary>
                    @if ($nameReview)
                        <label for="reason" class="font-semibold">Reason for rejection</label>
                        <p id="reason-help" class="my-2 text-sm">The applicant will see this reason.</p>
                        <textarea id="reason" name="reason" class="auth-input w-full" aria-describedby="reason-help" maxlength="2000" rows="3">{{ is_string(old('reason')) ? old('reason') : '' }}</textarea>
                    @else
                        <p class="my-2 text-sm">For fake or fraudulent documents only. This is final: the applicant will see the reasons you selected and can’t edit or resubmit.</p>
                    @endif
                    <button class="review-action review-danger" name="decision" value="reject">Confirm rejection</button>
                </details>
            </form>
            @unless ($nameReview)
                <details class="review-history">
                    <summary>Application history</summary>
                    <x-application-timeline :$timeline :$reviewers />
                </details>
            @endunless
        </section>
    </div>
</article>
@unless ($nameReview)
    <script>
        (() => {
            const form = document.getElementById('review-form');
            const checks = [...document.querySelectorAll('[data-review-check]')];
            const reasons = form.querySelector('[data-review-reasons]');
            const count = form.querySelector('[data-review-count]');
            function update() {
                const choices = checks.map(check => check.querySelector('input:checked')?.value).filter(Boolean);
                const complete = choices.length === checks.length;
                const problems = choices.includes('problem');
                count.hidden = false;
                count.textContent = `${choices.length} of ${checks.length} documents checked`;
                form.querySelector('[value=verify]').disabled = !complete || problems;
                form.querySelector('[value=return]').disabled = !complete || !problems;
                form.querySelector('[value=reject]').disabled = !problems;
                const lines = checks.filter(check => check.querySelector('[value=problem]').checked).flatMap(check =>
                    [...check.querySelectorAll('[type=checkbox]:checked')].map(box => {
                        const reason = box.value === 'other' ? check.querySelector('textarea').value.trim() || 'Others' : box.parentElement.textContent.trim();
                        const line = document.createElement('li');
                        line.textContent = `${check.dataset.reviewCheck}: ${reason}`;
                        return line;
                    }));
                reasons.querySelector('ul').replaceChildren(...lines);
                reasons.hidden = !lines.length;
            }
            for (const check of checks) check.addEventListener('input', update);
            window.addEventListener('pageshow', update);
            update();
        })();
    </script>
@endunless
