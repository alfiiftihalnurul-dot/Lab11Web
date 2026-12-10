# Lab10 Lanjutan - Praktikum 11

Project ini melanjutkan base project Praktikum 10 dengan fitur autentikasi PHP, session, dashboard, dan pembatasan role.

## Lingkungan
- PHP dan Apache melalui XAMPP
- MySQL/MariaDB
- Browser dan VS Code

## Instalasi
1. Ekstrak folder `lab10lanjutan` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Pastikan database `latihan_oop` tersedia. Konfigurasi koneksi berada di `config.php`.
4. Pastikan tabel `users` memiliki kolom `id`, `nama`, dan `email` seperti Praktikum 10.
5. Jalankan migrasi SQL di bawah melalui phpMyAdmin. Karena tabel users sudah memiliki data lama, `password_hash` dibuat nullable untuk sementara.
6. Buka `http://localhost/lab10lanjutan/barang/list` atau `http://localhost/lab10lanjutan/auth/register`.

## Migrasi database Praktikum 11
Jalankan sekali saja jika kolom belum tersedia:

```sql
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL AFTER email,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user' AFTER password_hash;
```

Email harus memiliki indeks UNIQUE. Project Praktikum 10 yang disertakan sudah menggunakan indeks tersebut pada tabel users.

Akun lama yang belum memiliki `password_hash` tidak dapat login sampai password-nya diatur melalui proses reset yang aman. Daftarkan akun baru melalui halaman registrasi untuk pengujian.

## Route utama
| Route | Fungsi | Akses |
|---|---|---|
| `/barang/list` | Daftar barang | Publik |
| `/barang/add` | Tambah barang | Login |
| `/barang/edit` | Ubah barang | Login |
| `/barang/delete` | Hapus barang | Login |
| `/auth/register` | Registrasi | Publik |
| `/auth/login` | Login | Publik |
| `/auth/logout` | Logout | Login/session |
| `/dashboard/index` | Dashboard | Login |
| `/admin/kelola` | Contoh halaman admin | Role admin |

## Pengujian
1. Buka `/auth/register`, buat akun dengan password minimal 8 karakter.
2. Periksa tabel `users`. Nilai `password_hash` harus berupa hash, bukan password asli.
3. Login melalui `/auth/login`.
4. Pastikan dashboard menampilkan nama, email, dan role.
5. Logout, lalu buka `/dashboard/index`. Aplikasi harus mengarahkan ke halaman login.
6. Untuk menguji role admin, ubah role akun uji melalui phpMyAdmin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'email-akun-uji@example.com';
```

Logout dan login kembali agar session memuat role terbaru. Jangan menyediakan pilihan role admin pada form registrasi publik.

## Catatan konfigurasi
- `.htaccess` menggunakan `RewriteBase /lab10lanjutan/`.
- `index.php` menggunakan whitelist route dan memulai session sebelum output.
- Sesuaikan `config.php` jika nama database atau kredensial MySQL berbeda.
- Jangan mengunggah kredensial database pribadi ke repository publik.
