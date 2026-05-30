# Website Perpustakaan (Windows XAMPP / Laragon)

Proyek ini dibuat sesuai studi kasus praktikum:
- Login autentikasi
- Semua halaman dilindungi session (wajib login)
- CRUD data `Member`
- CRUD data `Buku`
- CRUD data `Peminjaman/Pengembalian`
- Update stok buku otomatis saat pinjam/kembali

## 1) Kebutuhan
- VSCode
- Salah satu server lokal Windows: `XAMPP` atau `Laragon`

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

Paket Windows ini memakai konfigurasi default:
- Host: `127.0.0.1`
- Port: `3306`
- User: `root`
- Password: kosong
- Database yang dicek otomatis: `perpustakaan_db` lalu `perpustakaan`

Jika MySQL temanmu memakai password, isi variabel `$pass` di `config/database.php`.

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

## 7) Catatan
- Sistem login mendukung password plaintext dan hash (`password_hash`).
- Untuk produksi, ganti password user dengan hash dan perketat validasi/security.
