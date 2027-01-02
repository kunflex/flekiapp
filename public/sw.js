const CACHE_NAME = 'kyc-pwa-v1';
const OFFLINE_URL = '/offline.html';

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) =>
            cache.addAll(['/', '/manifest.json']).catch(() => {})
        )
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k))
            )
        )
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    const { request } = event;

    // CRITICAL: never intercept non-GET requests (POST sync would be cached
    // or fail silently). Let them go straight to the network.
    if (request.method !== 'GET') {
        return;
    }

    // Never cache the KYC page HTML — it carries a fresh CSRF token.
    const url = new URL(request.url);
    if (url.pathname === '/kyc' || url.pathname === '/') {
        event.respondWith(
            fetch(request).catch(() => caches.match(request))
        );
        return;
    }

    // Network-first for everything else, fall back to cache.
    event.respondWith(
        fetch(request)
            .then((response) => {
                if (response && response.ok) {
                    const copy = response.clone();
                    caches.open(CACHE_NAME).then((cache) => cache.put(request, copy));
                }
                return response;
            })
            .catch(() => caches.match(request))
    );
});