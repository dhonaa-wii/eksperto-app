<script>
(() => {
    const form = document.getElementById('request-form');
    const steps = [...form.querySelectorAll('.request-step')];
    const progress = form.querySelector('.request-progress');
    const industry = form.querySelector('#request-industry');
    const groups = [...form.querySelectorAll('[data-task-group]')];
    const back = form.querySelector('[data-back]');
    const next = form.querySelector('[data-next]');
    const submit = form.querySelector('[type="submit"]');
    const taskError = form.querySelector('[data-task-error]');
    const image = form.elements.image;
    let current = Math.max(0, steps.findIndex(step => step.hasAttribute('data-invalid')));
    form.noValidate = true;
    progress.hidden = false;

    function tasks() {
        return [...form.querySelectorAll('[data-task-group] input:enabled:checked')].map(input => input.value);
    }

    function syncTasks() {
        for (const group of groups) {
            group.hidden = group.dataset.taskGroup !== industry.value;
            for (const input of group.querySelectorAll('input')) {
                input.disabled = group.hidden;
                if (group.hidden) input.checked = false;
            }
        }
        const active = groups.find(group => !group.hidden);
        if (active) active.querySelector('[data-task-label]').textContent = tasks().join(', ') || 'Select tasks';
        taskError.hidden = true;
    }

    function review() {
        const data = new FormData(form);
        const photo = image.files[0]?.name || (form.querySelector('.request-preview') && !data.has('remove_image') ? 'Current photo' : 'None');
        const values = [industry.selectedOptions[0]?.text, tasks().join(', '), data.get('location'),
            data.get('scheduled_at').replace('T', ' · '), new Intl.NumberFormat('en-PH', {style: 'currency', currency: 'PHP'}).format(data.get('price')),
            data.get('description') || 'None', photo];
        const list = form.querySelector('[data-review]');
        list.replaceChildren();
        values.forEach((value, index) => {
            const term = document.createElement('dt');
            const detail = document.createElement('dd');
            term.textContent = steps[index].dataset.label;
            detail.textContent = value;
            list.append(term, detail);
        });
    }

    function show(index, focus = true) {
        current = index;
        steps.forEach((step, i) => { step.hidden = i !== index; });
        progress.querySelector('span').textContent = 'Step ' + (index + 1) + ' of ' + steps.length + ' · ' + steps[index].dataset.label;
        progress.querySelector('progress').value = index + 1;
        back.hidden = index === 0;
        next.hidden = index === steps.length - 1;
        submit.hidden = !next.hidden;
        if (!submit.hidden) review();
        if (focus) steps[index].querySelector('h2').focus();
    }

    function valid(index) {
        if (index === 1 && !tasks().length) {
            show(index);
            taskError.hidden = false;
            const group = groups.find(group => !group.hidden);
            if (group) { group.open = true; group.querySelector('input').focus(); }
            return false;
        }
        const invalid = steps[index].querySelector(':invalid');
        if (!invalid) return true;
        show(index);
        invalid.reportValidity();
        return false;
    }

    industry.addEventListener('change', syncTasks);
    groups.forEach(group => group.addEventListener('change', syncTasks));
    image.addEventListener('change', () => image.setCustomValidity(image.files[0]?.size > 5 * 1024 * 1024 ? 'Choose an image of 5 MB or less.' : ''));
    const countDescription = () => { form.querySelector('[data-description-count]').textContent = form.elements.description.value.length; };
    form.elements.description.addEventListener('input', countDescription);
    back.addEventListener('click', () => show(current - 1));
    next.addEventListener('click', () => { if (valid(current)) show(current + 1); });
    form.addEventListener('submit', event => {
        if (current < steps.length - 1) {
            event.preventDefault();
            next.click();
            return;
        }
        if (!steps.every((step, index) => valid(index))) event.preventDefault();
        else submit.disabled = true;
    });
    window.addEventListener('pageshow', () => { submit.disabled = false; });
    syncTasks();
    countDescription();
    show(current, false);
})();
</script>
