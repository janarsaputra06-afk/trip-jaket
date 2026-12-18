<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title ?? 'Dashboard') ?> - <?= e(APP_NAME) ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app-shell">
<aside class="sidebar">
    <a class="brand" href="dashboard.php"><span class="brand-mark small">SA</span><span>SewaAcara<small>Admin Panel</small></span></a>
    <div class="nav-label">MENU UTAMA</div>
    <nav>
        <a class="<?= $current === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">▦ <span>Dashboard</span></a>
        <a class="<?= $current === 'peralatan.php' ? 'active' : '' ?>" href="peralatan.php">▣ <span>Data Peralatan</span></a>
        <a class="<?= $current === 'pelanggan.php' ? 'active' : '' ?>" href="pelanggan.php">♙ <span>Data Pelanggan</span></a>
        <a class="<?= $current === 'transaksi.php' ? 'active' : '' ?>" href="transaksi.php">▤ <span>Transaksi Penyewaan</span></a>
        <a class="<?= $current === 'pengembalian.php' ? 'active' : '' ?>" href="pengembalian.php">↩ <span>Pengembalian</span></a>
        <a class="<?= $current === 'laporan.php' ? 'active' : '' ?>" href="laporan.php">▥ <span>Laporan</span></a>
    </nav>
    <div class="sidebar-bottom"><div class="admin-mini">A</div><div><b>Administrator</b><small>Pengelola Sistem</small></div><a class="logout-link" href="logout.php" title="Keluar">↪</a></div>
</aside>
<main class="main-content">
<header class="topbar"><div><span class="topbar-title"><?= e($page_title ?? '') ?></span><span class="topbar-sub">Sistem Informasi Penyewaan Peralatan Acara</span></div><div class="top-user">● &nbsp; Admin</div></header>
<div class="content">
<?php show_flash(); ?>
