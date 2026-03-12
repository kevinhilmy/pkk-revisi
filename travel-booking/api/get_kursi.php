<?php
header('Content-Type: application/json');
require_once __DIR__ . '/koneksi.php';
$jadwalId = (int) ($_GET['jadwal_id'] ?? 0);
$stmt = $pdo->prepare('SELECT nomor_kursi, status FROM kursi WHERE jadwal_id=? ORDER BY nomor_kursi');
$stmt->execute([$jadwalId]);
echo json_encode($stmt->fetchAll());
