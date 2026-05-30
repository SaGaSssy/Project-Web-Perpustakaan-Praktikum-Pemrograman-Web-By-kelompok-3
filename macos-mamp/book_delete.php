<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_login();

$id = to_int($_GET['id'] ?? 0);
if ($id <= 0) {
    set_flash('error', 'ID buku tidak valid.');
    redirect('books.php');
}

$conn = db();

if ($conn->query("DELETE FROM books WHERE id = {$id}")) {
    if ($conn->affected_rows > 0) {
        set_flash('success', 'Data buku berhasil dihapus.');
    } else {
        set_flash('error', 'Data buku tidak ditemukan.');
    }
    redirect('books.php');
}

if ($conn->errno === 1451) {
    set_flash('error', 'Buku tidak bisa dihapus karena masih dipakai pada transaksi peminjaman.');
} else {
    set_flash('error', 'Gagal menghapus buku.');
}

redirect('books.php');
