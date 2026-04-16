<?php
session_start();
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: /');
    exit;
}

require __DIR__ . '/DB-connect.php';
$pdo = getDbConnection();

$type = $_POST['type'] ?? '';
$id = intval($_POST['id'] ?? 0);

try {
    if ($type === 'tariff') {
        // Проверим, не используется ли тариф
        $check = $pdo->prepare("SELECT COUNT(*) FROM computers WHERE tariff_id = ?");
        $check->execute([$id]);
        if ($check->fetchColumn() > 0) {
            throw new Exception('Тариф используется в компьютерах');
        }
        $stmt = $pdo->prepare("DELETE FROM tariffs WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['admin_message'] = 'Тариф удалён';
    }
    elseif ($type === 'computer') {
        // Проверим активные бронирования
        $check = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE computer_id = ? AND status IN ('pending', 'confirmed')");
        $check->execute([$id]);
        if ($check->fetchColumn() > 0) {
            throw new Exception('Есть активные бронирования на этот компьютер');
        }
        $stmt = $pdo->prepare("DELETE FROM computers WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['admin_message'] = 'Компьютер удалён';
    }
    $_SESSION['admin_msg_type'] = 'success';
} catch (Exception $e) {
    $_SESSION['admin_message'] = $e->getMessage();
    $_SESSION['admin_msg_type'] = 'error';
}

header('Location: /admin.php');
exit;