// Service worker sederhana agar panel akun bisa dipasang sebagai aplikasi di HP.
// Tidak menyimpan halaman (selalu ambil dari server) supaya data selalu terbaru.
self.addEventListener('install', function () { self.skipWaiting(); });
self.addEventListener('activate', function (e) { e.waitUntil(self.clients.claim()); });
