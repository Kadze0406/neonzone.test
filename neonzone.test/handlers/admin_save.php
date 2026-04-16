<?php
session_start();
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: /');
    exit;
}

require __DIR__ . '/DB-connect.php';
$pdo = getDbConnection();

$type = $_POST['type'] ?? '';

try {
    if ($type === 'tariff') {
        $id = $_POST['id'] ?: null;
        $name = trim($_POST['name'] ?? '');
        $price = floatval($_POST['price_per_hour'] ?? 0);
        $active = isset($_POST['is_active']) ? 1 : 0;

        if ($id) {
            $stmt = $pdo->prepare("UPDATE tariffs SET name=?, price_per_hour=?, is_active=? WHERE id=?");
            $stmt->execute([$name, $price, $active, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO tariffs (name, price_per_hour, is_active) VALUES (?, ?, ?)");
            $stmt->execute([$name, $price, $active]);
        }
        $_SESSION['admin_message'] = 'Тариф сохранён';
        $_SESSION['admin_msg_type'] = 'success';
    }
    elseif ($type === 'computer') {
        $id = $_POST['id'] ?: null;
        $computer_number = trim($_POST['computer_number'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $tariff_id = intval($_POST['tariff_id'] ?? 0);
        $cpu = trim($_POST['cpu'] ?? '');
        $gpu = trim($_POST['gpu'] ?? '');
        $ram = intval($_POST['ram_gb'] ?? 0);
        $monitor = trim($_POST['monitor'] ?? '');
        $active = isset($_POST['is_active']) ? 1 : 0;

        if ($id) {
            $stmt = $pdo->prepare("UPDATE computers SET computer_number=?, name=?, tariff_id=?, cpu=?, gpu=?, ram_gb=?, monitor=?, is_active=? WHERE id=?");
            $stmt->execute([$computer_number, $name, $tariff_id, $cpu, $gpu, $ram, $monitor, $active, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO computers (computer_number, name, tariff_id, cpu, gpu, ram_gb, monitor, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$computer_number, $name, $tariff_id, $cpu, $gpu, $ram, $monitor, $active]);
        }
        $_SESSION['admin_message'] = 'Компьютер сохранён';
        $_SESSION['admin_msg_type'] = 'success';
    }
    elseif ($type === 'settings') {
        $keys = ['address', 'phone', 'working_hours', 'about_text', 'vk_url', 'telegram_url', 'discord_url', 'youtube_url'];
        $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
        foreach ($keys as $key) {
            $stmt->execute([$key, $_POST[$key] ?? '']);
        }
        $_SESSION['admin_message'] = 'Настройки сохранены';
        $_SESSION['admin_msg_type'] = 'success';
    }
} catch (PDOException $e) {
    $_SESSION['admin_message'] = 'Ошибка: ' . $e->getMessage();
    $_SESSION['admin_msg_type'] = 'error';
}

header('Location: /admin.php');
exit;