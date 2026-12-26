@props(['name', 'role' => null, 'employerMode' => false])
<div class="jobseeker-profile">
    <button class="jobseeker-user" type="button" aria-label="Account options for {{ $name }}" aria-controls="profile-options" aria-expanded="false">
        <span class="jobseeker-avatar" aria-hidden="true">{{ $avatar }}</span>
        <span class="{{ $role ? 'jobseeker-user-copy' : 'jobseeker-user-copy !grid' }}">
            <strong>{{ $name }}</strong>
            @if ($role)<small>{{ $role }}</small>@endif
        </span>
        <span class="material-symbols-outlined" aria-hidden="true">expand_more</span>
    </button>
    <div id="profile-options" @class(['jobseeker-profile-options', 'employer-profile-options' => $employerMode]) hidden>
        {{ $slot }}
    </div>
</div>
<script>
    const profile = document.querySelector('.jobseeker-profile');
    const trigger = profile.querySelector('.jobseeker-user');
    const options = document.getElementById('profile-options');
    let pinned = false;

    function showOptions(open) {
        options.hidden = !open;
        trigger.setAttribute('aria-expanded', String(open));
        if (!open) pinned = false;
    }

    trigger.addEventListener('click', () => {
        pinned = !pinned;
        showOptions(pinned);
    });
    profile.addEventListener('pointerenter', event => {
        if (event.pointerType === 'mouse') showOptions(true);
    });
    profile.addEventListener('pointerleave', event => {
        if (event.pointerType === 'mouse' && !pinned && !options.contains(document.activeElement)) showOptions(false);
    });
    document.addEventListener('pointerdown', event => {
        if (!profile.contains(event.target)) showOptions(false);
    });
    profile.addEventListener('focusout', event => {
        if (!profile.contains(event.relatedTarget)) showOptions(false);
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !options.hidden) {
            if (profile.contains(document.activeElement)) trigger.focus();
            showOptions(false);
        }
    });
</script>
