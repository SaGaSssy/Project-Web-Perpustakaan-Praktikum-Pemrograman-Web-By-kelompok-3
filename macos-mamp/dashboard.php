<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_login();

$conn = db();

function fetch_total(mysqli $conn, string $sql): int
{
    $result = $conn->query($sql);
    if (!$result) {
        return 0;
    }

    $row = $result->fetch_assoc();
    $result->free();

    return (int) ($row['total'] ?? 0);
}

$totalMembers = fetch_total($conn, 'SELECT COUNT(*) AS total FROM members');
$totalBooks = fetch_total($conn, 'SELECT COUNT(*) AS total FROM books');
$totalLoans = fetch_total($conn, 'SELECT COUNT(*) AS total FROM loans');
$totalBorrowed = fetch_total($conn, "SELECT COUNT(*) AS total FROM loans WHERE status = 'dipinjam'");

$latestLoans = $conn->query(
    "SELECT l.kode_pinjam, m.name AS member_name, b.title AS book_title, l.tanggal_pinjam, l.status
     FROM loans l
     INNER JOIN members m ON m.id = l.member_id
     INNER JOIN books b ON b.id = l.book_id
     ORDER BY l.id DESC
     LIMIT 5"
);

$pageTitle = 'Dashboard - Sistem Perpustakaan';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section-head">
    <h1>Dashboard</h1>
    <p>Ringkasan data perpustakaan dan aktivitas peminjaman.</p>
</section>

<section class="cards">
    <article class="card">
        <h3>Total Member</h3>
        <p><?= e($totalMembers); ?></p>
    </article>
    <article class="card">
        <h3>Total Buku</h3>
        <p><?= e($totalBooks); ?></p>
    </article>
    <article class="card">
        <h3>Total Transaksi</h3>
        <p><?= e($totalLoans); ?></p>
    </article>
    <article class="card accent">
        <h3>Sedang Dipinjam</h3>
        <p><?= e($totalBorrowed); ?></p>
    </article>
</section>

<section class="panel">
    <h2>5 Transaksi Terbaru</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Member</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($latestLoans && $latestLoans->num_rows > 0): ?>
                    <?php while ($row = $latestLoans->fetch_assoc()): ?>
                        <tr>
                            <td><?= e($row['kode_pinjam']); ?></td>
                            <td><?= e($row['member_name']); ?></td>
                            <td><?= e($row['book_title']); ?></td>
                            <td><?= e(format_date_id($row['tanggal_pinjam'])); ?></td>
                            <td><span class="badge <?= $row['status'] === 'kembali' ? 'success' : 'warning'; ?>"><?= e(ucfirst($row['status'])); ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">Belum ada transaksi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php
if ($latestLoans instanceof mysqli_result) {
    $latestLoans->free();
}
require_once __DIR__ . '/includes/footer.php';
?>
