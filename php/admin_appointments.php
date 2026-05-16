<?php
header('Content-Type: application/json');
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->query('
        SELECT a.id, a.appt_date, a.appt_time, a.comment, a.status,
               u.login, u.fio,
               s.title, s.price
        FROM appointments a
        JOIN users    u ON u.id = a.user_id
        JOIN services s ON s.id = a.service_id
        ORDER BY a.appt_date, a.appt_time
    ');
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'PATCH') {
    $data   = json_decode(file_get_contents('php://input'), true);
    $id     = intval($data['id']     ?? 0);
    $status = trim($data['status']   ?? '');
    $stmt   = $pdo->prepare('UPDATE appointments SET status = ? WHERE id = ?');
    $stmt->execute([$status, $id]);
    echo json_encode(['success' => true]);
    exit;
}
?>
