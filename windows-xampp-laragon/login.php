<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $errorMessage = 'Username dan password wajib diisi.';
    } else {
        $conn = db();
        $usernameEscaped = $conn->real_escape_string($username);
        $sql = "SELECT id, name, username, password FROM users WHERE username = '{$usernameEscaped}' LIMIT 1";
        $result = $conn->query($sql);

        if ($result === false) {
            $errorMessage = 'Database belum siap. Pastikan file database/perpustakaan.sql sudah di-import.';
            $result = null;
        }

        $user = $result ? $result->fetch_assoc() : null;

        if ($result) {
            $result->free();
        }

        if ($user) {
            $storedPassword = (string) $user['password'];
            $isValid = password_verify($password, $storedPassword) || hash_equals($storedPassword, $password);

            if ($isValid) {
                login_user($user);
                set_flash('success', 'Login berhasil. Selamat datang!');
                redirect('dashboard.php');
            }
        }

        if ($errorMessage === '') {
            $errorMessage = 'Username atau password salah.';
        }
    }
}

$pageTitle = 'Login - Sistem Perpustakaan';
require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-card">
    <h1>Login Sistem</h1>
    <p>Masuk untuk mengelola data perpustakaan.</p>

    <?php if ($errorMessage !== ''): ?>
        <div class="alert alert-error"><?= e($errorMessage); ?></div>
    <?php endif; ?>

    <form method="post" class="form-grid">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" placeholder="Masukkan username" value="<?= old('username'); ?>" required>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" placeholder="Masukkan password" required>

        <button type="submit" class="btn btn-primary">Login</button>
    </form>

    <small class="hint">Akun awal: <b>admin</b> / <b>admin123</b></small>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
