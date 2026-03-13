<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$today = date('Y-m-d');
$current = getCurrentQueue($conn);

$listStmt = $conn->prepare("SELECT q.queue_number, c.name FROM queues q
  JOIN customers c ON c.id = q.customer_id
  WHERE q.queue_date = ? AND q.status = 'waiting'
  ORDER BY q.queue_number ASC");
$listStmt->bind_param('s', $today);
$listStmt->execute();
$waitingList = $listStmt->get_result();

$pageTitle = 'Daftar Antrian';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card shadow-sm text-center">
      <div class="card-body">
        <h5>Sedang Dilayani</h5>
        <div class="queue-number text-success"><?= $current ? sprintf('%03d', $current['queue_number']) : '---' ?></div>
        <p class="mb-0"><?= $current ? htmlspecialchars($current['customer_name']) : 'Belum ada antrian dipanggil' ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Daftar Menunggu</h5>
        <table class="table table-striped">
          <thead><tr><th>No Antrian</th><th>Nama</th></tr></thead>
          <tbody>
          <?php if ($waitingList->num_rows === 0): ?>
            <tr><td colspan="2" class="text-center">Tidak ada antrian menunggu.</td></tr>
          <?php else: while ($row = $waitingList->fetch_assoc()): ?>
            <tr><td><?= sprintf('%03d', $row['queue_number']) ?></td><td><?= htmlspecialchars($row['name']) ?></td></tr>
          <?php endwhile; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
