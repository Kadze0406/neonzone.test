<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /');
    exit;
}

require 'handlers/DB-connect.php';
$pdo = getDbConnection();

$userId = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];
$userPhone = $_SESSION['user_phone'];

// Получаем бронирования пользователя
$stmt = $pdo->prepare("
    SELECT r.*, c.computer_number, t.name as tariff_name, 
           DATE_FORMAT(r.start_time, '%d.%m.%Y') as date_formatted,
           DATE_FORMAT(r.start_time, '%H:%i') as time_formatted
    FROM reservations r
    JOIN computers c ON r.computer_id = c.id
    JOIN tariffs t ON r.tariff_id = t.id
    WHERE r.user_id = :user_id
    ORDER BY r.start_time DESC
");
$stmt->execute([':user_id' => $userId]);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет – NEONZONE</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="/" class="logo">NEON<span>ZONE</span></a>
                <ul class="nav-menu">
                    <li><a href="/#home">Главная</a></li>
                    <li><a href="/#computers">Компьютеры</a></li>
                    <li><a href="/#pricing">Цены</a></li>
                    <li><a href="/#booking">Бронь</a></li>
                    <li><a href="/#contacts">Контакты</a></li>
                </ul>
                <div class="auth-buttons">
                    <span style="color: #00ffff; margin-right: 15px;">
                        <i class="fas fa-user"></i> <?= htmlspecialchars($userName) ?>
                    </span>
                    <a href="handlers/logout.php" class="btn-auth" style="text-decoration: none;">
                        <i class="fas fa-sign-out-alt"></i> Выйти
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <section style="padding-top: 150px; min-height: 70vh;">
        <div class="container">
            <h2>ЛИЧНЫЙ КАБИНЕТ</h2>
            
            <div style="display: flex; gap: 30px; flex-wrap: wrap; align-items: flex-start;">
                <!-- Информация о пользователе -->
                <div style="flex: 1; min-width: 250px; background: rgba(255,255,255,0.05); padding: 25px; border-radius: 10px; border: 1px solid #00ffff;">
                    <h3 style="color: #00ffff; margin-bottom: 20px;"><i class="fas fa-user-circle"></i> Ваши данные</h3>
                    <p><strong>Имя:</strong> <?= htmlspecialchars($userName) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($userEmail) ?></p>
                    <p><strong>Телефон:</strong> <?= htmlspecialchars($userPhone) ?></p>
                    <a href="/" class="btn" style="margin-top: 20px; display: inline-block;"><i class="fas fa-desktop"></i> Забронировать компьютер</a>
                </div>

                <?php
// Получаем баланс
$stmtBal = $pdo->prepare("SELECT bonus_balance FROM users WHERE id = ?");
$stmtBal->execute([$userId]);
$bonusBalance = $stmtBal->fetchColumn();
?>
<p><strong><i class="fas fa-coins" style="color: #ffd700;"></i> Бонусный баланс:</strong> <?= (int)$bonusBalance ?> баллов</p>

                <!-- История бронирований -->
                <div style="flex: 2; min-width: 300px;">
                    <h3 style="color: #00ffff; margin-bottom: 20px;"><i class="fas fa-history"></i> История бронирований</h3>
                    
                    <?php if (empty($reservations)): ?>
                        <div style="background: rgba(255,255,255,0.05); padding: 30px; text-align: center; border-radius: 10px;">
                            <p>У вас пока нет бронирований.</p>
                            <a href="/#booking" class="btn" style="margin-top: 15px;">Перейти к бронированию</a>
                        </div>
                    <?php else: ?>
                        <div style="display: flex; flex-direction: column; gap: 20px;">
                            <?php foreach ($reservations as $res): 
                                $startTimestamp = strtotime($res['start_time']);
                                $now = time();
                                $canCancel = ($startTimestamp > $now && $res['status'] !== 'cancelled');
                                $isActive = ($startTimestamp > $now && $res['status'] === 'confirmed');
                                $isPast = ($startTimestamp <= $now);
                                $statusClass = '';
                                $statusText = '';
                                if ($res['status'] === 'cancelled') {
                                    $statusClass = 'cancelled';
                                    $statusText = 'Отменено';
                                } elseif ($isPast) {
                                    $statusClass = 'completed';
                                    $statusText = 'Завершено';
                                } elseif ($isActive) {
                                    $statusClass = 'active';
                                    $statusText = 'Активно';
                                } else {
                                    $statusClass = 'pending';
                                    $statusText = 'Ожидает';
                                }
                            ?>
                                <div class="reservation-card" style="background: rgba(0,255,255,0.05); border: 1px solid #00ffff; border-radius: 10px; padding: 20px; transition: all 0.3s;">
                                    <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
                                        <div>
                                            <h4 style="color: #ff00ff;">Компьютер №<?= htmlspecialchars($res['computer_number']) ?></h4>
                                            <p><i class="fas fa-tag"></i> Тариф: <?= htmlspecialchars($res['tariff_name']) ?></p>
                                            <p><i class="fas fa-calendar-alt"></i> Дата: <?= htmlspecialchars($res['date_formatted']) ?></p>
                                            <p><i class="fas fa-clock"></i> Начало: <?= htmlspecialchars($res['time_formatted']) ?></p>
                                            <p><i class="fas fa-hourglass-half"></i> Длительность: <?= $res['duration_hours'] ?> ч</p>
                                            <p><i class="fas fa-ruble-sign"></i> Сумма: <?= $res['total_price'] ?> ₽</p>
                                            <p>Статус: <span class="status-badge status-<?= $statusClass ?>"><?= $statusText ?></span></p>
                                        </div>
                                        <?php if ($canCancel): ?>
                                            <form action="handlers/cancel_reservation.php" method="POST" onsubmit="return confirm('Отменить бронирование?');">
                                                <input type="hidden" name="reservation_id" value="<?= $res['id'] ?>">
                                                <button type="submit" class="btn-auth" style="background: rgba(255,0,0,0.2); border-color: #ff0000; color: #ff0000;">
                                                    <i class="fas fa-times-circle"></i> Отменить
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <h3 style="color: #00ffff; margin: 40px 0 20px;"><i class="fas fa-history"></i> История бонусов</h3>
<?php
$stmtTrans = $pdo->prepare("
    SELECT bt.*, r.id as res_id 
    FROM bonus_transactions bt 
    LEFT JOIN reservations r ON bt.reservation_id = r.id 
    WHERE bt.user_id = ? 
    ORDER BY bt.created_at DESC 
    LIMIT 50
");
$stmtTrans->execute([$userId]);
$transactions = $stmtTrans->fetchAll();

if (empty($transactions)): ?>
    <p>У вас пока нет операций с бонусами.</p>
<?php else: ?>
    <table class="admin-table" style="width:100%;">
        <thead>
            <tr><th>Дата</th><th>Описание</th><th>Сумма</th><th>Баланс после</th></tr>
        </thead>
        <tbody>
            <?php foreach ($transactions as $tr): ?>
            <tr>
                <td><?= date('d.m.Y H:i', strtotime($tr['created_at'])) ?></td>
                <td><?= htmlspecialchars($tr['description']) ?></td>
                <td style="color: <?= $tr['amount'] >= 0 ? '#00ff00' : '#ff0000' ?>;">
                    <?= $tr['amount'] > 0 ? '+' : '' ?><?= $tr['amount'] ?>
                </td>
                <td><?= $tr['balance_after'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
    <div style="background: rgba(255,0,0,0.2); border: 1px solid #ff0000; padding: 15px; margin-bottom: 20px; color: #ff0000;">
        <?= htmlspecialchars($_SESSION['error']) ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
    <div style="background: rgba(0,255,0,0.2); border: 1px solid #00ff00; padding: 15px; margin-bottom: 20px; color: #00ff00;">
        <?= htmlspecialchars($_SESSION['success']) ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

    <footer>
        <div class="container">
            <div class="social-links">
                <a href="#"><i class="fab fa-vk"></i></a>
                <a href="#"><i class="fab fa-telegram"></i></a>
                <a href="#"><i class="fab fa-discord"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                <a href="#"><i class="fab fa-twitch"></i></a>
            </div>
            <p>NEONZONE ©2026 | Киберпространство нового поколения</p>
        </div>
    </footer>
</body>
</html>