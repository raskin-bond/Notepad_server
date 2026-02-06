const CACHE_NAME = "notes-pwa-v1";

const FILES_TO_CACHE = [
  "/",
  "/notes.html",
  "/view_notes.php",
  "/bg.jpg",
  "/manifest.json"
];

self.addEventListener("install", e => {
  e.waitUntil(
    caches.open(CACHE_NAME).then(cache => cache.addAll(FILES_TO_CACHE))
  );
  self.skipWaiting();
});

self.addEventListener("fetch", e => {
  e.respondWith(
    caches.match(e.request).then(res => res || fetch(e.request))
  );
});

