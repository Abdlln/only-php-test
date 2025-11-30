<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Only Test — Главная</title>
     <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="quest-page">
    <h1>Добро пожаловать!</h1>
    <div class="enter">
        <p><a href="login.php" >Войти</a></p>
        <p><a href="register.php">Зарегестрироваться</a></p>
    </div>
    </div>
</body>
</html>



