<?php
// ============================================
// php/login.php — авторизация
// ============================================

header('Content-Type: application/json');
session_start();
require 'db.php';

$data     = json_decode(file_get_contents('php://input'), true);
$login    = trim($data['login']    ?? '');
$password = trim($data['password'] ?? '');

if (!$login || !$password) {
    echo json_encode(['success' => false, 'error' => 'Заполните все поля']);
    exit;
}

// Ищем пользователя по логину и паролю (md5)
$stmt = $pdo->prepare('SELECT id, login, role FROM users WHERE login = ? AND password = md5(?)');
$stmt->execute([$login, $password]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode(['success' => false, 'error' => 'Неверный логин или пароль']);
    exit;
}

// Сохраняем сессию
$_SESSION['user_id'] = $user['id'];
$_SESSION['login']   = $user['login'];
$_SESSION['role']    = $user['role'];

echo json_encode(['success' => true, 'login' => $user['login'], 'role' => $user['role']]);
?>
