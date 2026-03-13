<?php
$pageTitle = 'Beranda - Sistem Antrian Salon';
require_once __DIR__ . '/includes/header.php';
?>
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
  <div class="container-fluid py-4">
    <h1 class="display-6 fw-bold">Sistem Informasi Antrian Salon</h1>
    <p class="col-md-8 fs-5">Pelanggan dapat mengambil nomor antrian secara online, sedangkan admin dapat mengelola layanan antrian dan laporan harian.</p>
    <a href="/pelanggan/ambil-antrian.php" class="btn btn-primary btn-lg">Ambil Nomor Antrian</a>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
