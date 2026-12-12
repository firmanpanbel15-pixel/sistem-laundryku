<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$flashMessage = get_flash();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | <?= APP_NAME ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="<?= BASE_URL ?>/index.php"><span class="brand-mark">L</span><span>LaundryKu<small>Management System</small></span></a>
    <div class="nav-label">MENU UTAMA</div>
    <nav>
      <a class="<?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php">▦ <span>Dashboard</span></a>
      <a class="<?= ($active ?? '') === 'orders' ? 'active' : '' ?>" href="<?= BASE_URL ?>/orders.php">▤ <span>Data Pesanan</span></a>
      <a class="<?= ($active ?? '') === 'customers' ? 'active' : '' ?>" href="<?= BASE_URL ?>/customers.php">♙ <span>Pelanggan</span></a>
      <a class="<?= ($active ?? '') === 'services' ? 'active' : '' ?>" href="<?= BASE_URL ?>/services.php">◇ <span>Layanan & Harga</span></a>
      <a class="<?= ($active ?? '') === 'reports' ? 'active' : '' ?>" href="<?= BASE_URL ?>/reports.php">▥ <span>Laporan</span></a>
      <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
      <div class="nav-label nav-spaced">PENGATURAN</div>
      <a class="<?= ($active ?? '') === 'users' ? 'active' : '' ?>" href="<?= BASE_URL ?>/users.php">⚙ <span>Pengguna</span></a>
      <?php endif; ?>
    </nav>
    <div class="sidebar-bottom"><div class="avatar"><?= strtoupper(substr($_SESSION['user']['name'] ?? 'A', 0, 1)) ?></div><div class="user-mini"><b><?= e($_SESSION['user']['name'] ?? 'Admin') ?></b><small><?= e(ucfirst($_SESSION['user']['role'] ?? 'admin')) ?></small></div><a class="logout-icon" href="<?= BASE_URL ?>/logout.php" title="Keluar">↪</a></div>
  </aside>
  <main class="main-area">
    <header class="topbar"><button class="menu-toggle" id="menuToggle">☰</button><div><span class="eyebrow">SISTEM INFORMASI LAUNDRY</span><h1><?= e($pageTitle) ?></h1></div><div class="top-right"><span class="today"><?= date('d M Y') ?></span><span class="top-avatar"><?= strtoupper(substr($_SESSION['user']['name'] ?? 'A', 0, 1)) ?></span></div></header>
    <section class="content">
      <?php if ($flashMessage): ?><div class="alert <?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div><?php endif; ?>
