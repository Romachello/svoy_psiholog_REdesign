<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/creative_styles.css">
</head>
<body>
    <div class="auth-container">
        <h2>Добавить статью</h2>
        <form action="post_handler.php" method="POST" enctype="multipart/form-data">
            <label for="title">Заголовок*</label>
            <input type="text" id="title" name="title" required>

            <label for="image">Изображение*</label>
            <input type="file" id="image" name="image" accept="image/*" required>

            <label for="content">Текст статьи*</label>
            <textarea id="content" name="content" rows="5" required></textarea>

            <button type="submit">Опубликовать</button>
        </form>
        <a href="change_password.html">Изменить пароль</a>
    </div>
</body>
</html>