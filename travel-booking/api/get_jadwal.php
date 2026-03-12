<?php
header('Content-Type: application/json');
require_once __DIR__ . '/koneksi.php';

$where = [];
$params = [];
if (!empty($_GET['asal'])) { $where[] = 'asal LIKE ?'; $params[] = '%' . $_GET['asal'] . '%'; }
if (!empty($_GET['tujuan'])) { $where[] = 'tujuan LIKE ?'; $params[] = '%' . $_GET['tujuan'] . '%'; }
if (!empty($_GET['tanggal'])) { $where[] = 'tanggal = ?'; $params[] = $_GET['tanggal']; }
$sql = 'SELECT j.*, k.nama_mobil FROM jadwal j JOIN kendaraan k ON k.id=j.kendaraan_id';
if ($where) { $sql .= ' WHERE ' . implode(' AND ', $where); }
$sql .= ' ORDER BY tanggal, jam';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
echo json_encode($stmt->fetchAll());
