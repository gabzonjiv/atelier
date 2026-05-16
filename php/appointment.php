<?php
header('Content-Type: application/json');
session_start();
require 'db.php';

if (empty($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Не авторизован']); exit;
}
$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->prepare('
        SELECT a.id, a.appt_date, a.appt_time, a.comment, a.status, a.created,
               s.title, s.price, s.duration
        FROM appointments a
        JOIN services s ON s.id = a.service_id
        WHERE a.user_id = ?
        ORDER BY a.created DESC
    ');
    $stmt->execute([$userId]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data      = json_decode(file_get_contents('php://input'), true);
    $serviceId = intval($data['service_id'] ?? 0);
    $date      = trim($data['date']         ?? '');
    $time      = trim($data['time']         ?? '');
    $comment   = trim($data['comment']      ?? '');

    if (!$serviceId || !$date || !$time) {
        echo json_encode(['success' => false, 'error' => 'Заполните все поля']); exit;
    }

    $apptDateTime = new DateTime($date . ' ' . $time);
    if ($apptDateTime < new DateTime()) {
        echo json_encode(['success' => false, 'error' => 'Нельзя записаться в прошлое']); exit;
    }

    $stmt = $pdo->prepare('INSERT INTO appointments (user_id, service_id, appt_date, appt_time, comment) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$userId, $serviceId, $date, $time, $comment]);
    echo json_encode(['success' => true]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'PATCH') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id   = intval($data['id'] ?? 0);
    $stmt = $pdo->prepare('UPDATE appointments SET status = "Отменена" WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $userId]);
    echo json_encode(['success' => true]);
    exit;
}
?>
