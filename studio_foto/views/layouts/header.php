<?php
/** Kepala halaman + menu samping. Variabel: $judul, $publik, $cur, $flash */
$menu = [
    'dashboard.php'  => 'Dashboard',
    'paket.php'      => 'Paket Foto',
    'booking.php'    => 'Jadwal Booking',
    'pelanggan.php'  => 'Data Pelanggan',
    'pembayaran.php' => 'Pembayaran',
    'laporan.php'    => 'Laporan',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul) ?> - Studio Foto</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="<?= $publik ? 'halaman-auth' : 'halaman-app' ?>">
<?php if (!$publik): ?>
<div class="shell">
  <aside class="side">
    <div class="brand">Studio Foto<small>Pengelolaan data</small></div>
    <nav>
      <?php foreach ($menu as $file => $label): ?>
        <a href="<?= $file ?>"<?= $cur === $file || ($file === 'pembayaran.php' && $cur === 'invoice.php') ? ' class="on"' : '' ?>><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
  </aside>
  <div class="content">
    <header class="top">
      <span>Aplikasi Pengelolaan Data Studio Foto</span>
      <span><?= e($_SESSION['admin']['nama']) ?> &nbsp;|&nbsp; <a href="logout.php">Keluar</a></span>
    </header>
    <main>
<?php else: ?>
<main class="kartu-auth">
  <div class="brand brand-auth">Studio Foto<small>Aplikasi Pengelolaan Data</small></div>
<?php endif; ?>
      <h1><?= e($judul) ?></h1>
      <?php if ($flash): ?><p class="<?= $flash['type'] === 'ok' ? 'ok' : 'err' ?>"><?= e($flash['msg']) ?></p><?php endif; ?>
