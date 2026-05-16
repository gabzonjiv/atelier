<?php
header('Content-Type: application/json');
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->query('SELECT * FROM services ORDER BY category, title');
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data     = json_decode(file_get_contents('php://input'), true);
    $title    = trim($data['title']    ?? '');
    $category = trim($data['category'] ?? '');
    $price    = floatval($data['price']    ?? 0);
    $duration = intval($data['duration']   ?? 0);
    if (!$title || !$price || !$duration) {
        echo json_encode(['success' => false, 'error' => 'Заполните все поля']); exit;
    }
    $stmt = $pdo->prepare('INSERT INTO services (title, category, price, duration) VALUES (?, ?, ?, ?)');
    $stmt->execute([$title, $category, $price, $duration]);
    echo json_encode(['success' => true]);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id   = intval($data['id'] ?? 0);
    $stmt = $pdo->prepare('DELETE FROM services WHERE id = ?');
    $stmt->execute([$id]);
    echo json_encode(['success' => true]);
    exit;
}
?>
