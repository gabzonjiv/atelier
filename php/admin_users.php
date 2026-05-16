<?php
header('Content-Type: application/json');
require 'db.php';
$stmt = $pdo->query('SELECT login, fio, email, phone, role FROM users ORDER BY id');
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
