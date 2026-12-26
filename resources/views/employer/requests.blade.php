@extends('jobseeker.layout', ['user' => auth()->user()])
@section('title', 'Posted request')

@section('content')
<div class="request-shell">
    <div class="request-heading">
        <h1>Posted requests</h1>
        <a class="request-primary" href="{{ route('employer.requests.create') }}"><span class="material-symbols-outlined" aria-hidden="true">add</span>New request</a>
    </div>
    <div class="request-grid">
        @forelse ($posts as $post)
            <article class="request-card request-post">
                @if ($post->image_path)<img class="request-post-photo" loading="lazy" src="{{ route('employer.requests.image', $post) }}" alt="Photo for {{ implode(', ', $post->tasks) }}">@endif
                <p class="request-category"><x-industry-icon :industry="$post->industry" />{{ \App\Support\Industries::label($post->industry) }}</p>
                <h2>{{ implode(' · ', $post->tasks) }}</h2>
                @if ($post->description)<p class="request-description">{{ $post->description }}</p>@endif
                <ul class="request-meta">
                    <li><span class="material-symbols-outlined" aria-hidden="true">location_on</span>{{ $post->location }}</li>
                    <li><span class="material-symbols-outlined" aria-hidden="true">event</span><time datetime="{{ $post->scheduled_at->format('Y-m-d\TH:i') }}">{{ $post->scheduled_at->format('M j, Y · g:i A') }} (PHT)</time></li>
                    <li><span class="material-symbols-outlined" aria-hidden="true">payments</span><strong>₱{{ number_format($post->price, 2) }}</strong></li>
                </ul>
                <div class="request-actions">
                    <a class="request-secondary" href="{{ route('employer.requests.edit', $post) }}"><span class="material-symbols-outlined" aria-hidden="true">edit</span>Edit</a>
                    <a class="request-primary" href="{{ route('employer.requests.applicants', $post) }}"><span class="material-symbols-outlined" aria-hidden="true">group</span>View applicants</a>
                </div>
            </article>
        @empty
            <p class="request-card">You haven’t posted any requests yet.</p>
        @endforelse
    </div>
    {{ $posts->links() }}
</div>
@endsection
