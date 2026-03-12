<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/api/koneksi.php';
$pageTitle = 'Cek Booking';
$booking = null;
if (!empty($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT b.id, u.name, j.asal, j.tujuan, j.tanggal, j.jam, b.kursi, b.status FROM booking b JOIN users u ON u.id=b.user_id JOIN jadwal j ON j.id=b.jadwal_id WHERE b.id=?');
    $stmt->execute([(int)$_GET['id']]);
    $booking = $stmt->fetch();
}
require_once __DIR__ . '/includes/header.php';
?>
<section class="container section narrow">
    <h1>Cek Detail Booking</h1>
    <form method="GET" class="form-card">
        <label>Masukkan ID Booking
            <input type="number" name="id" required>
        </label>
        <button class="btn" type="submit">Cek</button>
    </form>
    <?php if ($booking): ?>
        <div class="card mt-2">
            <h3>Tiket #<?= e((string)$booking['id']) ?></h3>
            <p>Nama: <?= e($booking['name']) ?></p>
            <p>Rute: <?= e($booking['asal']) ?> → <?= e($booking['tujuan']) ?></p>
            <p>Waktu: <?= e($booking['tanggal']) ?> <?= e($booking['jam']) ?></p>
            <p>Kursi: <?= e($booking['kursi']) ?></p>
            <p>Status: <?= e($booking['status']) ?></p>
        </div>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
