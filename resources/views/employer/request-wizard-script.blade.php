<script>
(() => {
    const form = document.getElementById('request-form');
    const steps = [...form.querySelectorAll('[data-step]')];
    const back = form.querySelector('[data-back]');
    const next = form.querySelector('[data-next]');
    const submit = form.querySelector('[data-submit]');
    const industry = form.elements.industry_id;
    const groups = [...form.querySelectorAll('[data-task-group]')];
    const taskEmpty = form.querySelector('[data-task-empty]');
    const taskError = form.querySelector('[data-task-error]');
    const otherTask = form.querySelector('[data-other-task]');
    const description = form.elements.description;
    const suggest = form.querySelector('[data-use-suggestion]');
    const workSetup = form.querySelector('[data-work-setup]');
    const address = form.querySelector('[data-address]');
    const addressFeedback = form.querySelector('[data-address-feedback]');
    const levels = ['region', 'area', 'city', 'barangay'];
    const levelSelect = level => form.querySelector(`[data-level="${level}"]`);
    const durationUnit = form.elements.duration_unit;
    const peso = new Intl.NumberFormat('en-PH', {style: 'currency', currency: 'PHP'});
    const startStep = steps.find(step => step.hasAttribute('data-invalid')) ?? steps.find(step => step.hasAttribute('data-start'));
    let current = Math.max(0, steps.indexOf(startStep));
    let suggested = '';
    form.noValidate = true;

    const tasks = () => [...form.querySelectorAll('[data-task-group] input:enabled:checked')];
    const value = name => form.querySelector(`[name="${name}"]:checked:not(:disabled)`)?.value ?? '';
    const choiceText = name => form.querySelector(`[name="${name}"]:checked:not(:disabled)`)?.closest('label').querySelector('[data-choice-label]').textContent.trim() ?? '';
    const selectText = select => select && !select.disabled && select.value ? select.selectedOptions[0].text : '';
    const isOnline = () => !workSetup.hidden && value('work_setup') === 'online';

    function suggestion() {
        const industryText = industry.selectedOptions[0]?.dataset.template || '';
        const chosen = tasks().filter(input => !('others' in input.dataset));
        if (!chosen.length) return '';
        const text = [...new Set(chosen.map(input => input.dataset.template || industryText).filter(Boolean))].join('\n');
        return text.length > 1000 ? industryText : text;
    }

    // Fills the description only while the employer has not typed their own text.
    function syncDescription(allowFill = true) {
        const text = suggestion();
        const untouched = description.value.trim() === '' || description.value === suggested;
        if (allowFill && untouched) {
            description.value = text;
            suggested = text;
        }
        suggest.hidden = !text || description.value === text;
        suggest.dataset.text = text;
        countDescription();
    }

    function countDescription() {
        form.querySelector('[data-description-count]').textContent = description.value.length;
    }

    function syncTasks() {
        for (const group of groups) {
            group.hidden = group.dataset.taskGroup !== industry.value;
            for (const input of group.querySelectorAll('input')) {
                input.disabled = group.hidden;
                if (group.hidden) input.checked = false;
            }
        }
        taskEmpty.hidden = Boolean(industry.value);
        const others = tasks().some(input => 'others' in input.dataset);
        otherTask.hidden = !others;
        otherTask.querySelector('input').disabled = !others;
        otherTask.querySelector('input').required = others;
        if (tasks().length) taskError.hidden = true;
        syncSetup();
    }

    function syncSetup() {
        const chosen = tasks();
        const canBeOnline = chosen.length > 0 && chosen.every(input => input.dataset.online === '1');
        workSetup.hidden = !canBeOnline;
        workSetup.querySelectorAll('input').forEach(input => { input.disabled = !canBeOnline; });
        const online = isOnline();
        address.hidden = online;
        for (const field of address.querySelectorAll('select, input')) {
            field.disabled = online || (field.tagName === 'SELECT' && field.options.length <= 1);
        }
    }

    let addressRequest;
    async function refreshAddress(changed) {
        addressRequest?.abort();
        const request = new AbortController();
        addressRequest = request;
        const url = new URL(form.dataset.addressUrl, location.href);
        for (const level of levels) {
            const select = levelSelect(level);
            if (levels.indexOf(level) <= levels.indexOf(changed)) {
                if (select.value) url.searchParams.set(level, select.value);
            } else {
                select.length = 1;
                select.disabled = true;
            }
        }
        addressFeedback.hidden = true;
        try {
            const response = await fetch(url, {signal: request.signal, headers: {Accept: 'application/json'}});
            if (!response.ok) throw new Error();
            const choices = await response.json();
            if (request.signal.aborted) return;
            for (const level of levels.slice(levels.indexOf(changed) + 1)) {
                const select = levelSelect(level);
                const entries = Object.entries(choices[level]);
                for (const [code, name] of entries) select.add(new Option(name, code));
                select.disabled = entries.length === 0;
                if (level === 'city') select.closest('.request-field').hidden = select.disabled;
            }
        } catch (error) {
            if (request.signal.aborted) return;
            addressFeedback.textContent = 'Address choices could not load. Select the address again to retry.';
            addressFeedback.hidden = false;
        }
    }

    function applyPinAddress({ codes, choices }) {
        addressRequest?.abort();
        addressFeedback.hidden = true;
        for (const level of levels) {
            const select = levelSelect(level);
            select.length = 1;
            for (const [code, name] of Object.entries(choices[level])) select.add(new Option(name, code));
            select.value = codes[level] ?? '';
            select.disabled = select.options.length <= 1;
            if (level === 'city') select.closest('.request-field').hidden = select.disabled;
        }
        form.elements.street.value = '';
    }

    function syncDuration() {
        const pay = value('pay_type');
        const unit = durationUnit.value;
        form.elements.duration_value.max = durationUnit.selectedOptions[0].dataset.max;
        const mismatch = pay === 'hourly' && unit !== 'hours' ? 'Hourly pay needs a duration in hours. Change the duration in step 3.'
            : pay === 'daily' && unit !== 'days' ? 'Daily pay needs a duration in days. Change the duration in step 3.' : '';
        // Flagged on both steps: the duration is chosen in step 3, the pay type in step 4.
        durationUnit.setCustomValidity(mismatch);
        form.querySelectorAll('[name="pay_type"]').forEach(input => input.setCustomValidity(mismatch));
        const unitLabel = form.querySelector(`[name="pay_type"][value="${pay}"]`)?.dataset.unit;
        form.querySelector('[data-pay-unit]').textContent = unitLabel ? `· ${unitLabel}` : '';
        syncTotal();
    }

    function syncTotal() {
        const pay = Number(form.elements.price.value);
        const workers = Number(form.elements.workers_needed.value);
        const duration = Number(form.elements.duration_value.value);
        const fixed = value('pay_type') === 'fixed';
        const total = pay * workers * (fixed ? 1 : duration);
        form.querySelector('[data-total]').textContent = pay > 0 && workers > 0 && (fixed || duration > 0) ? peso.format(total) : '—';
        form.querySelector('[data-total-formula]').textContent = fixed ? 'Pay × workers. For reference only.' : `Pay × ${durationUnit.value} × workers. For reference only.`;
    }

    const skillList = form.querySelector('[data-skill-list]');
    const skillInput = form.querySelector('#request-skill-input');
    const skillHint = form.querySelector('[data-skill-hint]');
    const skillNames = () => [...skillList.querySelectorAll('input')].map(input => input.value);
    function addSkill() {
        const name = skillInput.value.trim().replace(/\s+/g, ' ');
        const problem = name.length < 2 ? 'A skill needs at least 2 characters.'
            : skillNames().some(skill => skill.toLowerCase() === name.toLowerCase()) ? 'That skill is already added.'
            : skillNames().length >= 8 ? 'You can add up to 8 skills.' : '';
        skillHint.textContent = problem || 'Add up to 8 skills, 2 to 50 characters each.';
        skillInput.setAttribute('aria-invalid', problem ? 'true' : 'false');
        if (problem) return;
        appendSkill(name);
        skillInput.value = '';
    }

    function appendSkill(name) {
        const item = document.createElement('li');
        const label = document.createElement('span');
        const hidden = Object.assign(document.createElement('input'), {type: 'hidden', name: 'skills[]', value: name});
        const remove = Object.assign(document.createElement('button'), {type: 'button'});
        label.textContent = name;
        remove.dataset.removeSkill = '';
        remove.setAttribute('aria-label', 'Remove ' + name);
        remove.innerHTML = '<span class="material-symbols-outlined" aria-hidden="true">close</span>';
        item.append(label, hidden, remove);
        skillList.append(item);
    }

    const upload = form.querySelector('[data-upload]');
    const imageInput = form.elements.image;
    const removeImage = form.elements.remove_image;
    const removePhoto = form.querySelector('[data-upload-remove]');
    let previewUrl = '';
    function syncPhoto() {
        const file = imageInput.files[0];
        const problem = !file ? '' : !imageInput.accept.split(',').includes(file.type) ? 'Choose a JPG, PNG, or WebP image.'
            : file.size > 5 * 1024 * 1024 ? 'Choose an image of 5 MB or less.' : '';
        const removed = Boolean(upload.dataset.current && removeImage.checked);
        const current = !file && !removed ? upload.dataset.current : '';
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = file && !problem ? URL.createObjectURL(file) : '';
        const source = previewUrl || current || '';
        const image = upload.querySelector('[data-upload-image]');
        if (source) image.src = source;
        else image.removeAttribute('src');
        image.hidden = !source;
        upload.querySelector('[data-upload-icon]').hidden = Boolean(source);
        upload.querySelector('[data-upload-title]').textContent = file ? file.name
            : current ? 'Current photo' : removed ? 'The current photo will be removed' : 'Show workers what the job looks like';
        upload.querySelector('[data-upload-action]').textContent = file || current ? 'Replace photo' : 'Choose photo';
        imageInput.setCustomValidity(problem);
        if (file || current) imageInput.setAttribute('aria-invalid', String(Boolean(problem)));
        const error = form.querySelector('[data-upload-error]');
        error.textContent = problem;
        error.hidden = !problem;
        removePhoto.hidden = !file && !upload.dataset.current;
        removePhoto.classList.toggle('is-danger', Boolean(file || current));
        removePhoto.firstElementChild.textContent = file || current ? 'delete' : 'undo';
        removePhoto.lastElementChild.textContent = file || current ? 'Remove photo' : 'Keep current photo';
    }

    function review() {
        const photo = form.elements.image.files[0]?.name
            || (upload.dataset.current && !removeImage.checked ? 'Current photo' : 'None');
        const taskNames = tasks().map(input => input.closest('label').querySelector('[data-choice-label]').textContent.trim());
        const other = form.elements.other_task;
        const place = isOnline() ? 'Online' : [...levels].reverse().map(level => selectText(levelSelect(level))).filter(Boolean).join(', ');
        const groupsData = [
            ['Title', form.elements.title.value], ['Industry', selectText(industry)],
            ['Tasks', taskNames.map(name => name === 'Others' && other.value ? `Others: ${other.value}` : name).join(', ')],
        ];
        const sections = {
            job: groupsData,
            details: [['Description', description.value || 'None'], ['Skills', skillNames().join(', ') || 'None'],
                ['Experience', choiceText('experience_level')], ['Photo', photo]],
            place: [['Work setup', isOnline() ? 'Online' : 'On-site'], ...(isOnline() ? [] : [['Address', place], ['Street and landmark', form.elements.street.value || 'None'],
                ['Map pin', form.elements.latitude.value ? 'Added' : 'None, only the barangay is shown']]),
                ['Start', [form.elements.start_date.value, form.elements.start_time.value].filter(Boolean).join(' · ') + ' (Philippine time)'],
                ['Duration', form.elements.duration_value.value ? `${form.elements.duration_value.value} ${durationUnit.value}` : '']],
            pay: [['Workers needed', form.elements.workers_needed.value], ['Pay type', choiceText('pay_type')],
                ['Pay for each worker', form.elements.price.value ? peso.format(form.elements.price.value) : ''],
                ['Tools and materials', choiceText('materials')],
                ['Meals', form.querySelector('[type=checkbox][name="provides_meals"]').checked ? 'Provided' : 'Not provided'],
                ['Transportation', form.querySelector('[type=checkbox][name="provides_transport"]').checked ? 'Provided' : 'Not provided'],
                ['Estimated total', form.querySelector('[data-total]').textContent]],
        };
        const container = form.querySelector('[data-review]');
        container.replaceChildren();
        steps.slice(0, -1).forEach((step, index) => {
            const group = document.createElement('section');
            group.className = 'request-review-group';
            const head = document.createElement('div');
            head.className = 'request-review-head';
            const title = document.createElement('h3');
            title.innerHTML = `<span class="material-symbols-outlined" aria-hidden="true"></span>`;
            title.firstChild.textContent = step.querySelector('.setup-question-icon').textContent;
            title.append(step.dataset.label);
            const edit = document.createElement('button');
            edit.type = 'button';
            edit.className = 'request-link';
            edit.innerHTML = '<span class="material-symbols-outlined" aria-hidden="true">edit</span>Edit';
            edit.setAttribute('aria-label', 'Edit ' + step.dataset.label);
            edit.addEventListener('click', () => show(index));
            head.append(title, edit);
            const list = document.createElement('dl');
            for (const [term, detail] of sections[step.dataset.step]) {
                const dt = document.createElement('dt');
                const dd = document.createElement('dd');
                dt.textContent = term;
                dd.textContent = detail || '—';
                list.append(dt, dd);
            }
            group.append(head, list);
            container.append(group);
        });
    }

    function show(index, focus = true) {
        current = index;
        steps.forEach((step, i) => { step.hidden = i !== index; });
        back.hidden = index === 0;
        next.hidden = index === steps.length - 1;
        submit.hidden = !next.hidden;
        if (!submit.hidden) review();
        if (focus) steps[index].querySelector('h2').focus();
    }

    function valid(index) {
        const step = steps[index];
        if (step.dataset.step === 'job' && !tasks().length && industry.value) {
            show(index);
            taskError.hidden = false;
            groups.find(group => !group.hidden)?.querySelector('input')?.focus();
            return false;
        }
        // Steps other than the current one are hidden, so only hidden parts inside the step mean "not asked".
        const invalid = [...step.querySelectorAll('input, select, textarea')].find(field => {
            const hiddenPart = field.closest('[hidden]');
            return !field.disabled && (!hiddenPart || hiddenPart === step) && !field.checkValidity();
        });
        if (!invalid) return true;
        show(index);
        invalid.reportValidity();
        return false;
    }

    industry.addEventListener('change', () => { syncTasks(); syncDescription(); });
    groups.forEach(group => group.addEventListener('change', () => { syncTasks(); syncDescription(); }));
    workSetup.addEventListener('change', syncSetup);
    form.addEventListener('pin-address', event => applyPinAddress(event.detail));
    description.addEventListener('input', () => { syncDescription(false); });
    suggest.addEventListener('click', () => {
        description.value = suggest.dataset.text;
        suggested = description.value;
        syncDescription(false);
        description.focus();
    });
    for (const level of levels.slice(0, -1)) levelSelect(level).addEventListener('change', () => refreshAddress(level));
    form.querySelector('[data-add-skill]').addEventListener('click', addSkill);
    skillInput.addEventListener('keydown', event => {
        if (event.key === 'Enter') {
            event.preventDefault();
            addSkill();
        }
    });
    skillList.addEventListener('click', event => {
        const remove = event.target.closest('[data-remove-skill]');
        if (!remove) return;
        remove.closest('li').remove();
        skillInput.focus();
    });
    form.addEventListener('change', event => {
        if (['pay_type', 'duration_unit'].includes(event.target.name)) syncDuration();
    });
    for (const name of ['price', 'workers_needed', 'duration_value']) form.elements[name].addEventListener('input', syncTotal);
    imageInput.addEventListener('change', syncPhoto);
    removePhoto.addEventListener('click', () => {
        if (imageInput.files.length) imageInput.value = '';
        else removeImage.checked = !removeImage.checked;
        syncPhoto();
        if (removePhoto.hidden) imageInput.focus();
    });
    for (const type of ['dragenter', 'dragleave', 'drop']) {
        imageInput.addEventListener(type, () => upload.classList.toggle('is-dragging', type === 'dragenter'));
    }
    back.addEventListener('click', () => show(current - 1));
    next.addEventListener('click', () => { if (valid(current)) show(current + 1); });
    const saveDraft = form.querySelector('[data-save-draft]');
    form.dataset.publishMessage = form.dataset.updateMessage;
    form.dataset.publishIcon = form.dataset.updateIcon;
    form.addEventListener('submit', event => {
        if (saveDraft && event.submitter === saveDraft) {
            const title = form.elements.title;
            if (!title.checkValidity()) {
                event.preventDefault();
                show(0);
                title.reportValidity();
                return;
            }
            form.dataset.updateMessage = 'Saving draft…';
            form.dataset.updateIcon = 'draft';
            return;
        }
        if (current < steps.length - 1) {
            event.preventDefault();
            next.click();
            return;
        }
        const firstInvalid = steps.findIndex((step, index) => !valid(index));
        if (firstInvalid !== -1) event.preventDefault();
        else submit.disabled = true;
    });
    window.addEventListener('pageshow', () => {
        submit.disabled = false;
        form.dataset.updateMessage = form.dataset.publishMessage;
        form.dataset.updateIcon = form.dataset.publishIcon;
        syncPhoto();
    });

    // Keeps unsaved input across a page reload, in this tab only. A normal visit starts from the server's values.
    const stateKey = () => `job-form:${form.dataset.user}:${location.pathname}`;
    const reloaded = performance.getEntriesByType('navigation')[0]?.type === 'reload';
    const savedFields = () => [...form.elements].filter(field => field.name && !['hidden', 'file', 'submit', 'button'].includes(field.type));
    const isChoice = field => ['checkbox', 'radio'].includes(field.type);
    const fieldKey = field => isChoice(field) ? `${field.name}=${field.value}` : field.name;
    let changed = false;
    let photoKey = null;

    function readState() {
        try {
            return JSON.parse(sessionStorage.getItem(stateKey()));
        } catch {
            return null;
        }
    }

    function clearState() {
        changed = false;
        try {
            sessionStorage.removeItem(stateKey());
        } catch {}
    }

    function saveState() {
        if (!changed) return;
        const fields = {};
        for (const field of savedFields()) fields[fieldKey(field)] = isChoice(field) ? field.checked : field.value;
        const addressOptions = levels.map(level => [...levelSelect(level).options].map(option => [option.text, option.value]));
        try {
            sessionStorage.setItem(stateKey(), JSON.stringify({
                fields, addressOptions, skills: skillNames(), skillInput: skillInput.value, suggested, step: current, photoKey,
            }));
        } catch {}
    }

    function restoreState(state) {
        levels.forEach((level, index) => {
            const select = levelSelect(level);
            select.replaceChildren(...state.addressOptions[index].map(([text, value]) => new Option(text, value)));
            if (level === 'city') select.closest('.request-field').hidden = select.options.length <= 1;
        });
        for (const field of savedFields()) {
            const saved = state.fields[fieldKey(field)];
            if (saved !== undefined) field[isChoice(field) ? 'checked' : 'value'] = saved;
        }
        skillList.replaceChildren();
        state.skills.forEach(appendSkill);
        skillInput.value = state.skillInput;
        suggested = state.suggested;
        current = state.step;
        photoKey = state.photoKey;
        changed = true;
    }

    // Photos are too large for sessionStorage. Each is keyed by its save time, so ones left behind expire after a day.
    function photoStore(action) {
        return new Promise((resolve, reject) => {
            const open = indexedDB.open('job-form-photos', 1);
            open.onupgradeneeded = () => open.result.createObjectStore('photos');
            open.onerror = () => reject(open.error);
            open.onsuccess = () => {
                const transaction = open.result.transaction('photos', 'readwrite');
                const request = action(transaction.objectStore('photos'));
                transaction.oncomplete = () => { open.result.close(); resolve(request.result); };
                transaction.onabort = () => { open.result.close(); reject(transaction.error); };
            };
        });
    }

    function forgetPhoto(key) {
        if (key) photoStore(store => store.delete(key)).catch(() => {});
    }

    function rememberPhoto() {
        forgetPhoto(photoKey);
        photoKey = null;
        const file = imageInput.files[0];
        if (!file || !imageInput.validity.valid) return;
        const key = photoKey = Date.now();
        photoStore(store => store.put(file, key)).catch(() => {});
    }

    async function restorePhoto() {
        const key = photoKey;
        const file = await photoStore(store => store.get(key));
        if (!file || photoKey !== key || imageInput.files.length) return;
        const transfer = new DataTransfer();
        transfer.items.add(file);
        imageInput.files = transfer.files;
        syncPhoto();
        if (current === steps.length - 1) review();
    }

    const savedState = readState();
    if (reloaded && savedState) restoreState(savedState);
    else {
        forgetPhoto(savedState?.photoKey);
        clearState();
        changed = Boolean(form.querySelector('[data-invalid]'));
    }
    photoStore(store => store.delete(IDBKeyRange.upperBound(Date.now() - 24 * 60 * 60 * 1000))).catch(() => {});
    if (photoKey) restorePhoto().catch(() => {});
    for (const type of ['input', 'change', 'click']) form.addEventListener(type, () => { changed = true; });
    imageInput.addEventListener('change', rememberPhoto);
    removePhoto.addEventListener('click', rememberPhoto);
    form.addEventListener('submit', event => {
        if (event.defaultPrevented) return;
        forgetPhoto(photoKey);
        photoKey = null;
        clearState();
    });
    window.addEventListener('pagehide', () => { saveState(); leaveDraft(); });

    // Auto save, for new posts and drafts only. Changes to a published post are saved only by its button.
    const saveStatus = form.querySelector('[data-save-status]');
    let hasDraft = Boolean(form.elements._method);
    let savedText = null;
    let saving = null;
    let saveTimer = 0;
    let stopped = !saveDraft;
    let refusedPhoto = null;

    // Leaves out values the server would refuse, so one unfinished field does not block the rest.
    function draftData() {
        const data = new FormData(form);
        let skipped = false;
        const drop = name => { data.delete(name); skipped = true; };
        for (const name of ['image', 'remove_image']) data.delete(name);
        for (const field of form.elements) {
            const {valid, customError, valueMissing} = field.validity ?? {valid: true};
            if (field.name && field.type !== 'file' && !valid && !customError && !valueMissing) drop(field.name);
        }
        if (Boolean(data.get('start_date')) !== Boolean(data.get('start_time'))) ['start_date', 'start_time'].forEach(drop);
        const text = JSON.stringify([...data].filter(([name]) => !['_token', '_method'].includes(name)));
        data.set('action', 'draft');
        const file = imageInput.files[0];
        const photo = file && imageInput.validity.valid && file !== refusedPhoto ? file : null;
        return {data, text, photo, skipped};
    }

    const hasTitle = () => form.elements.title.value.trim().length >= 5 && form.elements.title.checkValidity();
    const needsSave = draft => hasTitle() && (draft.text !== savedText || Boolean(draft.photo));

    // A submit button named action hides form.action, so use the attribute.
    function sendDraft(data, options) {
        return fetch(form.getAttribute('action'), {method: 'POST', body: data, headers: {Accept: 'application/json'}, ...options});
    }

    function scheduleSave(delay = 2000) {
        clearTimeout(saveTimer);
        if (!stopped) saveTimer = setTimeout(autoSave, delay);
    }

    async function autoSave() {
        clearTimeout(saveTimer);
        if (stopped || saving) return;
        const draft = draftData();
        if (!needsSave(draft)) return;
        if (draft.photo) draft.data.set('image', draft.photo);
        saveStatus.textContent = 'Saving…';
        saving = saveDraftNow(draft);
        const retry = await saving;
        saving = null;
        if (retry !== null) scheduleSave(retry);
    }

    // Returns the delay before the next save, or null to wait for the next change.
    async function saveDraftNow({data, text, photo, skipped}) {
        let response;
        let result;
        try {
            response = await sendDraft(data, {signal: AbortSignal.timeout(30000)});
            result = await response.json();
        } catch {
            saveStatus.textContent = 'Draft not saved. Trying again…';
            return 10000;
        }
        if (response.status === 422) {
            saveStatus.textContent = 'Draft not saved. ' + Object.values(result.errors)[0][0];
            if (!photo || !result.errors.image) return null;
            refusedPhoto = photo;
            return 0;
        }
        if ([401, 403, 404, 419].includes(response.status)) {
            stopped = true;
            saveStatus.textContent = 'Auto save stopped. Reload the page to continue.';
            return null;
        }
        if (!response.ok) {
            saveStatus.textContent = 'Draft not saved. Trying again…';
            return 10000;
        }
        savedText = text;
        if (!hasDraft) useDraft(result);
        if (photo) usePhoto(photo, result.image_url);
        saveStatus.textContent = skipped ? 'Draft saved without the unfinished fields.' : 'Draft saved.';
        return needsSave(draftData()) ? 2000 : null;
    }

    // From the first save on, this page edits that draft, so a reload or a submit never makes a second one.
    function useDraft(result) {
        hasDraft = true;
        try {
            sessionStorage.removeItem(stateKey());
        } catch {}
        form.setAttribute('action', result.update_url);
        form.prepend(Object.assign(document.createElement('input'), {type: 'hidden', name: '_method', value: 'PATCH'}));
        history.replaceState(history.state, '', result.edit_url);
    }

    function usePhoto(photo, url) {
        upload.dataset.current = `${url}?v=${Date.now()}`;
        if (imageInput.files[0] !== photo) return;
        imageInput.value = '';
        removeImage.checked = false;
        rememberPhoto();
        syncPhoto();
        if (current === steps.length - 1) review();
    }

    // Only updates an existing draft: a reload also ends here, and creating one now could make a duplicate.
    function leaveDraft() {
        if (stopped || saving || !hasDraft) return;
        const draft = draftData();
        if (hasTitle() && draft.text !== savedText) sendDraft(draft.data, {keepalive: true}).catch(() => {});
    }

    form.addEventListener('submit', async event => {
        if (!saving) return;
        event.preventDefault();
        event.stopImmediatePropagation();
        const {submitter} = event;
        await saving;
        saving = null;
        form.requestSubmit(submitter);
    }, true);
    form.addEventListener('submit', event => {
        if (event.defaultPrevented) return;
        clearTimeout(saveTimer);
        stopped = true;
    });
    window.addEventListener('pageshow', event => {
        if (event.persisted) stopped = !saveDraft;
    });
    for (const type of ['input', 'change', 'click']) form.addEventListener(type, () => scheduleSave());
    form.elements.title.addEventListener('change', () => { if (!hasDraft) autoSave(); });

    syncTasks();
    syncDescription(false);
    syncDuration();
    syncPhoto();
    show(current, false);
    const startDate = form.elements.start_date;
    if (location.hash === '#request-date' && !startDate.closest('[data-step]').hidden) {
        startDate.focus({preventScroll: true});
        startDate.scrollIntoView({block: 'center'});
    }
    if (changed) scheduleSave();
    else savedText = draftData().text;
})();
</script>
