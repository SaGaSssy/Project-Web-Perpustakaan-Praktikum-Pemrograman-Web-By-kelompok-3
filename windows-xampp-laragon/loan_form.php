<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_login();

$conn = db();

function generate_loan_code(mysqli $conn): string
{
    $result = $conn->query('SELECT MAX(id) AS max_id FROM loans');
    $maxId = 0;

    if ($result) {
        $row = $result->fetch_assoc();
        $maxId = (int) ($row['max_id'] ?? 0);
        $result->free();
    }

    return 'PJM' . str_pad((string) ($maxId + 1), 4, '0', STR_PAD_LEFT);
}

function load_members(mysqli $conn): array
{
    $items = [];
    $result = $conn->query('SELECT id, kode_member, name FROM members ORDER BY name ASC');

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        $result->free();
    }

    return $items;
}

function load_books(mysqli $conn): array
{
    $items = [];
    $result = $conn->query('SELECT id, kode_buku, title, stock FROM books ORDER BY title ASC');

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        $result->free();
    }

    return $items;
}

$id = to_int($_GET['id'] ?? 0);
$isEdit = $id > 0;
$errors = [];

$data = [
    'id' => $id,
    'kode_pinjam' => generate_loan_code($conn),
    'member_id' => 0,
    'book_id' => 0,
    'tanggal_pinjam' => date('Y-m-d'),
    'tanggal_jatuh_tempo' => date('Y-m-d', strtotime('+7 days')),
    'tanggal_kembali' => '',
    'status' => 'dipinjam',
    'notes' => '',
];

if ($isEdit) {
    $result = $conn->query("SELECT id, kode_pinjam, member_id, book_id, tanggal_pinjam, tanggal_jatuh_tempo, tanggal_kembali, status, notes FROM loans WHERE id = {$id} LIMIT 1");
    $found = $result ? $result->fetch_assoc() : null;

    if ($result instanceof mysqli_result) {
        $result->free();
    }

    if (!$found) {
        set_flash('error', 'Data peminjaman tidak ditemukan.');
        redirect('loans.php');
    }

    $data = $found;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['id'] = to_int($_POST['id'] ?? 0);
    $data['kode_pinjam'] = trim((string) ($_POST['kode_pinjam'] ?? $data['kode_pinjam']));
    $data['member_id'] = to_int($_POST['member_id'] ?? 0);
    $data['book_id'] = to_int($_POST['book_id'] ?? 0);
    $data['tanggal_pinjam'] = trim((string) ($_POST['tanggal_pinjam'] ?? ''));
    $data['tanggal_jatuh_tempo'] = trim((string) ($_POST['tanggal_jatuh_tempo'] ?? ''));
    $data['tanggal_kembali'] = trim((string) ($_POST['tanggal_kembali'] ?? ''));
    $data['status'] = trim((string) ($_POST['status'] ?? 'dipinjam'));
    $data['notes'] = trim((string) ($_POST['notes'] ?? ''));

    if ($data['member_id'] <= 0 || $data['book_id'] <= 0 || $data['tanggal_pinjam'] === '' || $data['tanggal_jatuh_tempo'] === '') {
        $errors[] = 'Member, buku, tanggal pinjam, dan jatuh tempo wajib diisi.';
    }

    if (!in_array($data['status'], ['dipinjam', 'kembali'], true)) {
        $errors[] = 'Status tidak valid.';
    }

    if (strtotime($data['tanggal_jatuh_tempo']) < strtotime($data['tanggal_pinjam'])) {
        $errors[] = 'Tanggal jatuh tempo tidak boleh sebelum tanggal pinjam.';
    }

    if (!$errors) {
        $returnDateSql = 'NULL';
        if ($data['status'] === 'kembali') {
            $data['tanggal_kembali'] = $data['tanggal_kembali'] !== '' ? $data['tanggal_kembali'] : date('Y-m-d');
            $returnDateSql = "'" . $conn->real_escape_string($data['tanggal_kembali']) . "'";
        } else {
            $data['tanggal_kembali'] = '';
        }

        $kode = $conn->real_escape_string($data['kode_pinjam']);
        $notes = $conn->real_escape_string($data['notes']);
        $tglPinjam = $conn->real_escape_string($data['tanggal_pinjam']);
        $tglJatuhTempo = $conn->real_escape_string($data['tanggal_jatuh_tempo']);

        $conn->begin_transaction();
        $ok = true;
        $message = '';

        if ($data['id'] > 0) {
            $oldResult = $conn->query("SELECT id, book_id, status FROM loans WHERE id = {$data['id']} LIMIT 1");
            $oldLoan = $oldResult ? $oldResult->fetch_assoc() : null;
            if ($oldResult instanceof mysqli_result) {
                $oldResult->free();
            }

            if (!$oldLoan) {
                $ok = false;
                $message = 'Data peminjaman tidak ditemukan.';
            }

            if ($ok && $oldLoan['status'] === 'dipinjam') {
                $oldBookId = (int) $oldLoan['book_id'];
                $ok = (bool) $conn->query("UPDATE books SET stock = stock + 1 WHERE id = {$oldBookId}");
                if (!$ok) {
                    $message = 'Gagal memperbarui stok buku lama.';
                }
            }

            if ($ok && $data['status'] === 'dipinjam') {
                $stockResult = $conn->query("SELECT stock FROM books WHERE id = {$data['book_id']} LIMIT 1");
                $stockRow = $stockResult ? $stockResult->fetch_assoc() : null;
                if ($stockResult instanceof mysqli_result) {
                    $stockResult->free();
                }

                if (!$stockRow || (int) $stockRow['stock'] < 1) {
                    $ok = false;
                    $message = 'Stok buku tidak mencukupi untuk dipinjam.';
                }

                if ($ok) {
                    $ok = (bool) $conn->query("UPDATE books SET stock = stock - 1 WHERE id = {$data['book_id']}");
                    if (!$ok) {
                        $message = 'Gagal memperbarui stok buku baru.';
                    }
                }
            }

            if ($ok) {
                $updateSql = "UPDATE loans
                              SET member_id = {$data['member_id']},
                                  book_id = {$data['book_id']},
                                  tanggal_pinjam = '{$tglPinjam}',
                                  tanggal_jatuh_tempo = '{$tglJatuhTempo}',
                                  tanggal_kembali = {$returnDateSql},
                                  status = '{$data['status']}',
                                  notes = '{$notes}',
                                  updated_at = NOW()
                              WHERE id = {$data['id']}";

                $ok = (bool) $conn->query($updateSql);
                if (!$ok) {
                    $message = 'Gagal mengupdate transaksi peminjaman.';
                }
            }
        } else {
            if ($data['status'] === 'dipinjam') {
                $stockResult = $conn->query("SELECT stock FROM books WHERE id = {$data['book_id']} LIMIT 1");
                $stockRow = $stockResult ? $stockResult->fetch_assoc() : null;
                if ($stockResult instanceof mysqli_result) {
                    $stockResult->free();
                }

                if (!$stockRow || (int) $stockRow['stock'] < 1) {
                    $ok = false;
                    $message = 'Stok buku tidak mencukupi untuk dipinjam.';
                }

                if ($ok) {
                    $ok = (bool) $conn->query("UPDATE books SET stock = stock - 1 WHERE id = {$data['book_id']}");
                    if (!$ok) {
                        $message = 'Gagal memperbarui stok buku.';
                    }
                }
            }

            if ($ok) {
                $insertSql = "INSERT INTO loans (kode_pinjam, member_id, book_id, tanggal_pinjam, tanggal_jatuh_tempo, tanggal_kembali, status, notes, created_at, updated_at)
                              VALUES ('{$kode}', {$data['member_id']}, {$data['book_id']}, '{$tglPinjam}', '{$tglJatuhTempo}', {$returnDateSql}, '{$data['status']}', '{$notes}', NOW(), NOW())";
                $ok = (bool) $conn->query($insertSql);

                if (!$ok) {
                    $message = $conn->errno === 1062 ? 'Kode pinjam sudah terpakai. Coba simpan lagi.' : 'Gagal menambah transaksi peminjaman.';
                }
            }
        }

        if ($ok) {
            $conn->commit();
            set_flash('success', $data['id'] > 0 ? 'Transaksi peminjaman berhasil diupdate.' : 'Transaksi peminjaman berhasil ditambahkan.');
            redirect('loans.php');
        }

        $conn->rollback();
        $errors[] = $message !== '' ? $message : 'Terjadi kesalahan saat menyimpan transaksi.';
    }
}

$members = load_members($conn);
$books = load_books($conn);

$pageTitle = $data['id'] > 0 ? 'Edit Peminjaman' : 'Tambah Peminjaman';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section-head">
    <h1><?= e($pageTitle); ?></h1>
    <p><?= $data['id'] > 0 ? 'Perbarui data transaksi.' : 'Buat transaksi peminjaman baru.'; ?></p>
</section>

<section class="panel form-panel">
    <?php if ($errors): ?>
        <div class="alert alert-error"><?= e(implode(' ', $errors)); ?></div>
    <?php endif; ?>

    <form method="post" class="form-grid">
        <input type="hidden" name="id" value="<?= e((string) $data['id']); ?>">

        <label for="kode_pinjam">Kode Pinjam</label>
        <input id="kode_pinjam" name="kode_pinjam" type="text" value="<?= e((string) $data['kode_pinjam']); ?>" readonly>

        <label for="member_id">Member</label>
        <select id="member_id" name="member_id" required>
            <option value="">Pilih member</option>
            <?php foreach ($members as $member): ?>
                <option value="<?= e($member['id']); ?>" <?= (int) $data['member_id'] === (int) $member['id'] ? 'selected' : ''; ?>>
                    <?= e($member['kode_member'] . ' - ' . $member['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="book_id">Buku</label>
        <select id="book_id" name="book_id" required>
            <option value="">Pilih buku</option>
            <?php foreach ($books as $book): ?>
                <?php $bookStock = (int) $book['stock']; ?>
                <option value="<?= e($book['id']); ?>" <?= (int) $data['book_id'] === (int) $book['id'] ? 'selected' : ''; ?>>
                    <?= e($book['kode_buku'] . ' - ' . $book['title'] . ' (stok: ' . $bookStock . ')'); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="tanggal_pinjam">Tanggal Pinjam</label>
        <input id="tanggal_pinjam" name="tanggal_pinjam" type="date" value="<?= e((string) $data['tanggal_pinjam']); ?>" required>

        <label for="tanggal_jatuh_tempo">Tanggal Jatuh Tempo</label>
        <input id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo" type="date" value="<?= e((string) $data['tanggal_jatuh_tempo']); ?>" required>

        <label for="status">Status</label>
        <select id="status" name="status" required>
            <option value="dipinjam" <?= $data['status'] === 'dipinjam' ? 'selected' : ''; ?>>Dipinjam</option>
            <option value="kembali" <?= $data['status'] === 'kembali' ? 'selected' : ''; ?>>Kembali</option>
        </select>

        <label for="tanggal_kembali">Tanggal Kembali</label>
        <input id="tanggal_kembali" name="tanggal_kembali" type="date" value="<?= e((string) $data['tanggal_kembali']); ?>">

        <label for="notes">Catatan</label>
        <textarea id="notes" name="notes" rows="3" placeholder="Opsional"><?= e((string) $data['notes']); ?></textarea>

        <div class="form-actions">
            <a href="loans.php" class="btn">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
