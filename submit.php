<?php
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

    // Create a new blog post
    $blog_post = [
        'title' => $title,
        'content' => $content,
        'image' => $image_url,
    ];

    // Read existing blog posts
    $blog_posts = [];
    if (file_exists('blog_posts.json')) {
        $blog_posts = json_decode(file_get_contents('blog_posts.json'), true);
    }

    // Append new blog post
    $blog_posts[] = $blog_post;
    file_put_contents('blog_posts.json', json_encode($blog_posts));

    // Redirect to the blog page
    header('Location: blog.html');
}
?>