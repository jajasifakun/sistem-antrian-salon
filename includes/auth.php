<?php
// Memulai session hanya jika belum dimulai.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi untuk memastikan admin sudah login.
function requireLogin(): void
{
    if (!isset($_SESSION['admin_id'])) {
        header('Location: /login.php');
        exit;
    }
}
