@props(['destination'])

<x-loading-dialog id="mode-switch-loading" icon="swap_horiz">Switching to {{ $destination }}…</x-loading-dialog>
<script>
    (() => {
        const dialog = document.getElementById('mode-switch-loading');
        document.getElementById('mode-switch-form').addEventListener('submit', event => {
            if (dialog.open) {
                event.preventDefault();
                return;
            }
            dialog.showModal();
        });
        window.addEventListener('pageshow', () => {
            if (dialog.open) dialog.close();
        });
    })();
</script>
