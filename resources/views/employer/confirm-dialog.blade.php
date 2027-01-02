{{-- Asks before submitting any form marked data-confirm; the form's data-message is shown in the dialog. --}}
<dialog class="request-confirm" aria-labelledby="confirm-title">
    <form method="dialog">
        <span class="setup-question-icon material-symbols-outlined" aria-hidden="true">{{ $icon }}</span>
        <h2 id="confirm-title">{{ $heading }}</h2>
        <p data-confirm-message></p>
        <div class="request-confirm-actions">
            <button class="setup-back" value="cancel">Cancel</button>
            <button class="setup-next" value="confirm">{{ $confirm }} <span class="material-symbols-outlined" aria-hidden="true">{{ $icon }}</span></button>
        </div>
    </form>
</dialog>
<script>
(() => {
    const dialog = document.querySelector('.request-confirm');
    let pending;
    document.addEventListener('submit', event => {
        const form = event.target.closest('[data-confirm]');
        if (!form || form.dataset.confirmed) return;
        event.preventDefault();
        pending = form;
        dialog.querySelector('[data-confirm-message]').textContent = form.dataset.message;
        dialog.showModal();
    }, true);
    dialog.addEventListener('close', () => {
        if (dialog.returnValue === 'confirm' && pending) {
            pending.dataset.confirmed = '1';
            pending.requestSubmit();
        }
        pending = null;
    });
})();
</script>
