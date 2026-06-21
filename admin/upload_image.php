<?php
// Разрешённые MIME-типы
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

// Проверка на наличие файла
if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['error' => 'Файл не загружен']);
    exit;
}

$file = $_FILES['file'];
$type = mime_content_type($file['tmp_name']);

// Проверка MIME-типа
if (!in_array($type, $allowedTypes)) {
    http_response_code(400);
    echo json_encode(['error' => 'Недопустимый тип файла']);
    exit;
}

// Создание уникального имени
$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = uniqid() . '.' . $ext;
$uploadDir = __DIR__ . '/../uploads/';
$uploadPath = $uploadDir . $filename;

// Убедимся, что папка существует
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Сохраняем файл
if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
    http_response_code(500);
    echo json_encode(['error' => 'Ошибка при сохранении файла']);
    exit;
}

// Возвращаем путь
echo json_encode(['location' => '/uploads/' . $filename]);
exit;
