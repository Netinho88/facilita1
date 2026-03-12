import './bootstrap';

const lazyModules = [
    { selector: '[data-lazy-module="charts"]', loader: () => import('./modules/charts') },
    { selector: '[data-lazy-module="maps"]', loader: () => import('./modules/maps') },
];

const loadedLazyModules = new Set();

function loadLazyModule(key, loader) {
    if (loadedLazyModules.has(key)) {
        return;
    }
    loadedLazyModules.add(key);
    loader().catch(() => loadedLazyModules.delete(key));
}

function initLazyModules() {
    if (!('IntersectionObserver' in window)) {
        lazyModules.forEach(({ selector, loader }) => {
            if (document.querySelector(selector)) {
                loadLazyModule(selector, loader);
            }
        });
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }
            lazyModules.forEach(({ selector, loader }) => {
                if (entry.target.matches(selector)) {
                    loadLazyModule(selector, loader);
                }
            });
            observer.unobserve(entry.target);
        });
    }, { rootMargin: '300px 0px' });

    lazyModules.forEach(({ selector }) => {
        document.querySelectorAll(selector).forEach((el) => observer.observe(el));
    });
}

const SPA_SELECTORS = {
    main: 'main[data-spa-root]',
    sidebar: '#app-sidebar',
    navbar: '#app-navbar',
};

const CACHE_TTL = 1000 * 60 * 5;

function normalizeUrl(url) {
    try {
        const parsed = new URL(url, window.location.origin);
        parsed.hash = '';
        return parsed.pathname + parsed.search;
    } catch (error) {
        return url;
    }
}

const AppSpa = (() => {
    const cache = new Map();
    const preloadPromises = new Map();
    const state = {
        csrf: '',
        loaderEl: null,
        loaderCount: 0,
        currentUrl: normalizeUrl(window.location.href),
    };

    const toast = (message, type = 'success') => {
        if (typeof window.showToast === 'function') {
            window.showToast(message, type);
        } else if (type === 'error') {
            console.error(message);
        } else {
            console.log(message);
        }
    };

    const getCsrf = () => state.csrf
        || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        || document.body?.dataset?.csrfToken
        || '';

    function init() {
        state.csrf = getCsrf();
        state.loaderEl = document.getElementById('global-loader');
        bindAjaxForms();
        bindAjaxTriggers();
        initNavigation();
    }

    function showLoader() {
        state.loaderCount += 1;
        if (state.loaderEl) {
            state.loaderEl.classList.remove('hidden');
        }
    }

    function hideLoader() {
        state.loaderCount = Math.max(0, state.loaderCount - 1);
        if (state.loaderCount === 0 && state.loaderEl) {
            state.loaderEl.classList.add('hidden');
        }
    }

    async function request(url, { method = 'GET', body = null, headers = {}, skipLoader = false } = {}) {
        const finalHeaders = {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            ...headers,
        };
        const csrf = getCsrf();
        if (csrf && !finalHeaders['X-CSRF-TOKEN'] && method !== 'GET') {
            finalHeaders['X-CSRF-TOKEN'] = csrf;
        }

        const config = {
            method,
            headers: finalHeaders,
            body: method === 'GET' ? null : body,
        };

        if (!skipLoader) {
            showLoader();
        }

        try {
            const response = await fetch(url, config);
            const payload = await parseJsonResponse(response);

            if (!response.ok || payload?.success === false) {
                const error = new Error(extractMessage(payload) || 'Não foi possível completar a operação.');
                error.payload = payload;
                error.status = response.status;
                throw error;
            }

            return payload;
        } finally {
            if (!skipLoader) {
                hideLoader();
            }
        }
    }

    async function parseJsonResponse(response) {
        const text = await response.text();
        if (!text) {
            return {};
        }
        try {
            return JSON.parse(text);
        } catch (error) {
            return { message: text };
        }
    }

    function extractMessage(payload, fallback = '') {
        if (!payload) {
            return fallback;
        }
        if (typeof payload.message === 'string') {
            return payload.message;
        }
        if (payload.errors) {
            const first = Object.values(payload.errors)[0];
            if (Array.isArray(first) && first.length) {
                return first[0];
            }
            if (typeof first === 'string') {
                return first;
            }
        }
        return fallback;
    }

    function bindAjaxForms() {
        document.addEventListener('submit', async (event) => {
            if (!(event.target instanceof Element)) {
                return;
            }
            const form = event.target.closest('form');
            if (!form || !form.matches('[data-ajax]')) {
                return;
            }
            event.preventDefault();
            await handleFormSubmit(form);
        });
    }

    async function handleFormSubmit(form) {
        clearFormErrors(form);
        const method = (form.dataset.ajaxMethod || form.method || 'POST').toUpperCase();
        const formData = new FormData(form);
        let url = form.action;
        let body = null;
        const headers = {};

        if (method === 'GET') {
            const params = new URLSearchParams(formData).toString();
            if (params) {
                url = `${url}${url.includes('?') ? '&' : '?'}${params}`;
            }
        } else if (form.dataset.ajaxJson === 'true') {
            body = JSON.stringify(Object.fromEntries(formData.entries()));
            headers['Content-Type'] = 'application/json';
        } else {
            body = formData;
        }

        try {
            const data = await request(url, { method, body, headers });
            handleSuccess(form, data);
        } catch (error) {
            handleError(form, error);
        }
    }

    function bindAjaxTriggers() {
        document.addEventListener('click', async (event) => {
            if (!(event.target instanceof Element)) {
                return;
            }
            const trigger = event.target.closest('[data-ajax-click]');
            if (!trigger) {
                return;
            }
            event.preventDefault();

            const confirmMessage = trigger.dataset.ajaxConfirm;
            if (confirmMessage && !window.confirm(confirmMessage)) {
                return;
            }

            const url = trigger.dataset.ajaxUrl || trigger.getAttribute('href');
            if (!url) {
                return;
            }

            const method = (trigger.dataset.ajaxMethod || 'POST').toUpperCase();
            let body = null;
            const headers = {};

            if (trigger.dataset.ajaxPayload) {
                try {
                    body = JSON.stringify(JSON.parse(trigger.dataset.ajaxPayload));
                    headers['Content-Type'] = 'application/json';
                } catch (error) {
                    console.error('Invalid ajax payload', error);
                }
            }

            try {
                const data = await request(url, { method, body, headers, skipLoader: trigger.dataset.ajaxSkipLoader === 'true' });
                if (data.redirect) {
                    navigate(data.redirect);
                    return;
                }
                if (data.message) {
                    toast(data.message);
                }
                trigger.dispatchEvent(new CustomEvent('ajax:success', { detail: data }));
            } catch (error) {
                const message = extractMessage(error?.payload, error?.message || 'Não foi possível completar a operação.');
                toast(message, 'error');
                trigger.dispatchEvent(new CustomEvent('ajax:error', { detail: error?.payload || {} }));
            }
        });
    }

    function handleSuccess(form, data = {}) {
        if (data.redirect) {
            navigate(data.redirect);
            return;
        }

        if (data.fragments) {
            Object.entries(data.fragments).forEach(([selector, html]) => {
                const target = document.querySelector(selector);
                if (target) {
                    target.innerHTML = html;
                }
            });
        }

        applyUpdateFromForm(form);

        if (form.dataset.ajaxReset === 'true') {
            form.reset();
        }

        toast(data.message || form.dataset.ajaxSuccess || 'Operação realizada com sucesso.');
        form.dispatchEvent(new CustomEvent('ajax:success', { detail: data }));
    }

    function handleError(form, error) {
        const payload = error?.payload || {};
        const message = extractMessage(payload, error?.message || 'Não foi possível completar a operação.');
        toast(message, 'error');

        if (payload.errors) {
            setFieldErrors(form, payload.errors);
        }

        form.dispatchEvent(new CustomEvent('ajax:error', { detail: payload }));
    }

    function clearFormErrors(form) {
        form.querySelectorAll('[data-field-error]').forEach((el) => {
            el.textContent = '';
        });
    }

    function setFieldErrors(form, errors = {}) {
        Object.entries(errors).forEach(([field, messages]) => {
            const target = form.querySelector(`[data-field-error="${field}"]`);
            if (target) {
                const value = Array.isArray(messages) ? messages[0] : messages;
                target.textContent = value;
            }
        });
    }

    function applyUpdateFromForm(form) {
        const mapping = form.dataset.ajaxUpdate;
        if (!mapping) {
            return;
        }

        mapping.split(',').forEach((pair) => {
            const [selector, field] = pair.split(':').map((item) => item?.trim()).filter(Boolean);
            if (!selector || !field) {
                return;
            }
            const target = document.querySelector(selector);
            const fieldElement = form.elements.namedItem(field);
            if (target && fieldElement) {
                const value = fieldElement.value ?? '';
                target.textContent = value;
            }
        });
    }

    function initNavigation() {
        const main = document.querySelector(SPA_SELECTORS.main);
        if (main) {
            cacheSnapshot(state.currentUrl, snapshotFromDom());
        }

        document.addEventListener('click', (event) => {
            if (!(event.target instanceof Element)) {
                return;
            }
            const anchor = event.target.closest('a');
            if (!shouldHandleLink(event, anchor)) {
                return;
            }
            event.preventDefault();
            navigate(anchor.href);
        });

        const hoverHandler = (event) => {
            if (!(event.target instanceof Element)) {
                return;
            }
            const anchor = event.target.closest('a');
            if (!shouldHandleLink(event, anchor)) {
                return;
            }
            preload(anchor.href);
        };

        document.addEventListener('mouseover', hoverHandler, { capture: true });
        document.addEventListener('touchstart', hoverHandler, { capture: true });

        window.addEventListener('popstate', (event) => {
            const targetUrl = normalizeUrl(window.location.href);
            navigate(targetUrl, {
                pushHistory: false,
                useCache: true,
                scroll: event.state?.scroll ?? 0,
                skipLoader: true,
            });
        });

        window.addEventListener('beforeunload', () => {
            preserveScrollState();
        });
    }

    function shouldHandleLink(event, anchor) {
        if (!anchor || anchor.target === '_blank' || anchor.hasAttribute('download')) {
            return false;
        }
        if (anchor.dataset.noSpa === 'true' || anchor.dataset.turbo === 'false') {
            return false;
        }
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return false;
        }
        const href = anchor.getAttribute('href') || '';
        if (href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) {
            return false;
        }
        const url = new URL(anchor.href, window.location.origin);
        if (url.origin !== window.location.origin) {
            return false;
        }
        return true;
    }

    function preserveScrollState() {
        const current = normalizeUrl(window.location.href);
        history.replaceState({ scroll: window.scrollY }, '', current);
    }

    function cacheSnapshot(url, snapshot) {
        if (!snapshot) {
            return;
        }
        cache.set(url, { ...snapshot, storedAt: Date.now() });
    }

    function getCachedSnapshot(url) {
        const cached = cache.get(url);
        if (!cached) {
            return null;
        }
        if (Date.now() - cached.storedAt > CACHE_TTL) {
            cache.delete(url);
            return null;
        }
        return cached;
    }

    function snapshotFromDom(doc = document) {
        const main = doc.querySelector(SPA_SELECTORS.main);
        if (!main) {
            return null;
        }
        const sidebar = doc.querySelector(SPA_SELECTORS.sidebar);
        const navbar = doc.querySelector(SPA_SELECTORS.navbar);
        return {
            html: main.innerHTML,
            url: main.dataset.spaUrl || normalizeUrl(doc.location?.href || window.location.href),
            title: doc.title || document.title,
            sidebar: sidebar ? sidebar.innerHTML : null,
            navbar: navbar ? navbar.innerHTML : null,
        };
    }

    async function fetchDocument(url, { skipLoader = false } = {}) {
        if (!skipLoader) {
            showLoader();
        }
        try {
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-SPA': '1',
                },
                credentials: 'same-origin',
            });
            if (!response.ok) {
                throw new Error('Não foi possível carregar a página.');
            }
            const text = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(text, 'text/html');
            const snapshot = snapshotFromDom(doc);
            if (!snapshot) {
                throw new Error('Conteúdo incompatível com SPA.');
            }
            return snapshot;
        } finally {
            if (!skipLoader) {
                hideLoader();
            }
        }
    }

    async function navigate(url, options = {}) {
        const normalized = normalizeUrl(url);
        const {
            pushHistory = true,
            useCache = true,
            scroll = 0,
            skipLoader = false,
        } = options;

        preserveScrollState();

        let snapshot = useCache ? getCachedSnapshot(normalized) : null;
        if (!snapshot) {
            try {
                snapshot = await fetchDocument(normalized, { skipLoader });
                cacheSnapshot(normalized, snapshot);
            } catch (error) {
                console.error(error);
                window.location.assign(url);
                return;
            }
        }

        renderSnapshot(snapshot);

        if (pushHistory) {
            history.pushState({ scroll: 0 }, '', normalized);
        }
        window.scrollTo(0, scroll);
        state.currentUrl = normalized;
    }

    function renderSnapshot(snapshot) {
        const main = document.querySelector(SPA_SELECTORS.main);
        if (main) {
            main.innerHTML = snapshot.html;
            main.dataset.spaUrl = snapshot.url;
        }

        if (snapshot.sidebar) {
            const sidebar = document.querySelector(SPA_SELECTORS.sidebar);
            if (sidebar) {
                sidebar.innerHTML = snapshot.sidebar;
            }
        }

        if (snapshot.navbar) {
            const navbar = document.querySelector(SPA_SELECTORS.navbar);
            if (navbar) {
                navbar.innerHTML = snapshot.navbar;
            }
        }

        if (snapshot.title) {
            document.title = snapshot.title;
        }

        hydrateInteractiveComponents();
        cacheSnapshot(snapshot.url, snapshot);
        document.dispatchEvent(new CustomEvent('spa:after-render', { detail: { url: snapshot.url } }));
    }

    function hydrateInteractiveComponents() {
        if (window.Alpine) {
            if (window.Alpine.flushAndStopDeferringMutations) {
                window.Alpine.flushAndStopDeferringMutations();
            }
            if (window.Alpine.initTree) {
                window.Alpine.initTree(document.body);
            }
        }
        if (window.lucide?.createIcons) {
            window.lucide.createIcons();
        }
        initLazyModules();
    }

    async function preload(url) {
        const normalized = normalizeUrl(url);
        if (cache.has(normalized) || preloadPromises.has(normalized)) {
            return;
        }
        const preloadPromise = fetchDocument(normalized, { skipLoader: true })
            .then((snapshot) => cacheSnapshot(normalized, snapshot))
            .catch(() => {})
            .finally(() => preloadPromises.delete(normalized));
        preloadPromises.set(normalized, preloadPromise);
    }

    return {
        init,
        request,
        showLoader,
        hideLoader,
        navigate,
        preload,
    };
})();

document.addEventListener('DOMContentLoaded', () => {
    initLazyModules();
    AppSpa.init();
});

window.AppSPA = AppSpa;
