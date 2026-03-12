<?php
$pageTitle = 'Register';
require_once __DIR__ . '/includes/header.php';
?>
<section class="container section narrow">
    <h1>Registrasi User</h1>
    <form class="form-card" action="<?= BASE_URL ?>/api/register.php" method="POST">
        <label>Nama<input type="text" name="name" required></label>
        <label>Email<input type="email" name="email" required></label>
        <label>No HP<input type="text" name="phone" required></label>
        <label>Password<input type="password" name="password" required></label>
        <button type="submit" class="btn">Daftar</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
