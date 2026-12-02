(() => {
    const list = document.querySelector('#posts-list');
    const control = document.querySelector('[data-post-load-more]');

    if (!list || !control) return;

    let loading = false;
    let observer;

    const loadNextPage = async () => {
        if (loading || !control.isConnected || !control.href) return;

        loading = true;
        control.classList.add('is-loading');
        control.setAttribute('aria-busy', 'true');
        control.textContent = 'Carregando publicações…';

        try {
            const response = await fetch(control.href, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            });
            if (!response.ok) throw new Error('Não foi possível carregar as publicações.');

            const html = await response.text();
            const page = new DOMParser().parseFromString(html, 'text/html');
            const nextItems = page.querySelectorAll('#posts-list > .posts-item');
            nextItems.forEach((item) => list.append(item));

            const nextControl = page.querySelector('[data-post-load-more]');
            if (nextControl) {
                control.href = nextControl.href;
                control.textContent = 'Carregar mais publicações';
            } else {
                control.remove();
            }
        } catch (error) {
            control.textContent = 'Não foi possível carregar. Tentar novamente';
            control.setAttribute('aria-label', 'Falha ao carregar publicações. Tentar novamente');
        } finally {
            loading = false;
            if (control.isConnected) {
                control.classList.remove('is-loading');
                control.removeAttribute('aria-busy');
            }
        }
    };

    control.addEventListener('click', (event) => {
        event.preventDefault();
        loadNextPage();
    });

    if ('IntersectionObserver' in window) {
        observer = new IntersectionObserver((entries) => {
            if (entries.some((entry) => entry.isIntersecting)) loadNextPage();
        }, { rootMargin: '320px 0px' });
        observer.observe(control);
    }
})();
