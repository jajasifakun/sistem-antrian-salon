<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$report = $conn->query("SELECT service_date, COUNT(*) AS total_customers FROM service_history GROUP BY service_date ORDER BY service_date DESC");

$pageTitle = 'Laporan Harian';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="card shadow-sm">
  <div class="card-body">
    <h4>Laporan Jumlah Pelanggan per Hari</h4>
    <table class="table table-bordered table-striped mt-3">
      <thead><tr><th>Tanggal</th><th>Jumlah Pelanggan Dilayani</th></tr></thead>
      <tbody>
      <?php if ($report->num_rows === 0): ?>
        <tr><td colspan="2" class="text-center">Belum ada data laporan.</td></tr>
      <?php else: while ($row = $report->fetch_assoc()): ?>
        <tr><td><?= htmlspecialchars($row['service_date']) ?></td><td><?= (int)$row['total_customers'] ?></td></tr>
      <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
