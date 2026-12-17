// Service Worker for UPP Parkir Lapangan (Dishub Jakarta Timur) PWA
const CACHE_NAME = 'upp-parkir-pwa-v2';
const OFFLINE_URL = '/offline.html';

const PRECACHE_ASSETS = [
    OFFLINE_URL,
    '/manifest.json',
    '/images/icons/icon-192x192.png',
    '/images/icons/icon-512x512.png',
    '/images/icons/apple-touch-icon.png',
    '/images/dishub-logo.png'
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(PRECACHE_ASSETS))
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys.filter((key) => key !== CACHE_NAME).map((key) => caches.delete(key))
            )
        )
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    const req = event.request;

    // Jangan intercept non-GET (POST/PUT/DELETE form & CSRF)
    if (req.method !== 'GET') return;

    const url = new URL(req.url);

    // Hanya cache origin aplikasi sendiri
    if (url.origin !== self.location.origin) return;

    // Navigasi halaman (HTML): Network-First dengan fallback offline.html
    if (req.mode === 'navigate') {
        event.respondWith(
            fetch(req)
                .then((res) => res)
                .catch(() => caches.match(OFFLINE_URL))
        );
        return;
    }

    // Aset statis (CSS, JS build, gambar, ikon): Cache-First lalu update di background
    if (
        url.pathname.startsWith('/build/') ||
        url.pathname.startsWith('/images/') ||
        url.pathname === '/manifest.json'
    ) {
        event.respondWith(
            caches.match(req).then((cached) => {
                const fetchPromise = fetch(req)
                    .then((networkRes) => {
                        if (networkRes && networkRes.status === 200) {
                            const clone = networkRes.clone();
                            caches.open(CACHE_NAME).then((cache) => cache.put(req, clone));
                        }
                        return networkRes;
                    })
                    .catch(() => cached);
                return cached || fetchPromise;
            })
        );
    }
});
