# Panduan Windows XAMPP / Laragon

Paket ini adalah versi Windows dari website perpustakaan.

## Login Awal
- Username: `admin`
- Password: `admin123`

## Cara Menjalankan di XAMPP
1. Extract folder ini ke `C:\xampp\htdocs\perpustakaan-web`.
2. Jalankan `Apache` dan `MySQL` dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Import file `database/perpustakaan.sql`.
5. Buka `http://localhost/perpustakaan-web/`.

## Cara Menjalankan di Laragon
1. Extract folder ini ke `C:\laragon\www\perpustakaan-web`.
2. Jalankan `Apache/Nginx` dan `MySQL` dari Laragon.
3. Buka `http://localhost/phpmyadmin`.
4. Import file `database/perpustakaan.sql`.
5. Buka `http://localhost/perpustakaan-web/`.
6. Jika auto virtual host Laragon aktif, bisa juga buka `http://perpustakaan-web.test/`.

## Konfigurasi Database
File koneksi ada di `config/database.php`.

Default paket ini:
- Host: `127.0.0.1`
- User: `root`
- Password: kosong
- Port: `3306`
- Database yang dicek otomatis: `perpustakaan_db` lalu `perpustakaan`

Kalau MySQL temanmu pakai password, isi variabel `$pass` di `config/database.php`.
