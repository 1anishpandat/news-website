<?php
header('Content-Type: application/json');
include_once '../../config/db.php';

$stmt = $pdo->prepare("SELECT news.*, categories.name AS category FROM news JOIN categories ON news.category_id = categories.id ORDER BY news.created_at DESC");
$stmt->execute();
$news = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($news);
?>
