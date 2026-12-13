# Praktikum 11 - Autentikasi dan Manajemen Sesi PHP

Nama  : (isi nama)
NIM   : (isi NIM)
Kelas : (isi kelas)
Mata Kuliah : Pemrograman Web

Project ini lanjutan dari Praktikum 10 (PHP OOP dan framework modular). Di praktikum ini saya menambahkan registrasi, login, logout, session, dan pembatasan akses berdasarkan role. Routing dan CRUD artikel tetap dipakai.

## Struktur Folder

```
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php
├── database.sql
├── class/        Database.php, Form.php, Auth.php
├── module/
│   ├── artikel/    index, tambah, ubah, hapus
│   ├── auth/       register, login, logout
│   ├── dashboard/  index, profil
│   └── admin/      kelola
├── template/     header, sidebar, footer
└── screenshots/
```

## Cara Menjalankan

1. Salin folder `lab10_php_oop` ke `htdocs` (XAMPP).
2. Nyalakan Apache dan MySQL.
3. Buka phpMyAdmin, lalu import `database.sql`. Kalau tabel `users` dari Praktikum 10 sudah ada, jalankan juga bagian `ALTER TABLE` yang ada di komentar file tersebut.
4. Cek pengaturan database di `config.php` (default: host `localhost`, user `root`, tanpa password, database `latihan_oop`).
5. Kalau nama foldernya beda, ubah `BASE_URL` di `config.php` dan `RewriteBase` di `.htaccess`.
6. Buka `http://localhost/lab10_php_oop/auth/register`.

## Skema Tabel users

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT | primary key, auto increment |
| nama | VARCHAR(100) | nama pengguna |
| email | VARCHAR(100) | unik |
| password_hash | VARCHAR(255) | hasil `password_hash()` |
| role | VARCHAR(20) | default `user` |

## Daftar Route

| Route | Fungsi | Akses |
|---|---|---|
| /artikel/index | daftar artikel | semua |
| /artikel/tambah, /ubah, /hapus | kelola artikel | login |
| /auth/register | registrasi | semua |
| /auth/login | login | semua |
| /auth/logout | logout | semua |
| /dashboard/index | dashboard | login |
| /dashboard/profil | profil dari session | login |
| /admin/kelola | daftar user | admin |

## Akun Uji

Daftarkan dua akun lewat halaman registrasi, misalnya `user@example.com` dan `admin@example.com` (password bebas, minimal 8 karakter). Untuk menjadikan admin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

Setelah itu logout lalu login lagi supaya role di session ikut berubah. Pilihan role memang sengaja tidak ada di form registrasi.

## Pengujian

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Buka /auth/register | form tampil |
| 2 | Data kosong / email tidak valid | ditolak |
| 3 | Password kurang dari 8 karakter | ditolak |
| 4 | Email sudah dipakai | muncul pesan sudah terdaftar |
| 5 | Registrasi valid | tersimpan, password berupa hash |
| 6 | Login password salah | ditolak dengan pesan umum |
| 7 | Login benar | masuk dashboard |
| 8 | Dashboard tanpa login | diarahkan ke login |
| 9 | Refresh dashboard | tetap login |
| 10 | Logout lalu buka dashboard | diarahkan ke login |
| 11 | Route asal | 404 |
| 12 | User biasa buka /admin/kelola | 403 |

## Screenshot

### Struktur direktori
![Struktur](screenshots/1-struktur.png)

### Registrasi
![Registrasi](screenshots/2-registrasi.png)

### Hash password di database
![Hash](screenshots/3-hash.png)

### Login
![Login](screenshots/4-login.png)

### Dashboard
![Dashboard](screenshots/5-dashboard.png)

### Logout
![Logout](screenshots/6-logout.png)

### Akses tanpa login
![Tanpa login](screenshots/7-tanpa-login.png)

### Pengujian role (403)
![Role](screenshots/8-role.png)

## Kendala dan Solusi

**1. Redirect bisa gagal dengan error "headers already sent".**
`index.php` menyertakan `header.php` dulu baru memanggil modul, sedangkan login dan logout masih perlu memakai `header()`. Solusinya saya tambahkan `ob_start()` di baris awal `index.php`.

**2. Menambah kolom `password_hash` pada tabel yang sudah berisi data.**
Data lama belum punya hash, jadi kolomnya dibuat `NULL` dulu. Setelah akun lama diisi atau dihapus, baru diubah menjadi `NOT NULL`.

## Kesimpulan

Autentikasi dipakai untuk memastikan siapa penggunanya, sedangkan otorisasi menentukan apa yang boleh diakses. Menyembunyikan menu saja tidak cukup, jadi pengecekan login dan role tetap dilakukan di sisi server.
