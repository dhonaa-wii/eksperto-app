<div class="review-part">
    <h3>{{ $part['label'] }}{{ $part['missing'] ? ' (missing)' : '' }}</h3>
    @unless ($part['missing'])
        <x-document-preview :url="route('admin.applications.document', [$application, $key])" :label="$part['label']" :path="$answers[$key]" />
    @endunless
    @includeUnless($nameReview, 'admin.part-check')
</div>
