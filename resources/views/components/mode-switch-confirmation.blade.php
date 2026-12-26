@if (session()->has('mode_switched'))
    <div id="mode-switch-confirmation" role="status"
        class="update-notice">
        <span class="material-symbols-outlined text-secondary" aria-hidden="true">check_circle</span>
        Switched to {{ session('mode_switched') }}
    </div>
    <script>
        window.addEventListener('pageshow', () => {
            setTimeout(() => document.getElementById('mode-switch-confirmation')?.remove(), 1000);
        }, { once: true });
    </script>
@endif
