# ISS Landing Page

Website company profile Interskala Sehat Sejahtera (ISS) dengan panel admin untuk mengelola konten, produk, berita, publikasi, media, dan SEO. Dibangun menggunakan Laravel 13, PHP 8.3, Blade, Tailwind CSS, dan Vite.

## Persyaratan

- PHP 8.3 atau lebih baru dan Composer
- Node.js dan npm
- Database yang didukung Laravel (SQLite dapat digunakan untuk lokal)

## Instalasi lokal

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env`, lalu jalankan:

```bash
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Buka alamat yang ditampilkan oleh `php artisan serve`. Untuk pengembangan frontend, jalankan `npm run dev` di terminal terpisah.

## Panel admin

Panel admin tersedia di `/admin/login`. Database harus sudah dimigrasikan dan di-seed agar akun serta konten awal tersedia.

## Catatan aset

Semua aset pada `public/build` dan gambar pada `public/images` diabaikan oleh Git; file logo ISS tetap disertakan. Salin kembali aset gambar yang dibutuhkan ke `public/images` setelah clone agar tampilan lengkap. File `.env`, `vendor`, dan `node_modules` juga tidak disimpan di repository.
