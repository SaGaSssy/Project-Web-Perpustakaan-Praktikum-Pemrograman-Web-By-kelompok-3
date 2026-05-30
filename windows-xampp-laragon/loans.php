<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_login();

$conn = db();
$q = trim((string) ($_GET['q'] ?? ''));

$sql = "SELECT l.id, l.kode_pinjam, l.tanggal_pinjam, l.tanggal_jatuh_tempo, l.tanggal_kembali, l.status,
               m.name AS member_name, b.title AS book_title
        FROM loans l
        INNER JOIN members m ON m.id = l.member_id
        INNER JOIN books b ON b.id = l.book_id";

if ($q !== '') {
    $escaped = $conn->real_escape_string($q);
    $sql .= " WHERE l.kode_pinjam LIKE '%{$escaped}%' OR m.name LIKE '%{$escaped}%' OR b.title LIKE '%{$escaped}%' OR l.status LIKE '%{$escaped}%'";
}

$sql .= ' ORDER BY l.id DESC';

$result = $conn->query($sql);

$pageTitle = 'Data Peminjaman';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section-head row-between">
    <div>
        <h1>Peminjaman & Pengembalian</h1>
        <p>Kelola transaksi peminjaman buku perpustakaan.</p>
    </div>
    <a href="loan_form.php" class="btn btn-primary">+ Tambah Peminjaman</a>
</section>

<section class="panel">
    <form method="get" class="search-bar">
        <input type="text" name="q" placeholder="Cari kode pinjam, member, buku, status" value="<?= e($q); ?>">
        <button type="submit" class="btn">Cari</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Member</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= e($row['kode_pinjam']); ?></td>
                            <td><?= e($row['member_name']); ?></td>
                            <td><?= e($row['book_title']); ?></td>
                            <td><?= e(format_date_id($row['tanggal_pinjam'])); ?></td>
                            <td><?= e(format_date_id($row['tanggal_jatuh_tempo'])); ?></td>
                            <td><?= e(format_date_id($row['tanggal_kembali'])); ?></td>
                            <td><span class="badge <?= $row['status'] === 'kembali' ? 'success' : 'warning'; ?>"><?= e(ucfirst($row['status'])); ?></span></td>
                            <td class="actions">
                                <a class="btn btn-small" href="loan_form.php?id=<?= e($row['id']); ?>">Edit</a>
                                <?php if ($row['status'] === 'dipinjam'): ?>
                                    <a class="btn btn-small btn-success js-confirm-return" href="loan_return.php?id=<?= e($row['id']); ?>">Kembalikan</a>
                                <?php endif; ?>
                                <a class="btn btn-small btn-danger js-confirm-delete" href="loan_delete.php?id=<?= e($row['id']); ?>">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">Data peminjaman belum tersedia.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php
if ($result instanceof mysqli_result) {
    $result->free();
}
require_once __DIR__ . '/includes/footer.php';
?>
