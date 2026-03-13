<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle ?? 'Sistem Antrian Salon') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="/">Salon Queue</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/pelanggan/ambil-antrian.php">Ambil Antrian</a></li>
        <li class="nav-item"><a class="nav-link" href="/pelanggan/daftar-antrian.php">Daftar Antrian</a></li>
        <?php if (isset($_SESSION['admin_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="/admin/dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="/admin/panggil-antrian.php">Panggil Antrian</a></li>
          <li class="nav-item"><a class="nav-link" href="/admin/pelanggan.php">Data Pelanggan</a></li>
          <li class="nav-item"><a class="nav-link" href="/admin/laporan.php">Laporan</a></li>
        <?php endif; ?>
      </ul>
      <div class="d-flex">
        <?php if (isset($_SESSION['admin_id'])): ?>
          <a class="btn btn-outline-light btn-sm" href="/logout.php">Logout</a>
        <?php else: ?>
          <a class="btn btn-outline-light btn-sm" href="/login.php">Login Admin</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<div class="container">
