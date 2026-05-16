<?php
header('Content-Type: application/json');
require 'db.php';

$search   = trim($_GET['search']   ?? '');
$category = trim($_GET['category'] ?? '');

$where  = ['1=1'];
$params = [];

if ($search)   { $where[] = 'title LIKE ?';    $params[] = "%$search%"; }
if ($category) { $where[] = 'category = ?';    $params[] = $category; }

$sql  = 'SELECT * FROM services WHERE ' . implode(' AND ', $where) . ' ORDER BY category, title';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
