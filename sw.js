// Service worker — Kas PSHT Rayon Kemuning
// Tampilan aplikasi tersimpan untuk dibuka lebih cepat; data (api.php) selalu diambil langsung dari server.
const CACHE = 'kas-psht-v2';
const SHELL = ['./', './index.php', './manifest.json', './assets/logo.jpg', './assets/icon-192.png', './assets/icon-512.png', './assets/qris.jpg'];

self.addEventListener('install', e => {
  e.waitUntil(caches.open(CACHE).then(c => c.addAll(SHELL)).catch(() => {}).then(() => self.skipWaiting()));
});

self.addEventListener('activate', e => {
  e.waitUntil(caches.keys()
    .then(keys => Promise.all(keys.filter(k => k !== CACHE).map(k => caches.delete(k))))
    .then(() => self.clients.claim()));
});

self.addEventListener('fetch', e => {
  const req = e.request;
  if (req.method !== 'GET' || !req.url.startsWith('http')) return;
  const url = new URL(req.url);
  if (url.pathname.endsWith('/api.php')) return; // data: selalu dari jaringan

  // Halaman & aset: coba jaringan dulu, pakai cache bila offline
  e.respondWith(
    fetch(req).then(res => {
      if (res && (res.ok || res.type === 'opaque')) {
        const copy = res.clone();
        caches.open(CACHE).then(c => c.put(req, copy)).catch(() => {});
      }
      return res;
    }).catch(() => caches.match(req).then(r => r || (req.mode === 'navigate' ? caches.match('./index.php') : Response.error())))
  );
});
