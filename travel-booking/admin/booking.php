<?php
require_once __DIR__ . '/../includes/config.php';
if (empty($_SESSION['is_admin'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../api/koneksi.php';
$data = $pdo->query('SELECT b.id,u.name,j.asal,j.tujuan,b.kursi,b.status,b.created_at FROM booking b JOIN users u ON u.id=b.user_id JOIN jadwal j ON j.id=b.jadwal_id ORDER BY b.created_at DESC')->fetchAll();
$pageTitle = 'Data Booking';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="container section">
    <h1>Booking Masuk</h1>
    <table>
        <thead><tr><th>ID</th><th>User</th><th>Rute</th><th>Kursi</th><th>Status</th><th>Waktu</th></tr></thead>
        <tbody>
            <?php foreach ($data as $row): ?>
            <tr>
                <td><?= (int)$row['id'] ?></td><td><?= e($row['name']) ?></td>
                <td><?= e($row['asal']) ?> → <?= e($row['tujuan']) ?></td>
                <td><?= e($row['kursi']) ?></td><td><?= e($row['status']) ?></td><td><?= e($row['created_at']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
