<?php
header('Content-Type: application/json');
require_once __DIR__ . '/koneksi.php';

$jadwalId = (int)($_GET['jadwal_id'] ?? 0);
if (!$jadwalId) {
    echo json_encode(['latitude' => -6.2, 'longitude' => 106.816666]);
    exit;
}

$stmt = $pdo->prepare('SELECT latitude, longitude FROM lokasi WHERE jadwal_id=? LIMIT 1');
$stmt->execute([$jadwalId]);
$row = $stmt->fetch();

if (!$row) {
    $lat = -6.2;
    $lng = 106.816666;
    $ins = $pdo->prepare('INSERT INTO lokasi (jadwal_id, latitude, longitude) VALUES (?, ?, ?)');
    $ins->execute([$jadwalId, $lat, $lng]);
    echo json_encode(['latitude' => $lat, 'longitude' => $lng]);
    exit;
}

$lat = (float)$row['latitude'] + (mt_rand(-5, 5) / 10000);
$lng = (float)$row['longitude'] + (mt_rand(-5, 5) / 10000);

$upd = $pdo->prepare('UPDATE lokasi SET latitude=?, longitude=?, updated_at=NOW() WHERE jadwal_id=?');
$upd->execute([$lat, $lng, $jadwalId]);

echo json_encode(['latitude' => $lat, 'longitude' => $lng]);
