CREATE DATABASE IF NOT EXISTS latihan_oop;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    isi TEXT NOT NULL
);

-- Kalau tabel users dari Praktikum 10 sudah ada, jalankan ini:
-- ALTER TABLE users
--   ADD COLUMN password_hash VARCHAR(255) NULL,
--   ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
-- ALTER TABLE users ADD UNIQUE (email);
-- (isi/hapus akun lama yang hash-nya kosong, baru jalankan baris berikut)
-- ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;
