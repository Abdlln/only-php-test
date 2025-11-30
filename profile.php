<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: index.php');
    exit;
}

$message = '';
$messageType = 'error';

if (isset($_GET['edit']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $newPassword = $_POST['new_password'] ?? '';
    $newPassword2 = $_POST['new_password2'] ?? '';

    if (empty($name) || empty($email) || empty($phone)) {
        $message = 'Имя, email и телефон обязательны.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Неверный формат email.';
    } elseif ($newPassword !== '' && $newPassword !== $newPassword2) {
        $message = 'Новые пароли не совпадают.';
    } else {
        $stmt = $pdo->prepare("
            SELECT id FROM users 
            WHERE (email = ? OR phone = ?) 
              AND id != ?");

        $stmt->execute([$email, $phone, $_SESSION['user_id']]);
        if ($stmt->fetch()) {
            $message = 'Email или телефон уже используются другим пользователем.';
        } else {
            if ($newPassword !== '') {
                $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
                $pdo->prepare("
                    UPDATE users 
                    SET name = ?, email = ?, phone = ?, password = ? 
                    WHERE id = ?
                ")->execute([$name, $email, $phone, $passwordHash, $_SESSION['user_id']]);
            } else {
                $pdo->prepare("
                    UPDATE users 
                    SET name = ?, email = ?, phone = ? 
                    WHERE id = ?
                ")->execute([$name, $email, $phone, $_SESSION['user_id']]);
            }

            $user['name'] = $name;
            $user['email'] = $email;
            $user['phone'] = $phone;
            $message = 'Данные успешно обновлены!';
            $messageType = 'success';
            header('Location: profile.php?saved=1');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мой профиль</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="profile-page">
    <h2>Мой профиль</h2>
    <?php if (isset($_GET['saved'])) { ?>
        <div class="alert alert-success">Данные успешно обновлены!</div>
    <?php } elseif ($message) { ?>
        <div class="alert alert-<?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
    <?php } ?>

    <?php if (!isset($_GET['edit'])) { ?>
        <div class="profile-view">
            <p><strong>Имя:</strong> <?= htmlspecialchars($user['name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
            <p><strong>Телефон:</strong> <?= htmlspecialchars($user['phone']) ?></p>
        </div>
        <div class="actions">
            <a href="profile.php?edit=1" class="profile-edit-btn">Редактировать</a>
            <a href="logout.php" class="profile-logout-btn">Выйти</a>
        </div>
    <?php } else { ?>
        <form method="POST">
            <div class="profile-form">
                <label>Имя:</label>
                <input name="name" value="<?= htmlspecialchars($user['name']) ?>" required class="profile-inp" autocomplete="off">
            </div>
            <div class="profile-form">
                <label>Email:</label>
                <input name="email" type="email" value="<?= htmlspecialchars($user['email']) ?>" required class="profile-inp" autocomplete="off">
            </div>
            <div class="profile-form">
                <label>Телефон:</label>
                <input name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required class="profile-inp" autocomplete="off">
            </div>
            <div class="profile-form">
                <label>Новый пароль (оставьте пустым, чтобы не менять):</label>
                <input name="new_password" type="password" class="profile-inp" autocomplete="off">
            </div>
            <div class="profile-form">
                <label>Подтверждение нового пароля:</label>
                <input name="new_password2" type="password" class="profile-inp" autocomplete="off">
            </div>
            <div class="profile-actions-btns">
                <button type="submit" class="profile-save-btn">Сохранить</button>
                <a href="profile.php" class="profile-cancel-btn" >Отмена</a>
            </div>
        </form>
    <?php } ?>
    </div>
</body>
</html>