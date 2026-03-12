<?php
$pageTitle = 'Login';
require_once __DIR__ . '/includes/header.php';
?>
<section class="container section narrow">
    <h1>Login User</h1>
    <form class="form-card" action="<?= BASE_URL ?>/api/login.php" method="POST">
        <input type="hidden" name="role" value="user">
        <label>Email<input type="email" name="email" required></label>
        <label>Password<input type="password" name="password" required></label>
        <button type="submit" class="btn">Login</button>
    </form>
    <p>Belum punya akun? <a href="<?= BASE_URL ?>/register.php">Daftar di sini</a></p>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
