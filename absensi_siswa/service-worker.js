const CACHE_NAME = "absensi-cache-v1";
const URLS_TO_CACHE = [
  "/","/index.html","/absensi.html","/riwayat.html","/kontak.html",
  "/manifest.json","/logoneskar1.png","/tekaje.png","/interior.jpg"
];

self.addEventListener("install", e => {
  e.waitUntil(caches.open(CACHE_NAME).then(cache => cache.addAll(URLS_TO_CACHE)));
});

self.addEventListener("fetch", e => {
  e.respondWith(caches.match(e.request).then(resp => resp || fetch(e.request)));
});
