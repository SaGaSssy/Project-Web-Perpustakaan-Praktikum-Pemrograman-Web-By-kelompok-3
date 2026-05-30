# Website Perpustakaan (PHP + MySQL)

Proyek ini dibuat sesuai studi kasus praktikum:
- Login autentikasi
- Semua halaman dilindungi session (wajib login)
- CRUD data `Member`
- CRUD data `Buku`
- CRUD data `Peminjaman/Pengembalian`
- Update stok buku otomatis saat pinjam/kembali

## 1) Kebutuhan
- VSCode
- Salah satu server lokal: `XAMPP`, `Laragon`, atau `MAMP`

## 2) Struktur Folder

```text
.
├── assets
│   ├── css/style.css
│   └── js/app.js
├── config/database.php
├── database/perpustakaan.sql
├── includes/
├── index.php
├── login.php
├── dashboard.php
├── members.php
├── books.php
├── loans.php
└── ...
```

## 3) Setup Database
1. Buka phpMyAdmin dari server lokal kamu.
2. Import file `database/perpustakaan.sql`.
3. Database `perpustakaan_db` akan otomatis dibuat beserta tabel dan data awal.

Akun awal login:
- Username: `admin`
- Password: `admin123`

## 4) Konfigurasi Koneksi
File: `config/database.php`

Aplikasi sudah mendukung auto profile:
- `XAMPP/Laragon` default: `127.0.0.1:3306`, user `root`, password kosong.
- `MAMP` default: `127.0.0.1:8889`, user `root`, password `root`.

Jika mau override manual, set environment variable ini:
- `DB_HOST`
- `DB_USER`
- `DB_PASS`
- `DB_NAME`
- `DB_PORT`

## 5) Menjalankan di XAMPP (Windows)
1. Copy folder proyek ke:
   - `C:\xampp\htdocs\perpustakaan-web`
2. Jalankan `Apache` dan `MySQL` dari XAMPP Control Panel.
3. Import SQL di phpMyAdmin:
   - `http://localhost/phpmyadmin`
4. Buka aplikasi:
   - `http://localhost/perpustakaan-web/`

## 6) Menjalankan di Laragon (Windows)
1. Copy folder proyek ke:
   - `C:\laragon\www\perpustakaan-web`
2. Start `Apache/Nginx` dan `MySQL` dari Laragon.
3. Import SQL di phpMyAdmin:
   - `http://localhost/phpmyadmin`
4. Buka aplikasi:
   - `http://localhost/perpustakaan-web/`
   - atau `http://perpustakaan-web.test/` (jika auto virtual host Laragon aktif)

## 7) Menjalankan di MAMP (macOS)
1. Copy folder proyek ke:
   - `/Applications/MAMP/htdocs/perpustakaan-web`
2. Jalankan Apache & MySQL dari MAMP.
3. Import SQL di phpMyAdmin MAMP.
4. Buka aplikasi:
   - `http://localhost:8888/perpustakaan-web/`

## 8) Catatan
- Sistem login mendukung password plaintext dan hash (`password_hash`).
- Untuk produksi, ganti password user dengan hash dan perketat validasi/security.
