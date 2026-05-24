// public/sw.js
self.addEventListener('install', (e) => {
  console.log('Service Worker instalado.');
});

self.addEventListener('fetch', (e) => {
  // Se deja vacío temporalmente para la prueba de instalación
});