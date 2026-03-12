<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/koneksi.php';

if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$jadwalId = (int)($_POST['jadwal_id'] ?? 0);
$kursi = $_POST['kursi'] ?? '';
if (!$jadwalId || !$kursi) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

$pdo->beginTransaction();
try {
    $check = $pdo->prepare('SELECT status FROM kursi WHERE jadwal_id=? AND nomor_kursi=? FOR UPDATE');
    $check->execute([$jadwalId, $kursi]);
    $seat = $check->fetch();

    if (!$seat || $seat['status'] === 'booked') {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Kursi tidak tersedia']);
        exit;
    }

    $ins = $pdo->prepare('INSERT INTO booking (user_id, jadwal_id, kursi, status) VALUES (?, ?, ?, "confirmed")');
    $ins->execute([$_SESSION['user_id'], $jadwalId, $kursi]);

    $upd = $pdo->prepare('UPDATE kursi SET status="booked" WHERE jadwal_id=? AND nomor_kursi=?');
    $upd->execute([$jadwalId, $kursi]);

    $pdo->commit();
    echo json_encode(['success' => true, 'booking_id' => $pdo->lastInsertId()]);
} catch (Throwable $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Gagal booking']);
}
