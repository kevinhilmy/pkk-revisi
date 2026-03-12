<?php
require_once __DIR__ . '/../includes/config.php';
if (empty($_SESSION['is_admin'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../api/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_jadwal'])) {
        $stmt = $pdo->prepare('UPDATE jadwal SET asal=?, tujuan=?, tanggal=?, jam=?, harga=? WHERE id=?');
        $stmt->execute([$_POST['asal'], $_POST['tujuan'], $_POST['tanggal'], $_POST['jam'], (int)$_POST['harga'], (int)$_POST['id']]);
    }
    if (isset($_POST['update_lokasi'])) {
        $check = $pdo->prepare('SELECT id FROM lokasi WHERE jadwal_id=?');
        $check->execute([(int)$_POST['jadwal_id']]);
        if ($check->fetch()) {
            $upd = $pdo->prepare('UPDATE lokasi SET latitude=?, longitude=?, updated_at=NOW() WHERE jadwal_id=?');
            $upd->execute([$_POST['latitude'], $_POST['longitude'], (int)$_POST['jadwal_id']]);
        } else {
            $ins = $pdo->prepare('INSERT INTO lokasi (jadwal_id, latitude, longitude) VALUES (?, ?, ?)');
            $ins->execute([(int)$_POST['jadwal_id'], $_POST['latitude'], $_POST['longitude']]);
        }
    }
}
$jadwal = $pdo->query('SELECT * FROM jadwal ORDER BY tanggal DESC')->fetchAll();
$pageTitle = 'Edit Jadwal';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="container section">
<h1>Edit Jadwal & Lokasi</h1>
<?php foreach ($jadwal as $j): ?>
<div class="card mt-2">
<form method="POST" class="grid-form">
<input type="hidden" name="id" value="<?= (int)$j['id'] ?>">
<label>Asal<input name="asal" value="<?= e($j['asal']) ?>"></label>
<label>Tujuan<input name="tujuan" value="<?= e($j['tujuan']) ?>"></label>
<label>Tanggal<input type="date" name="tanggal" value="<?= e($j['tanggal']) ?>"></label>
<label>Jam<input type="time" name="jam" value="<?= e(substr($j['jam'],0,5)) ?>"></label>
<label>Harga<input type="number" name="harga" value="<?= (int)$j['harga'] ?>"></label>
<button class="btn" name="update_jadwal">Update Jadwal</button>
</form>
<form method="POST" class="grid-form mt-1">
<input type="hidden" name="jadwal_id" value="<?= (int)$j['id'] ?>">
<label>Latitude<input name="latitude" value="-6.200000" step="0.000001"></label>
<label>Longitude<input name="longitude" value="106.816666" step="0.000001"></label>
<button class="btn secondary" name="update_lokasi">Update Lokasi</button>
</form>
</div>
<?php endforeach; ?>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
