@props(['area', 'id' => null])
<figure class="job-map" @if ($id) id="{{ $id }}" @endif tabindex="-1">
    <div class="job-map-canvas" role="region" aria-label="Map of the work location" data-job-map
         @if ($area['pinned']) data-latitude="{{ $area['latitude'] }}" data-longitude="{{ $area['longitude'] }}" @else data-boundary="{{ json_encode($area['boundary']) }}" @endif></div>
</figure>
