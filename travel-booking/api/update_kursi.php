<?php
header('Content-Type: application/json');
require_once __DIR__ . '/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
$jadwalId = (int)($_POST['jadwal_id'] ?? 0);
$kursi = $_POST['kursi'] ?? '';
$status = $_POST['status'] ?? 'booked';
$stmt = $pdo->prepare('UPDATE kursi SET status=? WHERE jadwal_id=? AND nomor_kursi=?');
$stmt->execute([$status, $jadwalId, $kursi]);
echo json_encode(['success' => true]);
