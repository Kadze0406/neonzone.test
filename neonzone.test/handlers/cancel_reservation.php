<?php
session_start();
require __DIR__ . '/DB-connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /');
    exit;
}

$pdo = getDbConnection();
$reservationId = $_POST['reservation_id'] ?? 0;
$userId = $_SESSION['user_id'];

if (!$reservationId) {
    $_SESSION['error'] = 'Не указано бронирование';
    header('Location: /profile.php');
    exit;
}

try {
    // Проверяем, что бронирование принадлежит пользователю и ещё не началось
    $stmt = $pdo->prepare("
        SELECT id, start_time FROM reservations 
        WHERE id = :id AND user_id = :user_id AND status = 'confirmed'
    ");
    $stmt->execute([':id' => $reservationId, ':user_id' => $userId]);
    $reservation = $stmt->fetch();

    if (!$reservation) {
        $_SESSION['error'] = 'Бронирование не найдено или уже отменено';
        header('Location: /profile.php');
        exit;
    }

    $startTime = strtotime($reservation['start_time']);
    if ($startTime <= time()) {
        $_SESSION['error'] = 'Нельзя отменить уже начавшееся бронирование';
        header('Location: /profile.php');
        exit;
    }

    // Отменяем
    $update = $pdo->prepare("UPDATE reservations SET status = 'cancelled' WHERE id = :id");
    $update->execute([':id' => $reservationId]);

    $_SESSION['success'] = 'Бронирование успешно отменено';
    header('Location: /profile.php');
    exit;

} catch (PDOException $e) {
    $_SESSION['error'] = 'Ошибка при отмене: ' . $e->getMessage();
    header('Location: /profile.php');
    exit;
}