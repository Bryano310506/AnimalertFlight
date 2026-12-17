(() => {
    const DEFAULT_MESSAGE =
        'La requête a échoué faute de connexion réseau. Vérifiez votre accès Internet puis réessayez.';
    const BANNER_ID = 'animalert-network-error';

    const isNetworkError = (error) => {
        if (typeof navigator !== 'undefined' && navigator.onLine === false) {
            return true;
        }
        return error instanceof TypeError;
    };

    const clearNetworkError = () => {
        const existing = document.getElementById(BANNER_ID);
        if (existing) {
            existing.remove();
        }
    };

    const createBanner = (message) => {
        const banner = document.createElement('div');
        banner.id = BANNER_ID;
        banner.className = 'net-error-banner';
        banner.setAttribute('role', 'alert');
        banner.setAttribute('aria-live', 'assertive');

        const content = document.createElement('div');
        content.className = 'net-error-banner__content';
        content.innerHTML =
            '<svg class="net-error-banner__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
            '<line x1="1" y1="1" x2="23" y2="23"></line>' +
            '<path d="M16.72 11.06A10.94 10.94 0 0 1 19 12.55"></path>' +
            '<path d="M5 12.55a10.94 10.94 0 0 1 5.17-2.39"></path>' +
            '<path d="M10.71 5.05A16 16 0 0 1 22.58 9"></path>' +
            '<path d="M1.42 9a15.91 15.91 0 0 1 4.7-2.88"></path>' +
            '<path d="M8.53 16.11a6 6 0 0 1 6.95 0"></path>' +
            '<line x1="12" y1="20" x2="12.01" y2="20"></line>' +
            '</svg>';

        const text = document.createElement('span');
        text.textContent = message || DEFAULT_MESSAGE;
        content.appendChild(text);

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'net-error-banner__close';
        closeBtn.setAttribute('aria-label', 'Fermer le message');
        closeBtn.textContent = '×';
        closeBtn.addEventListener('click', clearNetworkError);

        banner.appendChild(content);
        banner.appendChild(closeBtn);

        return banner;
    };

    const showNetworkError = (message, anchorEl = null) => {
        clearNetworkError();
        const banner = createBanner(message);

        if (anchorEl && anchorEl.parentNode) {
            anchorEl.parentNode.insertBefore(banner, anchorEl);
        } else if (document.body) {
            const mainContainer = document.querySelector('main, .container, .form-container, .page') || document.body;
            mainContainer.insertBefore(banner, mainContainer.firstChild);
        }

        banner.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        return banner;
    };

    document.addEventListener('submit', async (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }
        if ((form.method || 'get').toLowerCase() !== 'post') {
            return;
        }
        if (form.dataset.noNetworkIntercept === 'true') {
            return;
        }

        event.preventDefault();
        clearNetworkError();

        const submitter = event.submitter instanceof HTMLElement ? event.submitter : null;
        if (submitter && 'disabled' in submitter) {
            submitter.disabled = true;
        }

        try {
            const formData = new FormData(form);
            if (submitter && submitter.name) {
                formData.append(submitter.name, submitter.value || '');
            }

            const actionUrl = form.getAttribute('action') || window.location.href;
            const response = await fetch(actionUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (response.redirected) {
                window.location.assign(response.url);
                return;
            }

            const html = await response.text();
            const parsed = new DOMParser().parseFromString(html, 'text/html');
            if (parsed.title) {
                document.title = parsed.title;
            }
            if (parsed.body) {
                document.body.innerHTML = parsed.body.innerHTML;
            }
        } catch (error) {
            if (isNetworkError(error)) {
                showNetworkError(DEFAULT_MESSAGE, form);
            } else {
                showNetworkError(
                    'Une erreur est survenue lors de l’envoi de la requête. Veuillez réessayer.',
                    form
                );
            }
        } finally {
            if (submitter && 'disabled' in submitter && document.contains(submitter)) {
                submitter.disabled = false;
            }
        }
    });

    window.AnimalertNetwork = {
        DEFAULT_MESSAGE,
        isNetworkError,
        showNetworkError,
        clearNetworkError,
    };
})();
