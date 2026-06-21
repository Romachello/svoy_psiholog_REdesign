<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: admin/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Админ-панель</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
  <div class="admin-wrapper">
    <h1>Добро пожаловать в админ-панель</h1>
    <p><a href="./logout.php">Выйти</a></p>
    <!-- Тут будет интерфейс добавления/редактирования статей -->
  </div>
</body>
</html>
