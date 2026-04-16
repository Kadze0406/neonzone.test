<?php
session_start();
require __DIR__ . '/DB-connect.php';

$pdo = getDbConnection();

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$phone = trim($_POST['phone'] ?? '');

$errors = [];

// Проверка согласия на обработку ПД
if (!isset($_POST['personal_data_consent']) || $_POST['personal_data_consent'] != 1) {
    $errors[] = "Необходимо дать согласие на обработку персональных данных.";
}

if (empty($name)) $errors[] = 'Введите имя';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Введите корректный email';
if (empty($password) || strlen($password) < 6) $errors[] = 'Пароль должен быть не менее 6 символов';

if (!empty($errors)) {
    $_SESSION['register_errors'] = $errors;
    header('Location: /#registerModal');
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    $_SESSION['register_errors'] = ['Email уже зарегистрирован'];
    header('Location: /#registerModal');
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, phone_number, bonus_balance) VALUES (?, ?, ?, ?, 0)");
$stmt->execute([$name, $email, $hash, $phone]);

$_SESSION['user_id'] = $pdo->lastInsertId();
$_SESSION['user_name'] = $name;
$_SESSION['user_email'] = $email;
$_SESSION['user_phone'] = $phone;

header('Location: /');
exit;