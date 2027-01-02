<div class="review-workspace">
    <div class="review-layout">
        <nav aria-labelledby="account-types-heading" class="review-panel review-side">
            <h2 id="account-types-heading">Account types</h2>
            @php
                $verified = request()->routeIs('admin.accounts.verified');
                $icons = ['personal' => 'person', 'company' => 'business', 'institution' => 'account_balance'];
            @endphp
            <button class="review-side-toggle" type="button" aria-expanded="false" aria-controls="account-type-options">
                <span>Account types</span>
                <span @class(['review-count' => !$verified, 'ml-auto' => $verified])>{{ $counts->sum() }}<span class="sr-only"> {{ $verified ? 'verified' : 'pending' }} in total</span></span>
                <span class="material-symbols-outlined" aria-hidden="true">expand_more</span>
            </button>
            <div id="account-type-options" class="review-side-options">
            @foreach ($types as $key => $label)
                <a class="review-category" href="{{ $verified ? route('admin.accounts.verified', ['type' => $key]) : route('admin.dashboard', ['review' => 'accounts', 'type' => $key]) }}"
                   @if ($type === $key) aria-current="page" @endif>
                    <span class="material-symbols-outlined" aria-hidden="true">{{ $icons[$key] }}</span>
                    <span>{{ $label }}</span>
                    <span @class(['review-count' => !$verified, 'ml-auto' => $verified])>{{ $counts[$key] ?? 0 }}</span>
                </a>
            @endforeach
            </div>
        </nav>
        <script>
            (() => {
                const side = document.querySelector('.review-side');
                const toggle = side.querySelector('.review-side-toggle');
                const isOpen = () => toggle.getAttribute('aria-expanded') === 'true';
                const setOpen = open => toggle.setAttribute('aria-expanded', String(open));

                toggle.addEventListener('click', () => setOpen(!isOpen()));
                document.addEventListener('pointerdown', event => {
                    if (!side.contains(event.target)) setOpen(false);
                });
                side.addEventListener('focusout', event => {
                    if (event.relatedTarget && !side.contains(event.relatedTarget)) setOpen(false);
                });
                document.addEventListener('keydown', event => {
                    if (event.key === 'Escape' && isOpen()) {
                        setOpen(false);
                        toggle.focus();
                    }
                });
            })();
        </script>
        <section aria-labelledby="queue-heading" class="review-group">
            <div class="review-table-scroll" tabindex="0" role="region" aria-labelledby="queue-heading">
                <table class="review-table" role="table" aria-labelledby="queue-heading">
                    <colgroup>
                        <col class="review-name">
                        <col>
                        <col class="review-industry">
                        <col class="review-date">
                        <col class="review-action-column">
                    </colgroup>
                    <thead role="rowgroup">
                        <tr class="review-queue-heading" role="row">
                            <td colspan="2" role="cell"><h1 id="queue-heading">{{ $verified ? 'Verified accounts' : 'Pending review' }}</h1></td>
                            <td colspan="3" role="cell"><p class="review-account-type">
                                <span class="material-symbols-outlined" aria-hidden="true">{{ $icons[$type] }}</span>
                                {{ $types[$type] }}
                            </p></td>
                        </tr>
                        <tr class="review-column-headings" role="row">
                            <th scope="col">Account name</th>
                            <th scope="col">{{ $type === 'personal' ? 'Business name' : 'Representative name' }}</th>
                            <th scope="col" class="review-industry">Industry</th>
                            <th scope="col" class="review-date">Date submitted</th>
                            <th scope="col"><span class="sr-only">Action</span></th>
                        </tr>
                    </thead>
                    <tbody role="rowgroup">
                        @forelse ($applications as $row)
                            @php
                                $answers = $row->setup_answers ?? [];
                                $name = $answers[$row->account_type.'_name'] ?? $row->name;
                            @endphp
                            <tr role="row">
                                <td role="cell"><strong>{{ $name }}</strong>
                                    <small>{{ $row->account_type === 'personal' ? 'Personal employer' : ucfirst($row->account_type) }}{{ isset($row->setup_answers['name_review']) ? ' · Name change request' : ($row->applicationResubmittedAt() ? ' · Resubmitted' : '') }}</small>
                                </td>
                                @if ($type === 'personal')
                                    <td class="review-extra" role="cell">{{ match ($answers['owns_business'] ?? null) {
                                        'yes' => filled($answers['business_name'] ?? null) ? $answers['business_name'] : 'Not provided',
                                        'no' => 'Not applicable',
                                        default => 'Not provided',
                                    } }}</td>
                                @else
                                    <td class="review-extra" role="cell">{{ $row->employerNames()['representative_name'] }}</td>
                                @endif
                                <td class="review-extra" role="cell">{{ \App\Support\Industries::label($answers['industry'] ?? null) ?? 'Not provided' }}</td>
                                <td role="cell"><span class="min-[72rem]:hidden">Submitted: </span>{{ $row->reviewSubmissionDate() ?? 'Not recorded' }}</td>
                                @if ($verified)
                                    <td role="cell"><a class="review-link" aria-label="View profile of {{ $name }} (opens in a new tab)" href="{{ route('employers.show', $row) }}" target="_blank" rel="noopener">View profile</a></td>
                                @else
                                    <td role="cell"><a class="review-link" aria-label="Review {{ $name }}" href="{{ route('admin.applications.show', $row) }}">Review</a></td>
                                @endif
                            </tr>
                        @empty
                            <tr role="row"><td colspan="5" role="cell"><p class="review-empty"><span class="material-symbols-outlined" aria-hidden="true">inbox</span>{{ $verified ? 'No verified accounts.' : 'No accounts to review.' }}</p></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
