<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    die("Ошибка");
}

$post_id = (int)$_POST['post_id'];
$content = trim($_POST['content']);

if ($content == "") {
    die("Пустой комментарий");
}

$stmt = $conn->prepare("
INSERT INTO comments (post_id, user_id, content)
VALUES (?, ?, ?)
");

$stmt->bind_param("iis", $post_id, $_SESSION['user_id'], $content);
$stmt->execute();

// Получаем имя пользователя
$user = $conn->query("SELECT name FROM users WHERE id=".$_SESSION['user_id'])->fetch_assoc();

echo json_encode([
    "name" => $user['name'],
    "content" => $content,
    "date" => date("Y-m-d H:i:s")
]);