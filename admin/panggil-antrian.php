<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$today = date('Y-m-d');
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['call_next'])) {
    // Tandai antrian yang sebelumnya dipanggil menjadi selesai.
    $conn->query("UPDATE queues SET status = 'served', served_at = NOW() WHERE queue_date = '$today' AND status = 'called'");

    // Simpan riwayat pelayanan untuk antrian yang baru selesai.
    $conn->query("INSERT INTO service_history (queue_id, customer_id, queue_number, service_date, called_at, served_at)
        SELECT id, customer_id, queue_number, queue_date, called_at, served_at
        FROM queues WHERE queue_date = '$today' AND status = 'served' AND id NOT IN (SELECT queue_id FROM service_history)");

    // Ambil antrian waiting berikutnya.
    $next = $conn->query("SELECT id FROM queues WHERE queue_date = '$today' AND status = 'waiting' ORDER BY queue_number ASC LIMIT 1")->fetch_assoc();

    if ($next) {
        $nextId = (int)$next['id'];
        $conn->query("UPDATE queues SET status = 'called', called_at = NOW() WHERE id = $nextId");
        $message = 'Nomor antrian berikutnya berhasil dipanggil.';
    } else {
        $message = 'Tidak ada antrian menunggu.';
    }
}

$current = getCurrentQueue($conn);
$waitingList = $conn->query("SELECT q.queue_number, c.name FROM queues q JOIN customers c ON c.id = q.customer_id WHERE q.queue_date = '$today' AND q.status='waiting' ORDER BY q.queue_number ASC");

$pageTitle = 'Panggil Antrian';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card shadow-sm text-center">
      <div class="card-body">
        <h5>Nomor Sedang Dilayani</h5>
        <div class="queue-number text-success"><?= $current ? sprintf('%03d', $current['queue_number']) : '---' ?></div>
        <p><?= $current ? htmlspecialchars($current['customer_name']) : 'Belum ada' ?></p>
        <form method="post">
          <button class="btn btn-primary" name="call_next" type="submit">Panggil Berikutnya</button>
        </form>
        <?php if ($message): ?><div class="alert alert-info mt-3 mb-0"><?= htmlspecialchars($message) ?></div><?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Daftar Antrian Menunggu</h5>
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
