<div role="status" aria-live="polite" aria-atomic="true" class="update-notice" @if (!session('status')) hidden @endif>
    @if (session('status') && !session('status_info'))<span class="material-symbols-outlined" aria-hidden="true">check_circle</span>@endif
    <span>{{ session('status') }}</span>
</div>
<x-loading-dialog id="update-loading" icon="save">Saving…</x-loading-dialog>
<script>
    (() => {
        const dialog = document.getElementById('update-loading');
        const notice = dialog.previousElementSibling;
        let timer;
        if (!notice.hidden) timer = setTimeout(() => notice.hidden = true, 1000);
        document.addEventListener('submit', event => {
            const label = event.target.dataset.updateMessage;
            if (!label || event.defaultPrevented) return;
            if (dialog.open) {
                event.preventDefault();
                return;
            }
            clearTimeout(timer);
            notice.hidden = true;
            dialog.querySelector('p').textContent = label;
            const symbol = dialog.querySelector('.mode-switch-symbol');
            symbol.textContent = event.target.dataset.updateIcon || 'save';
            symbol.classList.toggle('is-security', symbol.textContent === 'lock');
            dialog.showModal();
        });
        window.addEventListener('pageshow', event => {
            if (event.persisted) notice.hidden = true;
            if (dialog.open) dialog.close();
        });
    })();
</script>
