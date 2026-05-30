<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_login();

$id = to_int($_GET['id'] ?? 0);
if ($id <= 0) {
    set_flash('error', 'ID transaksi tidak valid.');
    redirect('loans.php');
}

$conn = db();
$conn->begin_transaction();

$result = $conn->query("SELECT id, book_id, status FROM loans WHERE id = {$id} LIMIT 1");
$loan = $result ? $result->fetch_assoc() : null;
if ($result instanceof mysqli_result) {
    $result->free();
}

if (!$loan) {
    $conn->rollback();
    set_flash('error', 'Data transaksi tidak ditemukan.');
    redirect('loans.php');
}

if ($loan['status'] === 'kembali') {
    $conn->rollback();
    set_flash('error', 'Buku pada transaksi ini sudah dikembalikan.');
    redirect('loans.php');
}

$ok = (bool) $conn->query("UPDATE loans SET status = 'kembali', tanggal_kembali = CURDATE(), updated_at = NOW() WHERE id = {$id}");
if ($ok) {
    $bookId = (int) $loan['book_id'];
    $ok = (bool) $conn->query("UPDATE books SET stock = stock + 1 WHERE id = {$bookId}");
}

if ($ok) {
    $conn->commit();
    set_flash('success', 'Buku berhasil dikembalikan.');
    redirect('loans.php');
}

$conn->rollback();
set_flash('error', 'Gagal memproses pengembalian buku.');
redirect('loans.php');
