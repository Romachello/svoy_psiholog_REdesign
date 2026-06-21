<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Проверка, что поля не пустые
    if (empty($username) || empty($password)) {
        echo "Логин и пароль не должны быть пустыми.";
        exit();
    }

    // Подготовка и выполнение запроса к базе данных
    $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($hash);
        $stmt->fetch();

        // Отладочное сообщение: выводим хеш пароля из базы данных
        echo "Полученный хеш пароля из базы данных: " . $hash . "<br>";

        // Проверка существования пользователя и верификация пароля
        if ($stmt->num_rows > 0) {
            // Отладочное сообщение: выводим введенный пароль и его хеш
            echo "Введенный пароль: " . $password . "<br>";
            echo "Хешированный введенный пароль: " . password_hash($password, PASSWORD_BCRYPT) . "<br>";

            if (password_verify($password, $hash)) {
                $_SESSION['username'] = $username;
                include './creative_dashboard.php';
                exit();
            } else {
                echo "Пароль неверен.";
            }
        } else {
            echo "Пользователь не найден.";
        }

        $stmt->close();
    } else {
        echo "Ошибка при подготовке запроса: " . $conn->error;
    }
}
?>