<?php
header('Content-Type: application/json');
require 'db.php';

$data     = json_decode(file_get_contents('php://input'), true);
$login    = trim($data['login']    ?? '');
$password = trim($data['password'] ?? '');
$phone    = trim($data['phone']    ?? '');
$email    = trim($data['email']    ?? '');
$fio      = trim($data['fio']      ?? '');

if (!$login || !$password || !$phone || !$email || !$fio) {
    echo json_encode(['success' => false, 'error' => 'Заполните все поля']); exit;
}
if (!preg_match('/^[a-zA-Z0-9]{6,}$/', $login)) {
    echo json_encode(['success' => false, 'error' => 'Логин: латиница и цифры, мин. 6 символов']); exit;
}
if (strlen($password) < 8 || !preg_match('/[a-zA-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
    echo json_encode(['success' => false, 'error' => 'Пароль: мин. 8 символов, буква и цифра']); exit;
}
if (!preg_match('/^\+7\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $phone)) {
    echo json_encode(['success' => false, 'error' => 'Телефон: +7(XXX)XXX-XX-XX']); exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'error' => 'Неверный email']); exit;
}

$stmt = $pdo->prepare('SELECT id FROM users WHERE login = ? OR email = ?');
$stmt->execute([$login, $email]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'error' => 'Логин или email уже заняты']); exit;
}

$stmt = $pdo->prepare('INSERT INTO users (login, password, phone, email, fio) VALUES (?, md5(?), ?, ?, ?)');
$stmt->execute([$login, $password, $phone, $email, $fio]);
echo json_encode(['success' => true]);
?>
