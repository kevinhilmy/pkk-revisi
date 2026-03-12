<?php
require_once __DIR__ . '/../includes/config.php';
if (empty($_SESSION['is_admin'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../api/koneksi.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO jadwal (asal, tujuan, tanggal, jam, harga, kendaraan_id) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$_POST['asal'], $_POST['tujuan'], $_POST['tanggal'], $_POST['jam'], (int)$_POST['harga'], (int)$_POST['kendaraan_id']]);
    $jadwalId = (int)$pdo->lastInsertId();
    foreach (['A1','A2','B1','B2','C1','C2','D1','D2'] as $seat) {
        $ins = $pdo->prepare('INSERT INTO kursi (jadwal_id, nomor_kursi, status) VALUES (?, ?, "available")');
        $ins->execute([$jadwalId, $seat]);
    }
    $message = 'Jadwal berhasil ditambah.';
}
$kendaraan = $pdo->query('SELECT id, nama_mobil FROM kendaraan')->fetchAll();
$pageTitle = 'Tambah Jadwal';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="container section narrow">
    <h1>Tambah Jadwal</h1>
    <?php if ($message): ?><p class="success"><?= e($message) ?></p><?php endif; ?>
    <form method="POST" class="form-card">
        <label>Asal<input name="asal" required></label>
        <label>Tujuan<input name="tujuan" required></label>
        <label>Tanggal<input type="date" name="tanggal" required></label>
        <label>Jam<input type="time" name="jam" required></label>
        <label>Harga<input type="number" name="harga" required></label>
        <label>Kendaraan
            <select name="kendaraan_id" required>
                <?php foreach ($kendaraan as $k): ?>
                    <option value="<?= (int)$k['id'] ?>"><?= e($k['nama_mobil']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="btn">Simpan</button>
    </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
