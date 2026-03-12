<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';

if (!$name || !$email || !$phone || !$password) {
    header('Location: ' . BASE_URL . '/register.php?error=1');
    exit;
}

$hashed = password_hash($password, PASSWORD_BCRYPT);
$stmt = $pdo->prepare('INSERT INTO users (name, email, password, phone) VALUES (?, ?, ?, ?)');
$stmt->execute([$name, $email, $hashed, $phone]);

header('Location: ' . BASE_URL . '/login.php?registered=1');
