@props(['timeline', 'waiting' => false, 'reviewers' => []])
<ol class="application-timeline">
    @foreach ($timeline as $entry)
        <li>
            <strong>{{ $entry['label'] }}</strong>
            <span>{{ $entry['date'] }}@if (isset($reviewers[$entry['reviewer']])) · {{ $reviewers[$entry['reviewer']] }}@endif</span>
        </li>
    @endforeach
    @if ($waiting)
        <li aria-current="step"><strong>PESO review</strong><span>In progress</span></li>
    @endif
</ol>
