<div class="review-workspace">
    <div class="review-layout">
        <nav aria-labelledby="account-types-heading" class="review-panel review-side">
            <h2 id="account-types-heading">Account types</h2>
            @php
                $icons = ['personal' => 'person', 'company' => 'business', 'institution' => 'account_balance'];
            @endphp
            @foreach ($types as $key => $label)
                <a class="review-category" href="{{ route('admin.dashboard', ['review' => 'accounts', 'type' => $key]) }}"
                   @if ($type === $key) aria-current="page" @endif>
                    <span class="material-symbols-outlined" aria-hidden="true">{{ $icons[$key] }}</span>
                    <span>{{ $label }}</span>
                    <span class="review-count">{{ $counts[$key] ?? 0 }}</span>
                </a>
            @endforeach
        </nav>
        <section aria-labelledby="queue-heading" class="review-group">
            <div class="review-table-scroll" tabindex="0" role="region" aria-labelledby="queue-heading">
                <table class="review-table" aria-labelledby="queue-heading">
                    <colgroup>
                        <col class="review-name">
                        <col>
                        <col class="review-industry">
                        <col class="review-date">
                        <col class="review-action-column">
                    </colgroup>
                    <thead>
                        <tr class="review-queue-heading">
                            <td colspan="3"><h1 id="queue-heading">Review pending applications</h1></td>
                            <td colspan="2"><p class="review-account-type">
                                <span class="material-symbols-outlined" aria-hidden="true">{{ $icons[$type] }}</span>
                                {{ $types[$type] }}
                            </p></td>
                        </tr>
                        <tr>
                            <th scope="col">Account name</th>
                            <th scope="col">{{ $type === 'personal' ? 'Business name' : 'Representative name' }}</th>
                            <th scope="col" class="review-industry">Industry</th>
                            <th scope="col" class="review-date">Date submitted</th>
                            <th scope="col"><span class="sr-only">Action</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($applications as $row)
                            @php
                                $answers = $row->setup_answers ?? [];
                                $name = $answers[$row->account_type.'_name'] ?? $row->name;
                            @endphp
                            <tr>
                                <td><strong>{{ $name }}</strong>
                                    <small>{{ $row->account_type === 'personal' ? 'Personal employer' : ucfirst($row->account_type) }}{{ isset($row->setup_answers['name_review']) ? ' · Name change request' : '' }}</small>
                                </td>
                                @if ($type === 'personal')
                                    <td>{{ match ($answers['owns_business'] ?? null) {
                                        'yes' => filled($answers['business_name'] ?? null) ? $answers['business_name'] : 'Not provided',
                                        'no' => 'Not applicable',
                                        default => 'Not provided',
                                    } }}</td>
                                @else
                                    <td>{{ $row->employerNames()['representative_name'] }}</td>
                                @endif
                                <td>{{ \App\Support\Industries::label($answers['industry'] ?? null) ?? 'Not provided' }}</td>
                                <td>{{ $row->reviewSubmissionDate() ?? 'Not recorded' }}</td>
                                <td><a class="review-link" aria-label="Review {{ $name }}" href="{{ route('admin.applications.show', $row) }}">Review</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><p class="review-empty"><span class="material-symbols-outlined" aria-hidden="true">inbox</span>No pending applications.</p></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
