# SPICE TIDES

Website board game edukasi jalur rempah Nusantara (Laravel 11, Blade, Tailwind, Alpine.js, MySQL, REST API).

## Menjalankan
1. composer install && npm install
2. Salin .env.example menjadi .env, isi database dan SPICE_ADMIN_PASSWORD
3. php artisan key:generate
4. php artisan migrate --seed && php artisan storage:link
5. php artisan serve, lalu npm run dev di terminal kedua

Panduan lain ada di folder docs.
