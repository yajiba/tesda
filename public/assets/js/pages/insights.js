(() => {
    const root = document.querySelector('.insights');
    if (!root) return;
    if (window.jQuery?.fn.select2) {
        root.querySelectorAll('select').forEach(select => {
            if (select.options.length <= 15) return;
            const label = document.getElementById('filter-' + select.name);
            if (!label) return;
            const field = window.jQuery(select).select2({width: '100%'});
            field.next().find('[role="combobox"]').attr('aria-describedby', label.id);
            field.on('select2:open', () => {
                document.querySelector('.select2-container--open .select2-search__field')
                    ?.setAttribute('aria-label', 'Search ' + label.textContent.trim());
            });
        });
    }
    const search = root.querySelector('#ins-find');
    if (search) {
        search.addEventListener('input', () => {
            const term = search.value.trim().toLowerCase();
            root.querySelectorAll('[data-collection]').forEach(section => {
                const category = section.querySelector('h2').textContent;
                section.querySelectorAll('[data-entry]').forEach(entry => {
                    entry.hidden = !(category + ' ' + entry.textContent).toLowerCase().includes(term);
                });
                section.hidden = !section.querySelector('[data-entry]:not([hidden])');
            });
            root.querySelector('#ins-none').hidden = !!root.querySelector('[data-collection]:not([hidden])');
        });
    }

    async function load(panel) {
        panel.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(panel.dataset.panel, {headers:{'X-Requested-With':'XMLHttpRequest'}});
            if (!response.ok || response.redirected) throw new Error();
            panel.innerHTML = await response.text();
        } catch {
            const message = document.createElement('div');
            message.className = 'ins-card';
            message.setAttribute('role', 'alert');
            message.textContent = 'Unable to update this section. Check your connection. ';
            const retry = document.createElement('button');
            retry.className = 'ins-button';
            retry.textContent = 'Retry';
            retry.onclick = () => { retry.disabled = true; load(panel); };
            message.append(retry);
            panel.replaceChildren(message);
        } finally {
            panel.removeAttribute('aria-busy');
        }
    }
    const panels = root.querySelectorAll('[data-panel]');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => entries.forEach(entry => {
            if (entry.isIntersecting) {
                observer.unobserve(entry.target);
                load(entry.target);
            }
        }), {rootMargin:'300px'});
        panels.forEach(panel => observer.observe(panel));
    } else panels.forEach(load);

    const warning = document.createElement('p');
    warning.setAttribute('role','status');
    root.prepend(warning);
    function offline() { warning.textContent = 'Offline. Previously loaded figures may be out of date.'; }
    if (!navigator.onLine) offline();
    window.addEventListener('offline',offline);
    window.addEventListener('online',()=> warning.textContent = 'Connected again. Refresh for the latest figures.');
    root.querySelectorAll('form').forEach(form => {
        const button = form.querySelector('button[type="submit"]');
        const label = button.textContent;
        form.addEventListener('submit', event => {
            if (button.disabled) return event.preventDefault();
            form.setAttribute('aria-busy', 'true');
            button.disabled = true;
            button.textContent = 'Loading…';
        });
        window.addEventListener('pageshow', () => {
            form.removeAttribute('aria-busy');
            button.disabled = false;
            button.textContent = label;
        });
    });
})();
