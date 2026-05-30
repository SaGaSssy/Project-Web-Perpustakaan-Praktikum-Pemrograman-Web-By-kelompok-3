<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_login();

$conn = db();

$id = to_int($_GET['id'] ?? 0);
$isEdit = $id > 0;
$errors = [];

$data = [
    'id' => $id,
    'kode_buku' => '',
    'title' => '',
    'author' => '',
    'publisher' => '',
    'year_published' => date('Y'),
    'stock' => '0',
];

if ($isEdit) {
    $result = $conn->query("SELECT id, kode_buku, title, author, publisher, year_published, stock FROM books WHERE id = {$id} LIMIT 1");
    $found = $result ? $result->fetch_assoc() : null;
    if ($result instanceof mysqli_result) {
        $result->free();
    }

    if (!$found) {
        set_flash('error', 'Data buku tidak ditemukan.');
        redirect('books.php');
    }

    $data = $found;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['id'] = to_int($_POST['id'] ?? 0);
    $data['kode_buku'] = trim((string) ($_POST['kode_buku'] ?? ''));
    $data['title'] = trim((string) ($_POST['title'] ?? ''));
    $data['author'] = trim((string) ($_POST['author'] ?? ''));
    $data['publisher'] = trim((string) ($_POST['publisher'] ?? ''));
    $data['year_published'] = trim((string) ($_POST['year_published'] ?? ''));
    $data['stock'] = trim((string) ($_POST['stock'] ?? '0'));

    if ($data['kode_buku'] === '' || $data['title'] === '' || $data['author'] === '' || $data['publisher'] === '') {
        $errors[] = 'Semua field wajib diisi.';
    }

    $year = (int) $data['year_published'];
    if ($year < 1900 || $year > 2100) {
        $errors[] = 'Tahun terbit tidak valid.';
    }

    if (!ctype_digit($data['stock'])) {
        $errors[] = 'Stok harus berupa angka bulat >= 0.';
    }

    if (!$errors) {
        $kode = $conn->real_escape_string($data['kode_buku']);
        $title = $conn->real_escape_string($data['title']);
        $author = $conn->real_escape_string($data['author']);
        $publisher = $conn->real_escape_string($data['publisher']);
        $stock = (int) $data['stock'];

        if ($data['id'] > 0) {
            $sql = "UPDATE books
                    SET kode_buku = '{$kode}', title = '{$title}', author = '{$author}', publisher = '{$publisher}',
                        year_published = {$year}, stock = {$stock}, updated_at = NOW()
                    WHERE id = {$data['id']}";
        } else {
            $sql = "INSERT INTO books (kode_buku, title, author, publisher, year_published, stock, created_at, updated_at)
                    VALUES ('{$kode}', '{$title}', '{$author}', '{$publisher}', {$year}, {$stock}, NOW(), NOW())";
        }

        if ($conn->query($sql)) {
            set_flash('success', $data['id'] > 0 ? 'Data buku berhasil diupdate.' : 'Buku berhasil ditambahkan.');
            redirect('books.php');
        }

        if ($conn->errno === 1062) {
            $errors[] = 'Kode buku sudah dipakai. Gunakan kode lain.';
        } else {
            $errors[] = 'Gagal menyimpan data buku.';
        }
    }
}

$pageTitle = $data['id'] > 0 ? 'Edit Buku' : 'Tambah Buku';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section-head">
    <h1><?= e($pageTitle); ?></h1>
    <p><?= $data['id'] > 0 ? 'Perbarui data buku.' : 'Masukkan data buku baru.'; ?></p>
</section>

<section class="panel form-panel">
    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?= e(implode(' ', $errors)); ?>
        </div>
    <?php endif; ?>

    <form method="post" class="form-grid">
        <input type="hidden" name="id" value="<?= e((string) $data['id']); ?>">

        <label for="kode_buku">Kode Buku</label>
        <input id="kode_buku" name="kode_buku" type="text" value="<?= e((string) $data['kode_buku']); ?>" placeholder="Contoh: BK001" required>

        <label for="title">Judul Buku</label>
        <input id="title" name="title" type="text" value="<?= e((string) $data['title']); ?>" required>

        <label for="author">Penulis</label>
        <input id="author" name="author" type="text" value="<?= e((string) $data['author']); ?>" required>

        <label for="publisher">Penerbit</label>
        <input id="publisher" name="publisher" type="text" value="<?= e((string) $data['publisher']); ?>" required>

        <label for="year_published">Tahun Terbit</label>
        <input id="year_published" name="year_published" type="number" min="1900" max="2100" value="<?= e((string) $data['year_published']); ?>" required>

        <label for="stock">Stok</label>
        <input id="stock" name="stock" type="number" min="0" value="<?= e((string) $data['stock']); ?>" required>

        <div class="form-actions">
            <a href="books.php" class="btn">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
