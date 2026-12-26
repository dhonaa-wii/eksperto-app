<nav aria-label="Profile sections" class="profile-links">
    {{ $slot }}
</nav>
<script>
    (() => {
        const nav = document.currentScript.previousElementSibling;
        document.addEventListener('DOMContentLoaded', () => {
            const targets = Array.from(nav.querySelectorAll('a[href^="#"]'), link => ({
                link, section: document.getElementById(link.hash.slice(1))
            })).filter(item => item.section);
            if (!targets.length) return;
            function update() {
                const margin = parseFloat(getComputedStyle(targets[0].section).scrollMarginTop) || 0;
                const padding = parseFloat(getComputedStyle(document.documentElement).scrollPaddingTop) || 0;
                const offset = margin + padding;
                const atEnd = window.scrollY > 0 && window.scrollY + window.innerHeight >= document.documentElement.scrollHeight - 2;
                const current = atEnd ? targets.at(-1) : targets.findLast(item => item.section.getBoundingClientRect().top <= offset + 2) || targets[0];
                if (current.link.hasAttribute('aria-current')) return;
                nav.querySelector('[aria-current]')?.removeAttribute('aria-current');
                current.link.setAttribute('aria-current', 'location');
                const bounds = nav.getBoundingClientRect();
                const active = current.link.getBoundingClientRect();
                if (active.top < bounds.top) nav.scrollTop += active.top - bounds.top;
                else if (active.bottom > bounds.bottom) nav.scrollTop += active.bottom - bounds.bottom;
            }
            window.addEventListener('scroll', update, { passive: true });
            window.addEventListener('resize', update);
            update();
        });
    })();
</script>
