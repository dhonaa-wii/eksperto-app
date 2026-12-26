@props(['value' => '', 'inputClass' => 'auth-input'])
<div class="grid min-w-0 gap-2" id="work-history">
    <label for="experience-history" class="text-sm">List one experience per line, from oldest to latest.</label>
    <textarea id="experience-history" class="{{ $inputClass }}" name="experience" rows="4" maxlength="2000">{{ is_string($value) ? $value : '' }}</textarea>
    <button type="button" class="auth-link min-h-11 justify-self-start" hidden>Add another experience</button>
</div>
<script>
    (() => {
        const history = document.getElementById('work-history');
        const value = history.querySelector('textarea');
        const add = history.querySelector('button');
        const label = history.querySelector('label');
        const entries = [];

        function sync() {
            value.value = entries.map(input => input.value.trim()).filter(Boolean).join('\n');
            entries[0].setCustomValidity(value.value.length > value.maxLength
                ? 'Keep your combined work experience within 2,000 characters.' : '');
        }

        function addEntry(text) {
            const input = document.createElement('input');
            input.type = 'text';
            input.className = value.className;
            input.maxLength = value.maxLength;
            input.value = text;
            input.id = 'work-experience-' + (entries.length + 1);
            input.setAttribute('aria-label', 'Work experience ' + (entries.length + 1));
            input.addEventListener('input', sync);
            entries.push(input);
            add.before(input);
            return input;
        }

        value.value.split(/\r?\n/).forEach(addEntry);
        value.hidden = true;
        label.htmlFor = entries[0].id;
        label.textContent = 'Start with your oldest experience and add newer ones below.';
        add.hidden = false;
        add.addEventListener('click', () => addEntry('').focus());
        value.form.addEventListener('submit', sync);
    })();
</script>
