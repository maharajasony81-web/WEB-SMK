# Sistem Informasi SMK Negeri 1 Lumbanjulu — hasil penggabungan

Folder ini adalah proyek Laravel pertama (`web-smk.zip`) yang sudah diisi dengan kode aplikasi dari paket Claude (`web-smk-kelompok4 (2).zip`).

## Persiapan
- PHP 8.3 atau lebih baru (sesuai `composer.json` proyek Laravel dasar).
- Composer, Node.js dan npm, serta MySQL dari XAMPP.

## Menjalankan aplikasi
1. Ekstrak folder ini ke direktori kerja, misalnya `C:\xampp\htdocs\web-smk`.
2. Buat database MySQL bernama `db_smkn1lumbanjulu`.
3. Import file `database/db_smkn1lumbanjulu.sql` melalui phpMyAdmin atau MySQL Workbench. **Jangan jalankan `php artisan migrate`** karena paket Claude menyediakan dump SQL untuk skema database.
4. Periksa `.env`: konfigurasi MySQL sudah disiapkan untuk `DB_USERNAME=root` dan password kosong. Sesuaikan jika konfigurasi MySQL lokal berbeda. `APP_KEY` dari proyek Laravel pertama dipertahankan.
5. Jalankan `composer install` jika dependensi belum tersedia, lalu `npm install` dan `npm run build`.
6. Jalankan `php artisan serve`, lalu buka `http://127.0.0.1:8000`.

## Login admin
- URL: `http://127.0.0.1:8000/login`
- Email: `admin@smkn1lumbanjulu.sch.id`
- Kata sandi: `admin12345`

## Catatan
- File aplikasi dari paket Claude ditambahkan ke proyek Laravel pertama. File yang memang ada di kedua paket dan diperlukan aplikasi (misalnya `routes/web.php` dan `AppServiceProvider.php`) menggunakan versi dari paket Claude.
- Konfigurasi autentikasi Laravel menggunakan `AUTH_MODEL=App\Models\Pengguna` agar login membaca tabel `pengguna`.
- Folder `vendor` berasal dari proyek Laravel pertama. Jika Composer mendeteksi ketidakcocokan platform/dependensi, jalankan `composer install` menggunakan PHP 8.3+.
