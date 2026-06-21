<?php
include 'config.php';

$result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
$posts = $result->fetch_all(MYSQLI_ASSOC);
echo json_encode($posts);
?>