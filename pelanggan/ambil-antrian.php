<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$success = '';
$error = '';
$queueNumber = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '') {
        $error = 'Nama pelanggan wajib diisi.';
    } else {
        // Simpan pelanggan baru.
        $stmt = $conn->prepare('INSERT INTO customers (name, phone) VALUES (?, ?)');
        $stmt->bind_param('ss', $name, $phone);

        if ($stmt->execute()) {
            $customerId = $conn->insert_id;
            $queueNumber = generateQueueNumber($conn);
            $today = date('Y-m-d');

            $qStmt = $conn->prepare("INSERT INTO queues (customer_id, queue_number, queue_date, status) VALUES (?, ?, ?, 'waiting')");
            $qStmt->bind_param('iis', $customerId, $queueNumber, $today);
            $qStmt->execute();

            $success = 'Nomor antrian berhasil diambil.';
        } else {
            $error = 'Gagal menyimpan data pelanggan.';
        }
    }
}

$pageTitle = 'Ambil Nomor Antrian';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="mb-3">Form Ambil Antrian</h4>
        <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

        <form method="post">
          <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">No. Telepon</label>
            <input type="text" name="phone" class="form-control">
          </div>
          <button class="btn btn-primary" type="submit">Ambil Nomor</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card shadow-sm text-center">
      <div class="card-body">
        <h5>Nomor Antrian Anda</h5>
        <div class="queue-number text-primary"><?= $queueNumber ? sprintf('%03d', $queueNumber) : '---' ?></div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
