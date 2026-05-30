<?php

declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Sistem Perpustakaan';
$currentPage = basename($_SERVER['PHP_SELF']);
$flashData = flash();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <div class="brand">
            <span class="brand-mark">Perpustakaan</span>
            <small>Praktikum Pemrograman Web</small>
        </div>

        <?php if (is_logged_in()): ?>
            <nav class="main-nav" aria-label="Menu utama">
                <a class="<?= $currentPage === 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">Dashboard</a>
                <a class="<?= $currentPage === 'members.php' ? 'active' : ''; ?>" href="members.php">Member</a>
                <a class="<?= $currentPage === 'books.php' ? 'active' : ''; ?>" href="books.php">Buku</a>
                <a class="<?= $currentPage === 'loans.php' ? 'active' : ''; ?>" href="loans.php">Peminjaman</a>
                <a href="logout.php">Logout</a>
            </nav>
        <?php endif; ?>
    </div>
</header>

<main class="container page-content">
    <?php if ($flashData): ?>
        <div class="alert alert-<?= e($flashData['type']); ?>">
            <?= e($flashData['message']); ?>
        </div>
    <?php endif; ?>
