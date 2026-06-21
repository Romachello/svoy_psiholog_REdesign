<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $image = $_FILES['image'];

    // Upload directory
    $upload_dir = 'uploads/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Handling the uploaded image
    $image_path = $upload_dir . basename($image['name']);
    if (move_uploaded_file($image['tmp_name'], $image_path)) {
        $image_url = $image_path;
    } else {
        die('Ошибка при загрузке изображения.');
    }

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO posts (title, image, content) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $image_url, $content);

    if ($stmt->execute()) {
        include 'creative_blog.php';
        exit();
    } else {
        echo "Ошибка при добавлении статьи.";
    }
}
?>