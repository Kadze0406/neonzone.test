<?php
session_start();
require __DIR__ . '/DB-connect.php';

$pdo = getDbConnection();

$computer_id = $_POST['computer_id'] ?? '';
$date = $_POST['date'] ?? '';
$time = $_POST['time'] ?? '';
$duration = $_POST['duration'] ?? '';
$tariff_id = $_POST['tariff_id'] ?? '';
$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$total_price = floatval($_POST['total_price'] ?? 0);
$used_bonus = intval($_POST['used_bonus'] ?? 0); // бонусы, которые хочет потратить пользователь

if (empty($computer_id) || empty($date) || empty($time) || empty($duration) || empty($name) || empty($phone)) {
    die('Заполните все поля');
}

$startDateTime = $date . ' ' . $time . ':00';
$endDateTime = date('Y-m-d H:i:s', strtotime($startDateTime) + $duration * 3600);
$user_id = $_SESSION['user_id'] ?? null;

// Сохраняем исходную цену до применения бонусов (для начисления бонусов от полной стоимости)
$original_price = $total_price;

try {
    $pdo->beginTransaction();

    // 1. Проверка доступности компьютера (блокировка записи)
    $sqlCheck = "SELECT id FROM reservations 
                 WHERE computer_id = :computer_id 
                 AND status IN ('pending', 'confirmed')
                 AND (start_time < :end_time AND DATE_ADD(start_time, INTERVAL duration_hours HOUR) > :start_time)
                 FOR UPDATE";
    $stmtCheck = $pdo->prepare($sqlCheck);
    $stmtCheck->execute([
        ':computer_id' => $computer_id,
        ':start_time' => $startDateTime,
        ':end_time' => $endDateTime
    ]);
    if ($stmtCheck->fetch()) {
        $pdo->rollBack();
        die('К сожалению, этот компьютер уже занят на выбранное время');
    }

    // 2. Если пользователь авторизован и хочет потратить бонусы — проверяем баланс и корректируем цену
    $bonus_used_actual = 0;
    if ($used_bonus > 0 && $user_id) {
        $stmtBal = $pdo->prepare("SELECT bonus_balance FROM users WHERE id = :uid FOR UPDATE");
        $stmtBal->execute([':uid' => $user_id]);
        $balance = (int)$stmtBal->fetchColumn();

        if ($used_bonus > $balance) {
            $used_bonus = $balance; // нельзя потратить больше, чем есть
        }
        if ($used_bonus > 0) {
            // Уменьшаем итоговую цену, но не ниже 0
            $total_price = max(0, $total_price - $used_bonus);
            $bonus_used_actual = $used_bonus;
        }
    }

    // 3. Вставка бронирования
    $sql = "INSERT INTO reservations 
            (user_id, computer_id, tariff_id, start_time, duration_hours, total_price, status, client_name, client_phone) 
            VALUES 
            (:user_id, :computer_id, :tariff_id, :start_time, :duration, :price, 'confirmed', :client_name, :client_phone)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':user_id' => $user_id,
        ':computer_id' => $computer_id,
        ':tariff_id' => $tariff_id,
        ':start_time' => $startDateTime,
        ':duration' => $duration,
        ':price' => $total_price,   // цена уже с учётом скидки за бонусы
        ':client_name' => $name,
        ':client_phone' => $phone
    ]);

    $reservationId = $pdo->lastInsertId();

    // 4. Операции с бонусами (если пользователь авторизован)
    if ($user_id) {
        // а) Списание бонусов, если они были использованы
        if ($bonus_used_actual > 0) {
            $stmtSpend = $pdo->prepare("UPDATE users SET bonus_balance = bonus_balance - :amount WHERE id = :uid");
            $stmtSpend->execute([':amount' => $bonus_used_actual, ':uid' => $user_id]);

            // Получаем новый баланс
            $stmtBalNew = $pdo->prepare("SELECT bonus_balance FROM users WHERE id = :uid");
            $stmtBalNew->execute([':uid' => $user_id]);
            $newBalance = $stmtBalNew->fetchColumn();

            // Запись в историю
            $stmtTrans = $pdo->prepare("
                INSERT INTO bonus_transactions 
                (user_id, reservation_id, amount, type, description, balance_after) 
                VALUES (:uid, :rid, :amount, 'spend', :desc, :bal)
            ");
            $stmtTrans->execute([
                ':uid' => $user_id,
                ':rid' => $reservationId,
                ':amount' => -$bonus_used_actual,
                ':desc' => "Списание на бронирование #{$reservationId}",
                ':bal' => $newBalance
            ]);
        }

        // б) Начисление бонусов (5% от исходной стоимости)
        $bonusEarned = (int) round($original_price * 0.05);
        if ($bonusEarned > 0) {
            $stmtEarn = $pdo->prepare("UPDATE users SET bonus_balance = bonus_balance + :amount WHERE id = :uid");
            $stmtEarn->execute([':amount' => $bonusEarned, ':uid' => $user_id]);

            // Получаем новый баланс после начисления
            $stmtBalNew = $pdo->prepare("SELECT bonus_balance FROM users WHERE id = :uid");
            $stmtBalNew->execute([':uid' => $user_id]);
            $newBalance = $stmtBalNew->fetchColumn();

            $stmtTrans = $pdo->prepare("
                INSERT INTO bonus_transactions 
                (user_id, reservation_id, amount, type, description, balance_after) 
                VALUES (:uid, :rid, :amount, 'earn', :desc, :bal)
            ");
            $stmtTrans->execute([
                ':uid' => $user_id,
                ':rid' => $reservationId,
                ':amount' => $bonusEarned,
                ':desc' => "Начисление за бронирование #{$reservationId}",
                ':bal' => $newBalance
            ]);
        }
    }

    // 5. Фиксируем все изменения
    $pdo->commit();

    $_SESSION['booking_success'] = true;
    header('Location: /');
    exit;

} catch (Exception $e) {
    // Откатываем транзакцию, только если она активна
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die('Ошибка при сохранении бронирования: ' . $e->getMessage());
}