# Agenda Pimpinan (Laravel + Inertia Vue + PWA)

Folder ini adalah lapisan kode di atas Laravel + Breeze (Inertia Vue). Timpa ke project baru.

## 1. Pasang project dasar
```bash
composer create-project laravel/laravel agenda-pimpinan
cd agenda-pimpinan
composer require laravel/breeze --dev
php artisan breeze:install vue        # pilih Vue with Inertia, tanpa dark mode
npm install
npm install @fontsource-variable/plus-jakarta-sans
```

## 2. Timpa dengan isi folder ini
Salin semua isi folder ini ke root project (setuju untuk menimpa file yang sama).

## 3. Rapikan sisa Breeze
- Hapus: `resources/js/Pages/Welcome.vue`, `Dashboard.vue`, folder `Pages/Profile`, `Layouts/AuthenticatedLayout.vue`, `app/Http/Controllers/ProfileController.php`.
- `routes/auth.php`: hapus route `register` dan route `verify-email` / `verification.*` / `confirm-password`.
- `app/Http/Controllers/Auth/AuthenticatedSessionController.php`: ganti `route('dashboard', ...)` menjadi `route('agenda.index', absolute: false)`.
- `bootstrap/app.php`: pastikan middleware `HandleInertiaRequests` terdaftar di grup web (Breeze sudah melakukannya).
- `.env`: isi `APP_NAME="Agenda Pimpinan"`, `APP_LOCALE=id`, `APP_TIMEZONE=Asia/Jakarta` (di `config/app.php` atau `.env`).

## 4. Jalankan
```bash
php artisan migrate --seed
npm run build        # service worker hanya aktif pada build production
php artisan serve
```
Login awal: `mahesa@example.com` / `ganti-password`. Ganti semua akun dan nama 6 pejabat di `DatabaseSeeder` atau lewat menu Pejabat dan Pengguna.

## 5. PWA
- Manifest: `public/manifest.webmanifest`, service worker: `public/sw.js`, halaman offline: `public/offline.html`.
- Agar bisa di-install ke layar utama, situs harus berjalan di HTTPS (localhost dikecualikan).
- Halaman agenda tidak disimpan di cache supaya selalu terbaru dan aman di perangkat bersama.

## Peran
| Peran | Bisa apa |
|---|---|
| admin (Mahesa/Riri) | Input semua agenda, kelola pejabat dan pengguna |
| sekretaris | Input agenda untuk satu pejabat saja |
| pimpinan (Pak Ses) | Hanya melihat papan agenda |
