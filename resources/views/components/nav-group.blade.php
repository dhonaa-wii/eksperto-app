@props(['label', 'links', 'active' => false])
<details class="service-request-nav">
    <summary @class(['is-active' => $active])><span class="nav-label" data-label="{{ $label }}">{{ $label }}</span> <span class="material-symbols-outlined" aria-hidden="true">expand_more</span></summary>
    <div class="jobseeker-profile-options">
        @foreach ($links as $link)
            <a href="{{ $link['url'] }}" @if ($link['current']) aria-current="page" @endif>{{ $link['label'] }}</a>
        @endforeach
    </div>
</details>
<script>
    (() => {
        const group = document.currentScript.previousElementSibling;
        const trigger = group.querySelector('summary');
        let openedOnHover = false;

        group.addEventListener('pointerenter', event => {
            if (event.pointerType === 'mouse' && !group.open) {
                openedOnHover = true;
                group.open = true;
            }
        });
        group.addEventListener('pointerleave', event => {
            if (event.pointerType === 'mouse' && openedOnHover && !group.querySelector('a:focus')) group.open = false;
            openedOnHover = false;
        });
        trigger.addEventListener('click', event => {
            if (openedOnHover && group.open && event.detail > 0) event.preventDefault();
            openedOnHover = false;
        });
        document.addEventListener('pointerdown', event => {
            if (!group.contains(event.target)) group.open = false;
        });
        group.addEventListener('focusout', event => {
            if (!group.contains(event.relatedTarget)) group.open = false;
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && group.open) {
                group.open = false;
                trigger.focus();
            }
        });
    })();
</script>
<details class="nav-menu-group" name="nav-menu-groups" @if ($active) open @endif>
    <summary @class(['is-current' => $active])>{{ $label }} <span class="material-symbols-outlined" aria-hidden="true">expand_more</span></summary>
    @foreach ($links as $link)
        <a href="{{ $link['url'] }}" @if ($link['current']) aria-current="page" @endif>{{ $link['label'] }}</a>
    @endforeach
</details>
