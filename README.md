# Website Perpustakaan

Repository ini berisi dua versi website perpustakaan untuk kebutuhan pengecekan dan presentasi.

## Isi Repository
- `macos-mamp`: versi untuk macOS dengan MAMP.
- `windows-xampp-laragon`: versi untuk Windows dengan XAMPP atau Laragon.

## Fitur Aplikasi
- Login dan session.
- Proteksi halaman sebelum login.
- CRUD data member.
- CRUD data buku.
- CRUD peminjaman dan pengembalian.
- Update stok buku otomatis saat buku dipinjam atau dikembalikan.

## Akun Login Awal
- Username: `admin`
- Password: `admin123`

## Database
Import file SQL berikut sesuai versi yang dipakai:
- `macos-mamp/database/perpustakaan.sql`
- `windows-xampp-laragon/database/perpustakaan.sql`

## Menjalankan Versi macOS MAMP
1. Copy folder `macos-mamp` ke `/Applications/MAMP/htdocs/perpustakaan-web`.
2. Jalankan Apache dan MySQL di MAMP.
3. Import `database/perpustakaan.sql` lewat phpMyAdmin MAMP.
4. Buka `http://localhost:8888/perpustakaan-web/`.

## Menjalankan Versi Windows XAMPP
1. Copy folder `windows-xampp-laragon` ke `C:\xampp\htdocs\perpustakaan-web`.
2. Jalankan Apache dan MySQL di XAMPP Control Panel.
3. Import `database/perpustakaan.sql` lewat `http://localhost/phpmyadmin`.
4. Buka `http://localhost/perpustakaan-web/`.

## Menjalankan Versi Windows Laragon
1. Copy folder `windows-xampp-laragon` ke `C:\laragon\www\perpustakaan-web`.
2. Jalankan Apache/Nginx dan MySQL di Laragon.
3. Import `database/perpustakaan.sql` lewat phpMyAdmin.
4. Buka `http://localhost/perpustakaan-web/` atau `http://perpustakaan-web.test/`.

## Catatan
Jika nama database hasil import menjadi `perpustakaan`, aplikasi tetap bisa berjalan karena konfigurasi sudah mengecek `perpustakaan_db` dan `perpustakaan`.
