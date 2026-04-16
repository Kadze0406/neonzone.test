<?php
require __DIR__ . '/DB-connect.php';

$pdo = getDbConnection();

header('Content-Type: application/json');

$date = $_GET['date'] ?? '';
$time = $_GET['time'] ?? '';
$duration = intval($_GET['duration'] ?? 1);
$tariff_id = isset($_GET['tariff_id']) ? intval($_GET['tariff_id']) : null;

if (empty($date) || empty($time)) {
    echo json_encode(['error' => 'Не указана дата или время']);
    exit;
}

// Рассчитываем время окончания
$startDateTime = $date . ' ' . $time . ':00';
$endDateTime = date('Y-m-d H:i:s', strtotime($startDateTime) + $duration * 3600);

// Получаем все компьютеры
$sqlComputers = "SELECT c.*, t.name as tariff_name, t.price_per_hour 
                 FROM computers c 
                 JOIN tariffs t ON c.tariff_id = t.id 
                 WHERE c.is_active = 1";

if ($tariff_id) {
    $sqlComputers .= " AND c.tariff_id = :tariff_id";
}

$stmtComputers = $pdo->prepare($sqlComputers);

if ($tariff_id) {
    $stmtComputers->execute([':tariff_id' => $tariff_id]);
} else {
    $stmtComputers->execute();
}

$computers = $stmtComputers->fetchAll(PDO::FETCH_ASSOC);

// Проверяем каждый компьютер на доступность
$availableComputers = [];
$bookedComputers = [];

foreach ($computers as $computer) {
    // Проверяем, есть ли бронирования на это время
    $sqlCheck = "SELECT COUNT(*) FROM reservations 
                 WHERE computer_id = :computer_id 
                 AND status IN ('pending', 'confirmed')
                 AND (
                     (start_time < :end_time AND 
                      DATE_ADD(start_time, INTERVAL duration_hours HOUR) > :start_time)
                 )";
    
    $stmtCheck = $pdo->prepare($sqlCheck);
    $stmtCheck->execute([
        ':computer_id' => $computer['id'],
        ':start_time' => $startDateTime,
        ':end_time' => $endDateTime
    ]);
    
    $bookingCount = $stmtCheck->fetchColumn();
    
    $computerData = [
        'id' => $computer['id'],
        'number' => $computer['computer_number'],
        'name' => $computer['name'],
        'tariff' => $computer['tariff_name'],
        'cpu' => $computer['cpu'],
        'gpu' => $computer['gpu'],
        'ram' => $computer['ram_gb'],
        'monitor' => $computer['monitor'],
        'price' => $computer['price_per_hour']
    ];
    
    if ($bookingCount == 0) {
        $availableComputers[] = $computerData;
    } else {
        $bookedComputers[] = $computerData;
    }
}

echo json_encode([
    'date' => $date,
    'time' => $time,
    'duration' => $duration,
    'available' => $availableComputers,
    'booked' => $bookedComputers,
    'available_count' => count($availableComputers),
    'total_count' => count($computers)
]);

