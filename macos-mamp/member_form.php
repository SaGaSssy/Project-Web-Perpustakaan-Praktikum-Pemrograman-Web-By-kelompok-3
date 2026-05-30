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
    'kode_member' => '',
    'name' => '',
    'gender' => 'L',
    'phone' => '',
    'address' => '',
];

if ($isEdit) {
    $result = $conn->query("SELECT id, kode_member, name, gender, phone, address FROM members WHERE id = {$id} LIMIT 1");
    $found = $result ? $result->fetch_assoc() : null;
    if ($result instanceof mysqli_result) {
        $result->free();
    }

    if (!$found) {
        set_flash('error', 'Data member tidak ditemukan.');
        redirect('members.php');
    }

    $data = $found;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['id'] = to_int($_POST['id'] ?? 0);
    $data['kode_member'] = trim((string) ($_POST['kode_member'] ?? ''));
    $data['name'] = trim((string) ($_POST['name'] ?? ''));
    $data['gender'] = trim((string) ($_POST['gender'] ?? 'L'));
    $data['phone'] = trim((string) ($_POST['phone'] ?? ''));
    $data['address'] = trim((string) ($_POST['address'] ?? ''));

    if ($data['kode_member'] === '' || $data['name'] === '' || $data['phone'] === '' || $data['address'] === '') {
        $errors[] = 'Semua field wajib diisi.';
    }

    if (!in_array($data['gender'], ['L', 'P'], true)) {
        $errors[] = 'Gender hanya boleh L atau P.';
    }

    if (!$errors) {
        $kode = $conn->real_escape_string($data['kode_member']);
        $name = $conn->real_escape_string($data['name']);
        $gender = $conn->real_escape_string($data['gender']);
        $phone = $conn->real_escape_string($data['phone']);
        $address = $conn->real_escape_string($data['address']);

        if ($data['id'] > 0) {
            $sql = "UPDATE members
                    SET kode_member = '{$kode}', name = '{$name}', gender = '{$gender}', phone = '{$phone}', address = '{$address}', updated_at = NOW()
                    WHERE id = {$data['id']}";
        } else {
            $sql = "INSERT INTO members (kode_member, name, gender, phone, address, created_at, updated_at)
                    VALUES ('{$kode}', '{$name}', '{$gender}', '{$phone}', '{$address}', NOW(), NOW())";
        }

        if ($conn->query($sql)) {
            set_flash('success', $data['id'] > 0 ? 'Member berhasil diupdate.' : 'Member berhasil ditambahkan.');
            redirect('members.php');
        }

        if ($conn->errno === 1062) {
            $errors[] = 'Kode member sudah dipakai. Gunakan kode lain.';
        } else {
            $errors[] = 'Gagal menyimpan data member.';
        }
    }
}

$pageTitle = $data['id'] > 0 ? 'Edit Member' : 'Tambah Member';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section-head">
    <h1><?= e($pageTitle); ?></h1>
    <p><?= $data['id'] > 0 ? 'Perbarui data anggota.' : 'Masukkan data anggota baru.'; ?></p>
</section>

<section class="panel form-panel">
    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?= e(implode(' ', $errors)); ?>
        </div>
    <?php endif; ?>

    <form method="post" class="form-grid">
        <input type="hidden" name="id" value="<?= e((string) $data['id']); ?>">

        <label for="kode_member">Kode Member</label>
        <input id="kode_member" name="kode_member" type="text" value="<?= e($data['kode_member']); ?>" placeholder="Contoh: MBR001" required>

        <label for="name">Nama Member</label>
        <input id="name" name="name" type="text" value="<?= e($data['name']); ?>" required>

        <label for="gender">Gender</label>
        <select id="gender" name="gender" required>
            <option value="L" <?= $data['gender'] === 'L' ? 'selected' : ''; ?>>Laki-laki</option>
            <option value="P" <?= $data['gender'] === 'P' ? 'selected' : ''; ?>>Perempuan</option>
        </select>

        <label for="phone">No HP</label>
        <input id="phone" name="phone" type="text" value="<?= e($data['phone']); ?>" required>

        <label for="address">Alamat</label>
        <textarea id="address" name="address" rows="3" required><?= e($data['address']); ?></textarea>

        <div class="form-actions">
            <a href="members.php" class="btn">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
