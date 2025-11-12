self.addEventListener("install", (e) => {
  e.waitUntil(
    caches.open("loja-cache").then((cache) => {
      return cache.addAll([
        "/",
        "/index.html",
        "/produtos.html",
        "/sobre.html",
        "/produto.html",
        "/css/style.css",
        "/js/app.js",
        "/data/produtos.json"
      ]);
    })
  );
});

self.addEventListener("fetch", (e) => {
  e.respondWith(
    caches.match(e.request).then((resp) => {
      return resp || fetch(e.request);
    })
  );
});
    