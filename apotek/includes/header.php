<?php
// includes/header.php
$projectRoot = realpath(__DIR__ . '/..');
$scriptDir = realpath(dirname($_SERVER['SCRIPT_FILENAME'] ?? __FILE__));
$relativeDir = '';

if ($projectRoot && $scriptDir && strpos($scriptDir, $projectRoot) === 0) {
    $relativeDir = trim(substr($scriptDir, strlen($projectRoot)), DIRECTORY_SEPARATOR);
}

$depth = $relativeDir === '' ? 0 : count(explode(DIRECTORY_SEPARATOR, $relativeDir));
$base  = str_repeat('../', $depth);
$section = $relativeDir === '' ? '' : explode(DIRECTORY_SEPARATOR, $relativeDir)[0];
$scriptName = basename($_SERVER['SCRIPT_FILENAME'] ?? '');

$navItems = [
    ['Dashboard', 'D', $base . 'index.php', $section === '' && $scriptName === 'index.php'],
    ['Data Obat', 'O', $base . 'obat/index.php', $section === 'obat'],
    ['Kategori', 'K', $base . 'kategori/index.php', $section === 'kategori'],
    ['Supplier', 'S', $base . 'supplier/index.php', $section === 'supplier'],
    ['Stok Masuk', 'IN', $base . 'transaksi_masuk/index.php', $section === 'transaksi_masuk'],
    ['Stok Keluar', 'OUT', $base . 'transaksi_keluar/index.php', $section === 'transaksi_keluar'],
];
$stylesheetPath = __DIR__ . '/../assets/css/style.css';

// Data user yang sedang login
$loggedInUser = $_SESSION['nama_lengkap'] ?? $_SESSION['username'] ?? 'User';
$loggedInRole = $_SESSION['role'] ?? 'user';
$roleLabel    = $loggedInRole === 'admin' ? 'Administrator' : ($loggedInRole === 'apoteker' ? 'Apoteker' : 'Staff');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apotek Sehat Mandiri - Stok Obat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
    <style>
        <?php if (is_file($stylesheetPath)) { readfile($stylesheetPath); } ?>
    </style>
</head>
<body>
<nav class="navbar">
    <a class="nav-brand" href="<?= $base ?>index.php">
        <span class="brand-mark">AS</span>
        <span class="brand-text">
            <strong>Apotek Sehat Mandiri</strong>
            <small>Manajemen Stok Obat</small>
        </span>
    </a>
    <ul class="nav-links">
        <?php foreach ($navItems as [$label, $icon, $href, $active]): ?>
        <li>
            <a href="<?= $href ?>" class="<?= $active ? 'active' : '' ?>">
                <span class="nav-link-icon"><?= $icon ?></span>
                <span><?= $label ?></span>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>
    <div class="nav-user">
        <div class="nav-user-info">
            <div class="nav-user-avatar"><?= strtoupper(mb_substr($loggedInUser, 0, 1)) ?></div>
            <div class="nav-user-detail">
                <strong><?= htmlspecialchars($loggedInUser) ?></strong>
                <small><?= $roleLabel ?></small>
            </div>
        </div>
        <a href="<?= $base ?>logout.php" class="nav-logout-btn" title="Logout" onclick="return confirm('Yakin ingin keluar dari sistem?')">
            <span>Keluar</span>
        </a>
    </div>
</nav>
<main class="main-content">
