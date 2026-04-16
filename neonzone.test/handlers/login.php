<?php
session_start();
require __DIR__ . '/DB-connect.php';

$pdo = getDbConnection();

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$errors = [];

if (empty($email) || empty($password)) {
    $errors[] = 'Заполните все поля';
}

if (empty($errors)) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_phone'] = $user['phone_number'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['bonus_balance'] = $user['bonus_balance'];
        header('Location: /');
        exit;
    } else {
        $errors[] = 'Неверный email или пароль';
    }
}

$_SESSION['login_errors'] = $errors;
header('Location: /#loginModal');

exit;