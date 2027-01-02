@extends('jobseeker.layout', ['user' => auth()->user()])
@section('title', 'Drafts')

@section('content')
<div class="request-shell">
    <div class="request-heading">
        <h1 class="request-title">Drafts</h1>
        <a class="setup-next request-cta" href="{{ route('employer.requests.create') }}">Post a job <span class="material-symbols-outlined" aria-hidden="true">add</span></a>
    </div>
    <ul class="request-list">
        @forelse ($drafts as $draft)
            <li class="request-row">
                <img class="request-row-image" src="{{ $draft->coverImageUrl() }}" alt="{{ $draft->image_path ? 'Job photo' : '' }}" width="640" height="360" loading="lazy">
                <div class="request-row-main">
                    <p class="request-category">
                        <x-industry-icon :industry="$draft->industryRecord?->code" />
                        <span>{{ $draft->industryRecord?->name ?? 'No industry yet' }}</span>
                        <span class="request-status is-draft">
                            <span class="material-symbols-outlined" aria-hidden="true">draft</span>{{ $draft->status->label() }}
                        </span>
                    </p>
                    <h2>{{ $draft->title }}</h2>
                    @if ($draft->taskNames())
                        <p class="request-row-tasks">{{ implode(' · ', $draft->taskNames()) }}</p>
                    @endif
                    <ul class="request-meta">
                        <li><span class="material-symbols-outlined" aria-hidden="true">history</span>Last saved <time datetime="{{ $draft->updated_at->toIso8601String() }}">{{ $draft->updated_at->timezone('Asia/Manila')->format('M j, Y · g:i A') }} (PHT)</time></li>
                        @if ($draft->scheduled_at)
                            <li><span class="material-symbols-outlined" aria-hidden="true">event</span>Starts {{ $draft->scheduled_at->format('M j, Y · g:i A') }} (PHT)</li>
                        @endif
                    </ul>
                </div>
                <div class="request-row-actions">
                    <a class="request-link" href="{{ route('employer.requests.edit', $draft) }}"><span class="material-symbols-outlined" aria-hidden="true">edit</span>Continue editing</a>
                    <form method="post" action="{{ route('employer.requests.destroy', $draft) }}" data-confirm data-message="“{{ $draft->title }}” will be deleted. This can’t be undone.">
                        @csrf
                        @method('DELETE')
                        <button class="request-link is-danger" type="submit"><span class="material-symbols-outlined" aria-hidden="true">delete</span>Delete</button>
                    </form>
                </div>
            </li>
        @empty
            <li class="request-empty-row">
                <span class="material-symbols-outlined" aria-hidden="true">draft</span>
                You have no drafts. Use “Save as draft” while posting a job to finish it later.
            </li>
        @endforelse
    </ul>
    {{ $drafts->links() }}
</div>
@include('employer.confirm-dialog', ['icon' => 'delete', 'heading' => 'Delete this draft?', 'confirm' => 'Delete draft'])
@endsection
