<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_login();

$conn = db();
$q = trim((string) ($_GET['q'] ?? ''));

$sql = 'SELECT id, kode_buku, title, author, publisher, year_published, stock FROM books';
if ($q !== '') {
    $escaped = $conn->real_escape_string($q);
    $sql .= " WHERE kode_buku LIKE '%{$escaped}%' OR title LIKE '%{$escaped}%' OR author LIKE '%{$escaped}%'";
}
$sql .= ' ORDER BY id DESC';

$result = $conn->query($sql);

$pageTitle = 'Data Buku';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section-head row-between">
    <div>
        <h1>Data Buku</h1>
        <p>Kelola koleksi buku perpustakaan.</p>
    </div>
    <a href="book_form.php" class="btn btn-primary">+ Tambah Buku</a>
</section>

<section class="panel">
    <form method="get" class="search-bar">
        <input type="text" name="q" placeholder="Cari kode, judul, atau penulis" value="<?= e($q); ?>">
        <button type="submit" class="btn">Cari</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= e($row['kode_buku']); ?></td>
                            <td><?= e($row['title']); ?></td>
                            <td><?= e($row['author']); ?></td>
                            <td><?= e($row['publisher']); ?></td>
                            <td><?= e($row['year_published']); ?></td>
                            <td><?= e($row['stock']); ?></td>
                            <td class="actions">
                                <a class="btn btn-small" href="book_form.php?id=<?= e($row['id']); ?>">Edit</a>
                                <a class="btn btn-small btn-danger js-confirm-delete" href="book_delete.php?id=<?= e($row['id']); ?>">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">Data buku belum tersedia.</td>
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
