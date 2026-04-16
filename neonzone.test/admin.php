<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? 'user') !== 'admin') {
    header('Location: /');
    exit;
}

require 'handlers/DB-connect.php';
$pdo = getDbConnection();

// Получаем данные для отображения
$tariffs = $pdo->query("SELECT * FROM tariffs ORDER BY id")->fetchAll();
$computers = $pdo->query("
    SELECT c.*, t.name as tariff_name 
    FROM computers c
    LEFT JOIN tariffs t ON c.tariff_id = t.id
    ORDER BY c.computer_number
")->fetchAll();
$settings = $pdo->query("SELECT * FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);

$message = $_SESSION['admin_message'] ?? '';
$msgType = $_SESSION['admin_msg_type'] ?? '';
unset($_SESSION['admin_message'], $_SESSION['admin_msg_type']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель NEONZONE</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-container { max-width: 1400px; margin: 120px auto 50px; padding: 0 20px; }
        .admin-tabs { display: flex; gap: 10px; margin-bottom: 30px; border-bottom: 1px solid #00ffff; }
        .tab-btn { padding: 12px 24px; background: transparent; border: none; color: #aaa; cursor: pointer; font-size: 1rem; border-bottom: 2px solid transparent; }
        .tab-btn.active { color: #00ffff; border-bottom-color: #00ffff; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .admin-table { width: 100%; border-collapse: collapse; margin: 20px 0; color: #fff; }
        .admin-table th, .admin-table td { padding: 12px; border-bottom: 1px solid rgba(0,255,255,0.2); text-align: left; }
        .admin-table th { color: #ff00ff; }
        .action-btn { background: none; border: 1px solid #00ffff; color: #00ffff; padding: 6px 12px; margin: 0 4px; cursor: pointer; border-radius: 4px; }
        .action-btn.danger { border-color: #ff0000; color: #ff0000; }
        .action-btn:hover { background: rgba(0,255,255,0.1); }
        .action-btn.danger:hover { background: rgba(255,0,0,0.1); }
        .form-panel { background: rgba(255,255,255,0.05); padding: 20px; margin-bottom: 20px; border-radius: 8px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #00ffff; }
        .form-control { width: 100%; padding: 10px; background: rgba(0,0,0,0.3); border: 1px solid #00ffff; color: #fff; border-radius: 4px; }
        .alert { padding: 10px; margin-bottom: 20px; border-radius: 4px; }
        .alert-success { background: rgba(0,255,0,0.1); border: 1px solid #00ff00; color: #00ff00; }
        .alert-error { background: rgba(255,0,0,0.1); border: 1px solid #ff0000; color: #ff0000; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="/" class="logo">NEON<span>ZONE</span></a>
                <div class="auth-buttons">
                    <span style="color: #00ffff; margin-right: 15px;">
                        <i class="fas fa-user-shield"></i> <?= htmlspecialchars($_SESSION['user_name']) ?>
                    </span>
                    <a href="handlers/logout.php" class="btn-auth"><i class="fas fa-sign-out-alt"></i> Выйти</a>
                </div>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <h2 style="text-align: left; margin-bottom: 30px;">АДМИНИСТРИРОВАНИЕ</h2>

        <?php if ($message): ?>
            <div class="alert alert-<?= $msgType ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="admin-tabs">
            <button class="tab-btn active" data-tab="tariffs">Тарифы</button>
            <button class="tab-btn" data-tab="computers">Компьютеры</button>
            <button class="tab-btn" data-tab="settings">Настройки</button>
        </div>

        <!-- Тарифы -->
        <div id="tariffs" class="tab-content active">
            <button class="btn" onclick="openTariffForm()" style="margin-bottom: 20px;"><i class="fas fa-plus"></i> Добавить</button>
            <div id="tariffForm" class="form-panel" style="display: none;">
                <h3 id="tariffFormTitle">Новый тариф</h3>
                <form action="handlers/admin_save.php" method="POST">
                    <input type="hidden" name="type" value="tariff">
                    <input type="hidden" name="id" id="tariffId">
                    <div class="form-group">
                        <label>Название</label>
                        <input type="text" name="name" id="tariffName" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Цена за час</label>
                        <input type="number" name="price_per_hour" id="tariffPrice" class="form-control" required min="0" step="0.01">
                    </div>
                    <div class="form-group">
                        <label><input type="checkbox" name="is_active" id="tariffActive" value="1" checked> Активен</label>
                    </div>
                    <button type="submit" class="btn">Сохранить</button>
                    <button type="button" class="btn" onclick="closeTariffForm()">Отмена</button>
                </form>
            </div>

            <table class="admin-table">
                <thead><tr><th>ID</th><th>Название</th><th>Цена</th><th>Статус</th><th>Действия</th></tr></thead>
                <tbody>
                    <?php foreach ($tariffs as $t): ?>
                    <tr>
                        <td><?= $t['id'] ?></td>
                        <td><?= htmlspecialchars($t['name']) ?></td>
                        <td><?= $t['price_per_hour'] ?> ₽</td>
                        <td><?= $t['is_active'] ? 'Активен' : 'Неактивен' ?></td>
                        <td>
                            <button class="action-btn" onclick='editTariff(<?= json_encode($t) ?>)'><i class="fas fa-edit"></i></button>
                            <form action="handlers/admin_delete.php" method="POST" style="display: inline;" onsubmit="return confirm('Удалить тариф?');">
                                <input type="hidden" name="type" value="tariff">
                                <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                <button type="submit" class="action-btn danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Компьютеры -->
        <div id="computers" class="tab-content">
            <button class="btn" onclick="openComputerForm()" style="margin-bottom: 20px;"><i class="fas fa-plus"></i> Добавить</button>
            <div id="computerForm" class="form-panel" style="display: none;">
                <h3 id="computerFormTitle">Новый компьютер</h3>
                <form action="handlers/admin_save.php" method="POST">
                    <input type="hidden" name="type" value="computer">
                    <input type="hidden" name="id" id="computerId">
                    <div class="form-group">
                        <label>Номер</label>
                        <input type="text" name="computer_number" id="computerNumber" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Название (например, "СТАНДАРТ")</label>
                        <input type="text" name="name" id="computerName" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Тариф</label>
                        <select name="tariff_id" id="computerTariff" class="form-control" required>
                            <option value="">Выберите</option>
                            <?php foreach ($tariffs as $t): ?>
                                <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>CPU</label>
                        <input type="text" name="cpu" id="computerCpu" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>GPU</label>
                        <input type="text" name="gpu" id="computerGpu" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>RAM (ГБ)</label>
                        <input type="number" name="ram_gb" id="computerRam" class="form-control" required min="1">
                    </div>
                    <div class="form-group">
                        <label>Монитор</label>
                        <input type="text" name="monitor" id="computerMonitor" class="form-control">
                    </div>
                    <div class="form-group">
                        <label><input type="checkbox" name="is_active" id="computerActive" value="1" checked> Активен</label>
                    </div>
                    <button type="submit" class="btn">Сохранить</button>
                    <button type="button" class="btn" onclick="closeComputerForm()">Отмена</button>
                </form>
            </div>

            <table class="admin-table">
                <thead><tr><th>ID</th><th>Номер</th><th>Название</th><th>Тариф</th><th>CPU</th><th>GPU</th><th>RAM</th><th>Статус</th><th>Действия</th></tr></thead>
                <tbody>
                    <?php foreach ($computers as $c): ?>
                    <tr>
                        <td><?= $c['id'] ?></td>
                        <td><?= htmlspecialchars($c['computer_number']) ?></td>
                        <td><?= htmlspecialchars($c['name']) ?></td>
                        <td><?= htmlspecialchars($c['tariff_name']) ?></td>
                        <td><?= htmlspecialchars($c['cpu']) ?></td>
                        <td><?= htmlspecialchars($c['gpu']) ?></td>
                        <td><?= $c['ram_gb'] ?> ГБ</td>
                        <td><?= $c['is_active'] ? 'Активен' : 'Неактивен' ?></td>
                        <td>
                            <button class="action-btn" onclick='editComputer(<?= json_encode($c) ?>)'><i class="fas fa-edit"></i></button>
                            <form action="handlers/admin_delete.php" method="POST" style="display: inline;" onsubmit="return confirm('Удалить компьютер?');">
                                <input type="hidden" name="type" value="computer">
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                <button type="submit" class="action-btn danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Настройки -->
        <div id="settings" class="tab-content">
            <form action="handlers/admin_save.php" method="POST" class="form-panel">
                <input type="hidden" name="type" value="settings">
                <?php
                $fields = [
                    'address' => 'Адрес',
                    'phone' => 'Телефон',
                    'working_hours' => 'Часы работы',
                    'about_text' => 'О клубе',
                    'vk_url' => 'VK',
                    'telegram_url' => 'Telegram',
                    'discord_url' => 'Discord',
                    'youtube_url' => 'YouTube'
                ];
                foreach ($fields as $key => $label):
                ?>
                <div class="form-group">
                    <label><?= $label ?></label>
                    <?php if ($key === 'about_text'): ?>
                        <textarea name="<?= $key ?>" class="form-control" rows="4"><?= htmlspecialchars($settings[$key] ?? '') ?></textarea>
                    <?php else: ?>
                        <input type="text" name="<?= $key ?>" class="form-control" value="<?= htmlspecialchars($settings[$key] ?? '') ?>">
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                <button type="submit" class="btn">Сохранить настройки</button>
            </form>
        </div>
    </div>

    <script>
        // Табы
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                btn.classList.add('active');
                document.getElementById(btn.dataset.tab).classList.add('active');
            });
        });

        // Функции для тарифов
        function openTariffForm() {
            document.getElementById('tariffForm').style.display = 'block';
            document.getElementById('tariffFormTitle').textContent = 'Новый тариф';
            document.getElementById('tariffId').value = '';
            document.getElementById('tariffName').value = '';
            document.getElementById('tariffPrice').value = '';
            document.getElementById('tariffActive').checked = true;
        }
        function closeTariffForm() {
            document.getElementById('tariffForm').style.display = 'none';
        }
        function editTariff(t) {
            openTariffForm();
            document.getElementById('tariffFormTitle').textContent = 'Редактировать тариф';
            document.getElementById('tariffId').value = t.id;
            document.getElementById('tariffName').value = t.name;
            document.getElementById('tariffPrice').value = t.price_per_hour;
            document.getElementById('tariffActive').checked = t.is_active == 1;
        }

        // Функции для компьютеров
        function openComputerForm() {
            document.getElementById('computerForm').style.display = 'block';
            document.getElementById('computerFormTitle').textContent = 'Новый компьютер';
            document.getElementById('computerId').value = '';
            document.getElementById('computerNumber').value = '';
            document.getElementById('computerName').value = '';
            document.getElementById('computerTariff').value = '';
            document.getElementById('computerCpu').value = '';
            document.getElementById('computerGpu').value = '';
            document.getElementById('computerRam').value = '';
            document.getElementById('computerMonitor').value = '';
            document.getElementById('computerActive').checked = true;
        }
        function closeComputerForm() {
            document.getElementById('computerForm').style.display = 'none';
        }
        function editComputer(c) {
            openComputerForm();
            document.getElementById('computerFormTitle').textContent = 'Редактировать компьютер';
            document.getElementById('computerId').value = c.id;
            document.getElementById('computerNumber').value = c.computer_number;
            document.getElementById('computerName').value = c.name;
            document.getElementById('computerTariff').value = c.tariff_id;
            document.getElementById('computerCpu').value = c.cpu;
            document.getElementById('computerGpu').value = c.gpu;
            document.getElementById('computerRam').value = c.ram_gb;
            document.getElementById('computerMonitor').value = c.monitor || '';
            document.getElementById('computerActive').checked = c.is_active == 1;
        }
    </script>
</body>
</html>