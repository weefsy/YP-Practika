<?php
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../db_config.php';
    
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
        if ($user && $password === $user['password']) {
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_username'] = $user['username'];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Неверное имя пользователя или пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в админ-панель — PIKMICOFFE</title>
    <link rel="stylesheet" href="../adelko1.css">
    <style>
        .admin-login { max-width: 400px; margin: 100px auto; padding: 40px; text-align: center; }
        .admin-login h1 { margin-bottom: 30px; }
        .admin-login input { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; }
        .admin-login button { width: 100%; padding: 12px; background: #2c1810; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; }
        .admin-login button:hover { background: #3d2518; }
        .error { color: red; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="admin-login">
        <h1>Вход в админ-панель</h1>
        <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Логин" required>
            <input type="password" name="password" placeholder="Пароль" required>
            <button type="submit">Войти</button>
        </form>
        <p style="margin-top: 20px; font-size: 14px; color: #666;">Логин: admin, Пароль: admin123</p>
    </div>
</body>
</html>