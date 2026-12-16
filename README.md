# PatungApp

Catat talangan, bagi adil, tagih tanpa sungkan.

Aplikasi web untuk mencatat biaya bersama anak kos (listrik, wifi, galon, gas, kebersihan, belanja dapur), menghitung bagian tiap orang, dan menyarankan siapa transfer ke siapa dengan jumlah transfer paling sedikit.

Final project PBKK kelas C ITS.
- Muhammad Hilman Azhar (5025241264)
- A. Wildan Kevin Assyauqi (5025241265)

## Teknologi

Laravel 13, PHP 8.3, MySQL/MariaDB, Breeze (Blade + Alpine.js + Tailwind CSS 3), barryvdh/laravel-dompdf, Chart.js.

## Menjalankan di lokal

```bash
composer install
cp .env.example .env        # isi DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Aset CSS/JS sudah di-commit di `public/build`. `npm install` dan `npm run build` hanya perlu kalau mengubah tampilan.

Buka http://localhost:8000. Akun demo ada di `DEMO.md`.

## Tes

```bash
php artisan test
```

Tes memakai SQLite in-memory, jadi tidak menyentuh database lokal.
