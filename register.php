<?php
session_start();
require_once 'includes/db.php';

$message = '';
$messageType = 'error'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        $message = 'Все поля обязательны для заполнения.';
    } elseif ($password !== $password2) {
        $message = 'Пароли не совпадают.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Неверный формат email.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
        $stmt->execute([$email, $phone]);
        if ($stmt->fetch()) {
            $message = 'Пользователь с таким email или телефоном уже существует.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)")
                ->execute([$name, $email, $phone, $hash]);
            $message = 'Регистрация прошла успешно! Теперь вы можете войти.';
            $messageType = 'success';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
  
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="register-page">
    <h2>Регистрация</h2>
    <?php if ($message) { ?>
        <div class="alert alert-<?= $messageType ?>"> <?= htmlspecialchars($message) ?></div>
    <?php } ?>
    <form method="POST" >
        <div class="regstier-form">
            <label>Имя:</label>
            <input name="name" required class="register-inp" autocomplete="off">
        </div>
        <div class="regstier-form">
            <label>Email:</label>
            <input name="email" type="email" required class="register-inp" autocomplete="off">
        </div>
        <div class="regstier-form">
            <label>Телефон:</label>
            <input name="phone" required class="register-inp" autocomplete="off">
        </div>
        <div class="regstier-form">
            <label>Пароль:</label>
            <input name="password" type="password" required class="register-inp" autocomplete="off">
        </div>
        <div class="regstier-form">
            <label>Повтор пароля:</label>
            <input name="password2" type="password" required class="register-inp" autocomplete="off">
        </div>
        <div class="register-actions">
            <button type="submit" class="register-btn">Зарегистрироваться</button>
            <a href="index.php" class="register-back-btn">Назад на главную</a>

        </div>
    </form>
    </div>
</body>
</html>