<?php
require_once __DIR__ . '/includes/config.php';
require_login();
require_once __DIR__ . '/api/koneksi.php';
$stmt = $pdo->prepare('SELECT b.id, j.asal, j.tujuan, j.tanggal, j.jam, b.kursi, b.status FROM booking b JOIN jadwal j ON j.id=b.jadwal_id WHERE b.user_id=? ORDER BY b.created_at DESC');
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();
$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>
<section class="container section">
    <h1>Riwayat Booking</h1>
    <table>
        <thead><tr><th>ID</th><th>Rute</th><th>Tanggal</th><th>Kursi</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($bookings as $item): ?>
            <tr>
                <td>#<?= e((string)$item['id']) ?></td>
                <td><?= e($item['asal']) ?> → <?= e($item['tujuan']) ?></td>
                <td><?= e($item['tanggal']) ?> <?= e($item['jam']) ?></td>
                <td><?= e($item['kursi']) ?></td>
                <td><?= e($item['status']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
