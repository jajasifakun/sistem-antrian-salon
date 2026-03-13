<?php

/**
 * Menghasilkan nomor antrian berikutnya berdasarkan tanggal hari ini.
 */
function generateQueueNumber(mysqli $conn): int
{
    $today = date('Y-m-d');
    $stmt = $conn->prepare('SELECT MAX(queue_number) AS max_number FROM queues WHERE queue_date = ?');
    $stmt->bind_param('s', $today);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    return (int)($result['max_number'] ?? 0) + 1;
}

/**
 * Mengambil data antrian yang sedang dipanggil.
 */
function getCurrentQueue(mysqli $conn): ?array
{
    $today = date('Y-m-d');
    $stmt = $conn->prepare("SELECT q.*, c.name AS customer_name FROM queues q
        JOIN customers c ON c.id = q.customer_id
        WHERE q.queue_date = ? AND q.status = 'called'
        ORDER BY q.called_at DESC LIMIT 1");
    $stmt->bind_param('s', $today);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    return $data ?: null;
}
