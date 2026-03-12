<?php
require_once __DIR__ . '/../includes/config.php';
if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) {
    header('Location: dashboard.php');
    exit;
}
$pageTitle = 'Admin Login';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="container section narrow">
    <h1>Admin Login</h1>
    <form class="form-card" action="<?= BASE_URL ?>/api/login.php" method="POST">
        <input type="hidden" name="role" value="admin">
        <label>Email<input type="email" name="email" required></label>
        <label>Password<input type="password" name="password" required></label>
        <button class="btn" type="submit">Login Admin</button>
    </form>
    <p class="small">Demo admin: admin@travel.local / Admin123!</p>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
