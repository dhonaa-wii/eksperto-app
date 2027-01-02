@extends('jobseeker.layout', ['user' => auth()->user()])
@section('title', 'View applicants')

@section('content')
<div class="request-shell request-wizard">
    <a class="request-back" href="{{ route('employer.requests.index') }}"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>Posted jobs</a>
    <div class="request-heading"><h1>Applicants</h1></div>
    <section class="request-card request-post">
        <span class="request-icon material-symbols-outlined" aria-hidden="true">group</span>
        <h2>{{ $post->title ?: implode(' · ', $post->taskNames()) }}</h2>
        <p>No applicants yet.</p>
    </section>
</div>
@endsection
