const CACHE_VERSION = 'facilita-v2';
const STATIC_CACHE = `${CACHE_VERSION}-static`;
const RUNTIME_CACHE = `${CACHE_VERSION}-runtime`;

const STATIC_ASSETS = [
    '/',
    '/favicon.svg',
    '/favicon.ico',
    '/css/theme.css',
    '/css/app.css',
    '/js/theme.js',
    '/js/app.js',
    '/assets/js/tailwindcss.js',
    '/assets/js/alpine.min.js',
    '/assets/js/lucide.min.js',
    '/assets/js/chart.umd.min.js',
    '/assets/js/leaflet.min.js',
    '/assets/js/bootstrap.bundle.min.js',
    '/assets/css/leaflet.min.css',
    '/assets/css/bootstrap.min.css',
    '/assets/css/fontawesome.min.css',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(STATIC_CACHE).then((cache) => cache.addAll(STATIC_ASSETS)).catch(() => {})
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys
                    .filter((key) => key !== STATIC_CACHE && key !== RUNTIME_CACHE)
                    .map((key) => caches.delete(key))
            )
        )
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    const { request } = event;

    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);
    const isStaticAsset =
        url.pathname.startsWith('/assets/') ||
        url.pathname.startsWith('/css/') ||
        url.pathname.startsWith('/js/') ||
        url.pathname.startsWith('/storage/') ||
        url.pathname.endsWith('.svg') ||
        url.pathname.endsWith('.png') ||
        url.pathname.endsWith('.jpg') ||
        url.pathname.endsWith('.jpeg') ||
        url.pathname.endsWith('.webp') ||
        url.pathname.endsWith('.woff2') ||
        url.pathname.endsWith('.woff');

    if (isStaticAsset) {
        event.respondWith(
            caches.match(request, { ignoreSearch: true }).then((cached) => {
                if (cached) {
                    return cached;
                }
                return fetch(request)
                    .then((response) => {
                        if (!response || response.status !== 200) {
                            return response;
                        }
                        const clone = response.clone();
                        caches.open(RUNTIME_CACHE).then((cache) => cache.put(request, clone));
                        return response;
                    })
                    .catch(() => caches.match('/favicon.svg'));
            })
        );
        return;
    }

    event.respondWith(
        fetch(request)
            .then((response) => {
                if (!response || response.status !== 200 || request.url.includes('/api/')) {
                    return response;
                }
                const clone = response.clone();
                caches.open(RUNTIME_CACHE).then((cache) => cache.put(request, clone));
                return response;
            })
            .catch(() => caches.match(request, { ignoreSearch: true }).then((cached) => cached || caches.match('/')))
    );
});
