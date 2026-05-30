<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_login();

$conn = db();
$q = trim((string) ($_GET['q'] ?? ''));

$sql = 'SELECT id, kode_member, name, gender, phone, address FROM members';
if ($q !== '') {
    $escaped = $conn->real_escape_string($q);
    $sql .= " WHERE kode_member LIKE '%{$escaped}%' OR name LIKE '%{$escaped}%' OR phone LIKE '%{$escaped}%'";
}
$sql .= ' ORDER BY id DESC';

$result = $conn->query($sql);

$pageTitle = 'Data Member';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section-head row-between">
    <div>
        <h1>Data Member</h1>
        <p>Kelola data anggota perpustakaan.</p>
    </div>
    <a href="member_form.php" class="btn btn-primary">+ Tambah Member</a>
</section>

<section class="panel">
    <form method="get" class="search-bar">
        <input type="text" name="q" placeholder="Cari kode, nama, atau no HP" value="<?= e($q); ?>">
        <button type="submit" class="btn">Cari</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Gender</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= e($row['kode_member']); ?></td>
                            <td><?= e($row['name']); ?></td>
                            <td><?= e($row['gender']); ?></td>
                            <td><?= e($row['phone']); ?></td>
                            <td><?= e($row['address']); ?></td>
                            <td class="actions">
                                <a class="btn btn-small" href="member_form.php?id=<?= e($row['id']); ?>">Edit</a>
                                <a class="btn btn-small btn-danger js-confirm-delete" href="member_delete.php?id=<?= e($row['id']); ?>">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">Data member belum tersedia.</td>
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
