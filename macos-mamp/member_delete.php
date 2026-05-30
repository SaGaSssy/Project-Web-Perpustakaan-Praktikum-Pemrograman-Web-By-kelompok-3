<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_login();

$id = to_int($_GET['id'] ?? 0);
if ($id <= 0) {
    set_flash('error', 'ID member tidak valid.');
    redirect('members.php');
}

$conn = db();

if ($conn->query("DELETE FROM members WHERE id = {$id}")) {
    if ($conn->affected_rows > 0) {
        set_flash('success', 'Data member berhasil dihapus.');
    } else {
        set_flash('error', 'Data member tidak ditemukan.');
    }
    redirect('members.php');
}

if ($conn->errno === 1451) {
    set_flash('error', 'Member tidak bisa dihapus karena masih dipakai pada transaksi peminjaman.');
} else {
    set_flash('error', 'Gagal menghapus member.');
}

redirect('members.php');
