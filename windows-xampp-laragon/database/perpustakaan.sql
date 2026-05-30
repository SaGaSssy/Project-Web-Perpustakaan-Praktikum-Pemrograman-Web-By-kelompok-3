DROP DATABASE IF EXISTS perpustakaan_db;
CREATE DATABASE perpustakaan_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perpustakaan_db;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE members (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_member VARCHAR(30) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    gender ENUM('L', 'P') NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE books (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_buku VARCHAR(30) NOT NULL UNIQUE,
    title VARCHAR(180) NOT NULL,
    author VARCHAR(120) NOT NULL,
    publisher VARCHAR(120) NOT NULL,
    year_published YEAR NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE loans (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_pinjam VARCHAR(30) NOT NULL UNIQUE,
    member_id INT UNSIGNED NOT NULL,
    book_id INT UNSIGNED NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_jatuh_tempo DATE NOT NULL,
    tanggal_kembali DATE DEFAULT NULL,
    status ENUM('dipinjam', 'kembali') NOT NULL DEFAULT 'dipinjam',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_loans_member FOREIGN KEY (member_id) REFERENCES members(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_loans_book FOREIGN KEY (book_id) REFERENCES books(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO users (name, username, password) VALUES
('Administrator', 'admin', 'admin123');

INSERT INTO members (kode_member, name, gender, phone, address) VALUES
('MBR001', 'Andi Pratama', 'L', '081234567801', 'Jl. Melati No. 10, Surakarta'),
('MBR002', 'Siti Rahma', 'P', '081234567802', 'Jl. Kenanga No. 5, Solo'),
('MBR003', 'Budi Santoso', 'L', '081234567803', 'Jl. Anggrek No. 8, Sukoharjo');

INSERT INTO books (kode_buku, title, author, publisher, year_published, stock) VALUES
('BK001', 'Pemrograman Web Dasar', 'Rudi Hartono', 'Informatika Press', 2021, 6),
('BK002', 'Basis Data Modern', 'Lina Kusuma', 'Tekno Media', 2020, 4),
('BK003', 'Algoritma dan Struktur Data', 'Fajar Nugroho', 'Nusantara Books', 2022, 5);
