@props(['user'])
@php
    \App\Support\JobExpiryNotifications::sync($user);
    $notices = fn () => $user->notifications()->where('type', \App\Support\JobExpiryNotifications::TYPE);
    $unread = $notices()->whereNull('read_at')->count();
    $latest = $notices()->limit(10)->get();
@endphp
<details class="notification-menu">
    <summary class="jobseeker-notifications" aria-label="Notifications{{ $unread ? ", {$unread} unread" : '' }}">
        <span class="material-symbols-outlined" aria-hidden="true">notifications</span>
        @if ($unread)<span class="jobseeker-notification-dot" aria-hidden="true"></span>@endif
    </summary>
    <div class="jobseeker-profile-options">
        <h2>Notifications</h2>
        @forelse ($latest as $notice)
            <form method="post" action="{{ route('employer.notifications.open', $notice->id) }}">
                @csrf
                <button type="submit" @class(['is-unread' => $notice->read_at === null])>
                    <span class="material-symbols-outlined" aria-hidden="true">event_busy</span>
                    <span>
                        @if ($notice->read_at === null)<span class="sr-only">Unread: </span>@endif
                        <strong>{{ $notice->data['title'] }}</strong> has expired. Set a new date to show it to job seekers again.
                        <small>{{ $notice->created_at->diffForHumans() }}</small>
                    </span>
                </button>
            </form>
        @empty
            <p>No notifications yet.</p>
        @endforelse
    </div>
</details>
<script>
    (() => {
        const menu = document.querySelector('.notification-menu');
        document.addEventListener('pointerdown', event => {
            if (!menu.contains(event.target)) menu.open = false;
        });
        menu.addEventListener('focusout', event => {
            if (event.relatedTarget && !menu.contains(event.relatedTarget)) menu.open = false;
        });
        document.addEventListener('keydown', event => {
            if (event.key !== 'Escape' || !menu.open) return;
            menu.open = false;
            menu.querySelector('summary').focus();
        });
    })();
</script>
