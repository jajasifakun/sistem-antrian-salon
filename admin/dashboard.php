<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$today = date('Y-m-d');
$current = getCurrentQueue($conn);
$waiting = $conn->query("SELECT COUNT(*) total FROM queues WHERE queue_date = '$today' AND status = 'waiting'")->fetch_assoc()['total'];
$served = $conn->query("SELECT COUNT(*) total FROM queues WHERE queue_date = '$today' AND status = 'served'")->fetch_assoc()['total'];

$pageTitle = 'Dashboard Admin';
require_once __DIR__ . '/../includes/header.php';
?>
<h3 class="mb-4">Dashboard Admin</h3>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card shadow-sm"><div class="card-body"><h6>Antrian Menunggu</h6><p class="fs-3 mb-0"><?= $waiting ?></p></div></div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm"><div class="card-body"><h6>Antrian Dilayani Hari Ini</h6><p class="fs-3 mb-0"><?= $served ?></p></div></div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm"><div class="card-body"><h6>Nomor Saat Ini</h6><p class="fs-3 mb-0"><?= $current ? sprintf('%03d', $current['queue_number']) : '---' ?></p></div></div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
