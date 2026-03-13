<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$action = $_GET['action'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($_POST['form_action'] === 'add') {
        $stmt = $conn->prepare('INSERT INTO customers (name, phone) VALUES (?, ?)');
        $stmt->bind_param('ss', $name, $phone);
        $stmt->execute();
    }

    if ($_POST['form_action'] === 'edit' && $id > 0) {
        $stmt = $conn->prepare('UPDATE customers SET name = ?, phone = ? WHERE id = ?');
        $stmt->bind_param('ssi', $name, $phone, $id);
        $stmt->execute();
    }

    header('Location: /admin/pelanggan.php');
    exit;
}

if ($action === 'delete' && $id > 0) {
    $stmt = $conn->prepare('DELETE FROM customers WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: /admin/pelanggan.php');
    exit;
}

$editData = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $conn->prepare('SELECT * FROM customers WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

$customers = $conn->query('SELECT * FROM customers ORDER BY id DESC');

$pageTitle = 'Manajemen Pelanggan';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5><?= $editData ? 'Edit' : 'Tambah' ?> Pelanggan</h5>
        <form method="post" action="?<?= $editData ? 'action=edit&id=' . (int)$editData['id'] : '' ?>">
          <input type="hidden" name="form_action" value="<?= $editData ? 'edit' : 'add' ?>">
          <div class="mb-3"><label class="form-label">Nama</label><input name="name" class="form-control" value="<?= htmlspecialchars($editData['name'] ?? '') ?>" required></div>
          <div class="mb-3"><label class="form-label">Telepon</label><input name="phone" class="form-control" value="<?= htmlspecialchars($editData['phone'] ?? '') ?>"></div>
          <button class="btn btn-primary" type="submit">Simpan</button>
          <?php if ($editData): ?><a class="btn btn-secondary" href="/admin/pelanggan.php">Batal</a><?php endif; ?>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Data Pelanggan</h5>
        <table class="table table-bordered table-striped">
          <thead><tr><th>ID</th><th>Nama</th><th>Telepon</th><th>Aksi</th></tr></thead>
          <tbody>
          <?php while ($row = $customers->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['phone']) ?></td>
              <td>
                <a class="btn btn-sm btn-warning" href="?action=edit&id=<?= $row['id'] ?>">Edit</a>
                <a class="btn btn-sm btn-danger" href="?action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Hapus pelanggan ini?')">Hapus</a>
              </td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
