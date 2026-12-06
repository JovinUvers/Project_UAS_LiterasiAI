// Versi lama aplikasi memakai service worker (mode offline).
// Berkas ini menghapus cache lama dan melepas service worker itu, supaya browser selalu memuat halaman terbaru.
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (e) => {
    e.waitUntil((async () => {
        for (const k of await caches.keys()) await caches.delete(k);
        await self.registration.unregister();
        for (const c of await self.clients.matchAll({ type: 'window' })) c.navigate(c.url);
    })());
});
