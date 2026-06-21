<?php
$servername = "localhost";
$username = "mysql";
$password = "mysql";  // Укажите пароль, который вы задали пользователю Nastya_lechit_24nA7
$dbname = "creative_blog";

// Создание подключения
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn == false){
   print("Ошибка: Невозможно подключиться к MySQL " . mysqli_connect_error());
}
else {
   print("Соединение установлено успешно");
}
// Проверка подключения
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Установка кодировки подключения
if (!$conn->set_charset("utf8")) {
    die("Error loading character set utf8: " . $conn->error);
}

?>