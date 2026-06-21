<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_SESSION['username'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Проверка, что новый пароль и его подтверждение совпадают
    if ($new_password !== $confirm_password) {
        echo "Новый пароль и подтверждение пароля не совпадают.";
        exit();
    }

    // Подготовка и выполнение запроса к базе данных для проверки текущего пароля
    $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($hash);
        $stmt->fetch();

        // Проверка текущего пароля
        if ($stmt->num_rows > 0 && password_verify($current_password, $hash)) {
            // Хеширование нового пароля
            $new_password_hashed = password_hash($new_password, PASSWORD_BCRYPT);

            // Обновление пароля в базе данных
            $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
            if ($update_stmt) {
                $update_stmt->bind_param("ss", $new_password_hashed, $username);
                if ($update_stmt->execute()) {
                    echo "Пароль успешно изменен.";
                } else {
                    echo "Ошибка при изменении пароля.";
                }
                $update_stmt->close();
            } else {
                echo "Ошибка при подготовке запроса на изменение пароля: " . $conn->error;
            }
        } else {
            echo "Текущий пароль неверен.";
        }

        $stmt->close();
    } else {
        echo "Ошибка при подготовке запроса: " . $conn->error;
    }
}
?>