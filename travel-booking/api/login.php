<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/koneksi.php';

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

$role = $_POST['role'] ?? 'user';
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($role === 'admin') {
    if ($email === 'admin@travel.local' && $password === 'Admin123!') {
        $_SESSION['is_admin'] = true;
        $_SESSION['admin_email'] = $email;
        header('Location: ' . BASE_URL . '/admin/dashboard.php');
        exit;
    }
    header('Location: ' . BASE_URL . '/admin/login.php?error=1');
    exit;
}

$stmt = $pdo->prepare('SELECT id, name, password FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['user_name'] = $user['name'];
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
}

header('Location: ' . BASE_URL . '/login.php?error=1');
