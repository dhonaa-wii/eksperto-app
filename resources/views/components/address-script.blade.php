<script>
    (() => {
        const form = document.querySelector('form[data-address-url]');
        if (!form.elements.region) return;
        const levels = ['region', 'area', 'city', 'barangay'];
        const feedback = document.getElementById('address-feedback');
        let activeRequest;

        async function refreshAddress(changed) {
            activeRequest?.abort();
            const request = new AbortController();
            activeRequest = request;
            const url = new URL(form.dataset.addressUrl);
            for (const level of levels) {
                const select = form.elements[level];
                if (levels.indexOf(level) <= levels.indexOf(changed)) {
                    if (select.value) url.searchParams.set(level, select.value);
                } else {
                    select.length = 1;
                    select.disabled = true;
                }
            }
            feedback.hidden = true;
            const save = form.querySelector('[type=submit]');
            save.disabled = true;
            form.setAttribute('data-address-loading', '');
            try {
                const response = await fetch(url, { signal: request.signal, headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error();
                const choices = await response.json();
                if (request.signal.aborted) return;
                for (const level of levels.slice(levels.indexOf(changed) + 1)) {
                    const select = form.elements[level];
                    const entries = Object.entries(choices[level]);
                    for (const [code, name] of entries) select.add(new Option(name, code));
                    select.disabled = entries.length === 0;
                    if (level === 'city') select.parentElement.hidden = select.disabled;
                }
                form.removeAttribute('data-address-loading');
                save.disabled = false;
            } catch (error) {
                if (request.signal.aborted) return;
                feedback.textContent = 'Address choices could not load. Select the address again to retry.';
                feedback.hidden = false;
            }
        }

        for (const level of levels.slice(0, -1)) {
            form.elements[level].addEventListener('change', () => refreshAddress(level));
        }
    })();
</script>
