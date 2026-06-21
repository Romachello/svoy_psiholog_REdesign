<?php
// --- ЛОКАЛЬНЫЙ СЕРВЕР (OpenServer) ---
$host = '127.0.0.1';     
$port = '3306';          // стандартный порт MySQL (или укажите свой, например 3308)
$db   = 'creative_blog';
$user = 'mysql';
$pass = 'mysql';

// --- ДАННЫЕ ДЛЯ ХОСТИНГА ---
// $host = '127.0.0.1';
// $port = '3308';            // Обычно порт не требуется указывать на хостинге
// $db   = 'romasobol1_nast9';
// $user = 'romasobol1_nast9';
// $pass = 'FDT!WSA1LGWeJLEC';

$charset = 'utf8mb4';

// Формируем DSN с учётом наличия порта
$dsn = "mysql:host=$host;" . (!empty($port) ? "port=$port;" : '') . "dbname=$db;charset=$charset";

$options = [
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
  $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
  die('Ошибка подключения к базе данных: ' . $e->getMessage());
}