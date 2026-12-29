function showPageLoader(message) {
    let loader = document.getElementById('page-loader');

    if (!loader) {
        loader = document.createElement('div');
        loader.id = 'page-loader';
        loader.className = 'page-loader';
        loader.setAttribute('role', 'status');
        loader.setAttribute('aria-live', 'polite');

        const card = document.createElement('div');
        card.className = 'page-loader-card';

        const spinner = document.createElement('span');
        spinner.className = 'page-loader-spinner';
        spinner.setAttribute('aria-hidden', 'true');

        const title = document.createElement('strong');
        title.className = 'page-loader-title';
        title.textContent = 'Please wait';

        const status = document.createElement('span');
        status.className = 'page-loader-message';

        card.append(spinner, title, status);
        loader.append(card);
        document.body.append(loader);
    }

    loader.querySelector('.page-loader-message').textContent = message;
    loader.hidden = false;
    document.body.classList.add('is-loading');
    document.body.setAttribute('aria-busy', 'true');
}

document.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    if (form.dataset.submitting === 'true') {
        event.preventDefault();
        return;
    }

    form.dataset.submitting = 'true';
    showPageLoader('Submitting your request...');
});

document.addEventListener('click', (event) => {
    if (event.defaultPrevented || !(event.target instanceof Element)) {
        return;
    }

    const link = event.target.closest('a.button[href]');

    if (!link
        || event.button !== 0
        || event.ctrlKey
        || event.metaKey
        || event.shiftKey
        || event.altKey
        || link.target
        || link.hasAttribute('download')
        || new URL(link.href, window.location.href).origin !== window.location.origin) {
        return;
    }

    event.preventDefault();
    showPageLoader('Loading your page...');
    window.setTimeout(() => window.location.assign(link.href), 150);
});

window.addEventListener('pageshow', () => {
    const loader = document.getElementById('page-loader');

    if (loader) {
        loader.hidden = true;
    }

    document.body.classList.remove('is-loading');
    document.body.removeAttribute('aria-busy');

    document.querySelectorAll('form[data-submitting="true"]').forEach((form) => {
        delete form.dataset.submitting;
    });
});
