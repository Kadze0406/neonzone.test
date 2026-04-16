<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['balance' => 0]);
    exit;
}

require __DIR__ . '/DB-connect.php';
$pdo = getDbConnection();

$stmt = $pdo->prepare("SELECT bonus_balance FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$balance = $stmt->fetchColumn();

echo json_encode(['balance' => (int)$balance]);