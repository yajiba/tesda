(() => {
    const form = document.querySelector('#registration form');
    const find = selector => form.querySelector(selector);
    const all = selector => [...form.querySelectorAll(selector)];
    const input = name => form.elements.namedItem(name);
    const field = key => find('[data-field="' + key + '"]');
    const steps = all('[data-step]');
    const editing = !!input('id');
    const completed = new Set();
    const message = find('#reg-message');
    const next = find('[data-next]');
    const save = find('[type=submit]');
    const back = find('[data-back]');
    let current = 1, busy = false, dirty = false, revision = 0;

    function node(tag, text) {
        const element = document.createElement(tag);
        element.textContent = text;
        return element;
    }

    function renderSteps() {
        all('[data-go]').forEach((button, index) => {
            const number = index + 1;
            const invalid = !!steps[index].querySelector('.has-error');
            const done = completed.has(number) && !invalid;
            button.disabled = busy || (!editing && number > current && !steps.slice(0, index).every((_, i) => completed.has(i + 1)));
            button.classList.toggle('invalid', invalid);
            button.classList.toggle('done', done);
            button.setAttribute('aria-current', number === current ? 'step' : 'false');
            button.firstElementChild.textContent = invalid ? '!' : done ? '✓' : number;
            button.setAttribute('aria-label', 'Step ' + number + ', ' + button.lastChild.textContent +
                (invalid ? ', contains errors' : done ? ', validated' : ''));
        });
        find('progress').value = current;
        find('#reg-position').textContent = 'Step ' + current + ' of 5';
        back.hidden = current === 1;
        next.hidden = current === 5;
        save.hidden = !editing && current !== 5;
    }

    function show(number, focus = true) {
        current = number;
        steps.forEach((step, index) => step.hidden = index !== number - 1);
        if (number === 5) review();
        renderSteps();
        if (focus) steps[number - 1].querySelector('h2').focus();
    }

    function error(box, text = '') {
        if (!box) {
            message.textContent = text;
            return;
        }
        box.classList.toggle('has-error', !!text);
        box.querySelector('.reg-error').textContent = text;
        box.querySelectorAll('input,textarea,select').forEach(el => el.setAttribute('aria-invalid', String(!!text)));
        if (text) {
            box.hidden = false;
            completed.delete(Number(box.closest('[data-step]').dataset.step));
        }
    }

    function focusError() {
        const first = find('.has-error');
        if (first) {
            show(Number(first.closest('[data-step]').dataset.step), false);
            const target = first.querySelector('[data-upload], .select2-search__field') || first.querySelector('input,select,textarea');
            target.focus();
            first.scrollIntoView({block: 'center'});
        } else {
            message.focus();
        }
    }

    function updateLists() {
        all('fieldset').forEach(group => {
            const checked = [...group.querySelectorAll(':checked')].map(el => el.value);
            group.querySelector('.reg-count').textContent = checked.length +
                (group.closest('[data-field]').dataset.field === 'classifications' ? ' selected' : ' received');
            group.closest('.reg-section').querySelectorAll('[data-condition]').forEach(box => {
                box.hidden = !checked.includes(box.dataset.condition) && !box.querySelector('input').value;
            });
        });
    }

    function changed(target) {
        dirty = true;
        revision++;
        const box = target.closest('[data-field]');
        if (box) error(box);
        completed.delete(Number(target.closest('[data-step]')?.dataset.step));
        if (target.type === 'checkbox') updateLists();
        renderSteps();
        if (current === 5) review();
    }
    form.addEventListener('input', e => changed(e.target));
    form.addEventListener('change', e => changed(e.target));

    // Keep the original saved option usable when a location service is unavailable.
    const locations = new Map();
    async function populate(select, path) {
        select.dataset.path = path;
        if (!locations.has(path)) {
            locations.set(path, fetch('https://psgc.gitlab.io/api/' + path + '/')
                .then(response => {
                    if (!response.ok) throw new Error();
                    return response.json();
                }).catch(() => {
                    locations.delete(path);
                    throw new Error();
                }));
        }
        try {
            const rows = await locations.get(path);
            if (select.dataset.path !== path) return;
            const previous = select.value;
            const saved = select.selectedOptions[0];
            select.replaceChildren(new Option('Select an option', ''));
            rows.sort((a,b) => a.name.localeCompare(b.name)).forEach(row => select.add(new Option(row.name, row.code)));
            if (previous) {
                select.value = previous;
                if (!select.value && saved) select.add(saved);
                select.value = previous;
            }
            if (current === 5) review();
        } catch {
            if (select.dataset.path === path && !select.value) {
                error(select.closest('[data-field]'), 'Locations unavailable. Focus this field to retry.');
                renderSteps();
                select.onfocus = () => {
                    select.onfocus = null;
                    error(select.closest('[data-field]'));
                    populate(select, path);
                };
            }
        }
    }

    function cascade(prefix) {
        const region = input(prefix + 'region');
        const province = input(prefix + 'province');
        const city = input(prefix + 'city');
        const barangay = prefix ? null : input('barangay');
        const levels = [region, province, city, barangay].filter(Boolean);
        function load(index) {
            const ncr = region.value === '130000000';
            province.disabled = ncr;
            province.required = !ncr;
            province.closest('[data-field]').querySelector('.reg-required').hidden = ncr;
            if (ncr) province.replaceChildren(new Option('Not applicable', ''));
            if (index === 0) populate(region, 'regions');
            if (index <= 1 && region.value && !ncr) populate(province, 'regions/' + region.value + '/provinces');
            if (index <= 2 && (province.value || ncr)) {
                populate(city, (ncr ? 'regions/' + region.value : 'provinces/' + province.value) + '/cities-municipalities');
            }
            if (barangay && city.value) populate(barangay, 'cities-municipalities/' + city.value + '/barangays');
        }
        levels.forEach((el, index) => {
            if (el.value && !prefix) el.selectedOptions[0].textContent = el.dataset.saved || el.value;
            el.addEventListener('change', () => {
                levels.slice(index + 1).forEach(child => {
                    child.dataset.path = '';
                    child.onfocus = null;
                    child.replaceChildren(new Option('Select an option', ''));
                    error(child.closest('[data-field]'));
                });
                if (index < levels.length - 1) load(index + 1);
            });
        });
        load(0);
    }

    const photo = input('photo');
    const preview = find('.reg-photo img');
    const upload = find('[data-upload]');
    const remove = find('[data-remove]');
    const original = preview.src;
    function setPreview(src) {
        if (preview.src.startsWith('blob:')) URL.revokeObjectURL(preview.src);
        preview.src = src;
        remove.hidden = preview.src === preview.dataset.default;
        upload.textContent = remove.hidden ? 'Upload photo' : 'Replace photo';
    }
    upload.onclick = () => photo.click();
    photo.addEventListener('change', () => {
        const file = photo.files[0];
        if (!file) return;
        if (!['image/jpeg', 'image/png'].includes(file.type) || file.size > 2097152) {
            photo.value = '';
            setPreview(input('remove_photo').value === '1' ? preview.dataset.default : original);
            error(field('photo'), 'Choose a JPG or PNG no larger than 2 MB.');
            renderSteps();
            return;
        }
        input('remove_photo').value = '0';
        setPreview(URL.createObjectURL(file));
    });
    remove.onclick = () => {
        photo.value = '';
        input('remove_photo').value = '1';
        setPreview(preview.dataset.default);
        changed(photo);
    };

    const subjects = find('#reg-credited_subjects');
    const existing = new Set(all('[data-existing]').map(row => row.dataset.existing));
    $(subjects).select2({
        width: '100%', placeholder: 'Search for subjects',
        ajax: {
            url: form.dataset.subjects, delay: 300, dataType: 'json',
            data: params => ({q: params.term || ''}),
            processResults: rows => ({results: rows.filter(row => !existing.has(String(row.id)))
                .map(row => ({id: row.id, text: row.subj_code + ' · ' + row.subj_description}))})
        }
    }).on('change', () => {
        const selected = [...subjects.selectedOptions];
        const grades = find('#reg-grades');
        all('[data-grade]').forEach(label => {
            if (!selected.some(option => option.value === label.dataset.grade)) label.remove();
        });
        selected.forEach(option => {
            const key = 'grades[' + option.value + ']';
            if (input(key)) return;
            const label = node('label', option.text + ' · Grade (1–5)');
            label.dataset.grade = option.value;
            label.dataset.field = 'grades.' + option.value;
            const grade = document.createElement('input');
            Object.assign(grade, {name:key, type:'number', min:1, max:5, required:true, value:3});
            const warning = node('span', '');
            warning.className = 'reg-error';
            warning.id = 'grade-error-' + option.value;
            grade.setAttribute('aria-describedby', warning.id);
            label.append(grade, warning);
            grades.append(label);
        });
        find('#reg-credit-details').hidden = !selected.length;
        changed(subjects);
    });
    find('.select2-search__field').setAttribute('aria-label', 'Search credited subjects');

    function review() {
        const panel = find('#reg-review');
        panel.replaceChildren();
        all('[data-summary]').forEach(section => {
            const row = node('div', '');
            const title = node('h4', section.dataset.summary);
            const edit = node('button', 'Edit');
            edit.type = 'button';
            edit.setAttribute('aria-label', 'Edit ' + section.dataset.summary);
            edit.onclick = () => {
                show(Number(section.closest('[data-step]').dataset.step), false);
                section.scrollIntoView({block:'center'});
                section.querySelector('input,textarea,.select2-search__field,select:not(.select2-hidden-accessible)')?.focus({preventScroll:true});
            };
            title.append(edit);
            row.append(title);
            section.querySelectorAll('[data-existing]').forEach(line => row.append(node('p', line.textContent)));
            section.querySelectorAll('[data-field]').forEach(box => {
                if (box.hidden || box.closest('#reg-credit-details[hidden]')) return;
                const control = box.querySelector('input,textarea,select');
                let value = control.value;
                if (control.type === 'checkbox') {
                    value = [...box.querySelectorAll(':checked')].map(el => el.parentElement.textContent.trim()).join(', ');
                } else if (control.tagName === 'SELECT') {
                    value = [...control.selectedOptions].filter(o => o.value).map(o =>
                        o.text + (control === subjects ? ' · Grade ' + input('grades[' + o.value + ']').value : '')).join(', ');
                } else if (control.name === 'mobile') value = '+63 ' + value;
                const detail = node('p', '');
                detail.append(node('strong', box.dataset.label + ' '), document.createTextNode(value || '—'));
                row.append(detail);
            });
            panel.append(row);
        });
    }

    async function submit(final) {
        if (busy) return;
        message.textContent = '';
        const scope = final ? form : steps[current - 1];
        scope.querySelectorAll('.has-error').forEach(box => error(box));
        const data = new FormData(form);
        ['barangay','city','province','region'].forEach(key => {
            const el = input(key);
            const name = el.value && !el.disabled ? el.selectedOptions[0].text : '';
            data.set('add_' + key, name);
        });
        if (!final) {
            for (const key of [...data.keys()]) {
                const el = input(key);
                if (key !== '_token' && key !== 'id' && !(current === 2 && key.startsWith('add_')) &&
                    !(el && scope.contains(el.nodeType ? el : el[0]))) data.delete(key);
            }
        }
        const button = final ? save : next;
        const label = button.textContent;
        const version = revision;
        let leaving = false;
        busy = true;
        save.disabled = next.disabled = back.disabled = true;
        button.textContent = final ? 'Saving…' : 'Checking…';
        form.setAttribute('aria-busy', 'true');
        find('.reg-body').inert = true;
        renderSteps();
        try {
            const response = await fetch(final ? form.action : form.dataset.validate + '/' + current, {
                method:'POST', headers:{Accept:'application/json'}, body:data
            });
            if (response.status === 422) {
                const result = await response.json();
                if (!result.errors) throw new Error();
                for (const [name, errors] of Object.entries(result.errors)) {
                    const key = name.split('.')[0];
                    const target = key === 'grades' ? 'credited_subjects' : key === 'full_address' ? 'street' : key.replace(/^add_/, '');
                    error(field(name) || field(target), errors[0]);
                }
                find('.reg-body').inert = false;
                focusError();
            } else if (!response.ok || response.redirected) {
                throw new Error();
            } else if (final) {
                const result = await response.json();
                dirty = false;
                leaving = true;
                location.assign(result.redirect);
            } else if (version === revision) {
                completed.add(current);
                show(current + 1, false);
                find('.reg-body').inert = false;
                steps[current - 1].querySelector('h2').focus();
            }
        } catch {
            find('.reg-body').inert = false;
            message.textContent = 'Unable to submit. Check your connection and session, then try again.';
            message.focus();
        } finally {
            if (!leaving) {
                busy = false;
                form.removeAttribute('aria-busy');
                find('.reg-body').inert = false;
                save.disabled = next.disabled = back.disabled = false;
                button.textContent = label;
                renderSteps();
            }
        }
    }

    form.onsubmit = e => {
        e.preventDefault();
        submit(editing || current === 5);
    };
    next.onclick = () => submit(false);
    back.onclick = () => show(current - 1);
    all('[data-go]').forEach(btn => btn.onclick = () => show(Number(btn.dataset.go)));
    window.addEventListener('beforeunload', event => {
        if (dirty) {
            event.preventDefault();
            event.returnValue = '';
        }
    });
    document.addEventListener('click', async e => {
        const link = e.target.closest('a[href]');
        if (!link || e.defaultPrevented || link.target === '_blank' || e.ctrlKey || e.metaKey ||
            /^(#|javascript:)/i.test(link.getAttribute('href'))) return;
        if (busy) return e.preventDefault();
        if (!dirty) return;
        e.preventDefault();
        const discard = await studentConfirm('Discard unsaved changes?',
            'You have unsaved student information. Leaving this page will discard your changes.',
            'Discard Changes', 'Continue Editing');
        if (discard) {
            dirty = false;
            location.assign(link.href);
        }
    }, true);
    updateLists();
    show(1, false);
    cascade('birth_');
    cascade('');
})();
