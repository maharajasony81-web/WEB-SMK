# Web SMK Negeri 1 Lumbanjulu - Kelompok 4 (4231104 PSW)

## Pemasangan
Butuh PHP 8.2 atau lebih baru, Composer, dan XAMPP (MySQL).
1. `composer create-project laravel/laravel web-smk "^12.0"`
2. Salin folder `app`, `routes`, `resources`, `database`, `public` dari paket ini ke dalam `web-smk` (timpa file yang sama).
3. Buka `web-smk/.env`. Ganti baris dengan nama yang sama memakai isi `env-tambahan.txt`, dan tambahkan yang belum ada (hapus tanda # di depan baris DB_*). Biarkan APP_KEY.
4. Import `database/db_smkn1lumbanjulu.sql` di phpMyAdmin. Lewati kalau sudah. Jangan jalankan `php artisan migrate`.
5. `php artisan serve`, lalu buka http://127.0.0.1:8000

Login admin: http://127.0.0.1:8000/login
Email `admin@smkn1lumbanjulu.sch.id`, kata sandi `admin12345`.

## Keterlacakan proses dan fungsi
| Kode | Fungsi | Route | Controller | Tabel |
|---|---|---|---|---|
| F01 | Login / Logout | /login, /logout | AuthController | pengguna |
| F02 | Kelola Profil | /admin/profil | Admin\ProfilController | profil_sekolah |
| F03 | Kelola Berita (wajib gambar) | /admin/berita | Admin\BeritaController | berita |
| F04 | Kelola Pengumuman (wajib 1 file) | /admin/pengumuman | Admin\PengumumanController | pengumuman |
| F05 | Kelola Galeri | /admin/galeri | Admin\GaleriController | galeri, foto_galeri |
| F06 | Kelola Kontak | /admin/kontak | Admin\KontakController | kontak_sekolah |
| F07 | View Informasi (Guest) | /, /profil, /berita, /pengumuman, /galeri, /kontak | GuestController | tabel F02-F06 |

Template: `layouts/guest.blade.php` (Guest) dan `layouts/admin.blade.php` (Admin), keduanya Bootstrap 5.

## Asumsi (tulis di forum ecourse)
- Login memakai email sebagai username.
- Akun admin dibuat dari database, tidak ada registrasi.
- Guest tidak perlu login.
- Data Produk tidak dibuat karena khusus UMKM.

## Pembagian tugas (usulan)
| Anggota | Bagian |
|---|---|
| Riani | Template Guest, Beranda, Profil, Kontak |
| Stenly | Login, template Admin, kelola Profil dan Kontak |
| Sony | Berita, Pengumuman, Galeri |

## GitHub
Di dalam folder `web-smk`:
```
git init
git add .
git commit -m "Aplikasi awal"
git branch -M main
git remote add origin https://github.com/NAMA/REPO.git
git push -u origin main
```
File `.env` otomatis tidak ikut terunggah.
