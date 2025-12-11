const CACHE_NAME = 'iafinance-v1';
const urlsToCache = [
  '/',
  '/index.php',
  '/register.php',
  '/dashboard.php',
  '/receitas.php',
  '/despesas.php',
  '/assets/logo.svg',
  'https://cdn.tailwindcss.com',
  'https://fonts.googleapis.com/icon?family=Material+Icons+Round'
];

self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => {
        return cache.addAll(urlsToCache);
      })
  );
});

self.addEventListener('fetch', event => {
  event.respondWith(
    caches.match(event.request)
      .then(response => {
        if (response) {
          return response;
        }
        return fetch(event.request);
      })
  );
});
