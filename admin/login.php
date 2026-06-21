<?php
session_start();
require_once '../config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (
        $username === ADMIN_LOGIN &&
        password_verify($password, ADMIN_PASSWORD_HASH)
    ) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin/add_article.php');
        exit;
    } else {
        $error = 'Неверный логин или пароль.';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Вход в админ-панель</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
  <div class="login-container">
    <h2>Вход в админ-панель</h2>
    <?php if ($error): ?>
      <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
      <label>Логин:</label>
      <input type="text" name="username" required>
      <label>Пароль:</label>
      <input type="password" name="password" required>
      <button type="submit">Войти</button>
    </form>
  </div>
</body>
</html>