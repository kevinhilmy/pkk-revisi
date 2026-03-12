<?php
require_once __DIR__ . '/../includes/config.php';
if (empty($_SESSION['is_admin'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../api/koneksi.php';
$totalJadwal = $pdo->query('SELECT COUNT(*) FROM jadwal')->fetchColumn();
$totalBooking = $pdo->query('SELECT COUNT(*) FROM booking')->fetchColumn();
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="container section">
    <h1>Dashboard Admin</h1>
    <div class="cards two">
        <article class="card"><h3>Total Jadwal</h3><p><?= (int)$totalJadwal ?></p></article>
        <article class="card"><h3>Total Booking</h3><p><?= (int)$totalBooking ?></p></article>
    </div>
    <div class="cards three mt-2">
        <a class="card" href="tambah_jadwal.php">Tambah Jadwal</a>
        <a class="card" href="edit_jadwal.php">Edit Jadwal</a>
        <a class="card" href="booking.php">Lihat Booking</a>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
