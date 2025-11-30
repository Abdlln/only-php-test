<?php
session_start();
require_once 'includes/db.php';

$message = '';

function validateSmartCaptcha($token, $secretKey) {
    if (empty($token) || empty($secretKey)) {
        return false;
    }

    $postData = http_build_query([
        'secret' => $secretKey,
        'token' => $token,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'
    ]);

    $ch = curl_init('https://smartcaptcha.yandexcloud.net/validate');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($httpCode !== 200) {
        return false;
    }

    $result = json_decode($response, true);
    return is_array($result) && isset($result['status']) && $result['status'] === 'ok';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $captchaToken = $_POST['smart-token'] ?? '';
    $secretKey = 'YOUR_SECRET_KEY';

    if (empty($login) || empty($password)) {
        $message = 'Заполните все поля.';
    } elseif (!validateSmartCaptcha($captchaToken, $secretKey)) {
        $message = 'Пройдите проверку безопасности (SmartCaptcha).';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR phone = ?");
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: profile.php');
            exit;
        } else {
            $message = 'Неверный email/телефон или пароль.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
    <script src="https://smartcaptcha.yandexcloud.net/captcha.js" defer></script>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="login-page">
        <h2>Вход</h2>

        <?php if ($message) { ?>
            <div class="login-alert"><?= htmlspecialchars($message) ?></div>
        <?php } ?>

        <form method="POST" id="loginForm">
            <div class="form-group">
                <label>Email или телефон:</label>
                <input name="login" required class="login-inp" autocomplete="off">
            </div>
            <div class="form-group">
                <label>Пароль:</label>
                <input name="password" type="password" required class="login-inp" autocomplete="off">
            </div>

            
            <div class="form-group">
                <label>Проверка безопасности:</label>
                <div
                class="smart-captcha"
                data-sitekey="ysc1_OXg6QHuD1D2TnkC0HHCzxD4Rbw5GjzTsalDtqotbc28d2655"
                ></div>
            </div>
            
            <div class="login-actions">
                <button type="submit" class="login-btn">Войти</button>
                <a href="index.php" class="login-logout-btn">Назад на главную</a>
            </div>
        </form>
    </div>
    
</body>
</html>
