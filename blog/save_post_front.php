<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    die("Ошибка");
}

$title = $_POST['title'];
$content = $_POST['content'];
$user_id = $_SESSION['user_id'];

$imagePath = null;

// Загрузка картинки
if (!empty($_FILES['image']['name'])) {

    $folder = "uploads/";
    if (!is_dir($folder)) {
        mkdir($folder);
    }

    $filename = time() . "_" . $_FILES['image']['name'];
    $path = $folder . $filename;

    move_uploaded_file($_FILES['image']['tmp_name'], $path);

    $imagePath = $path;
}

// Сохранение в БД
$stmt = $conn->prepare("
INSERT INTO posts (user_id, title, content, image)
VALUES (?, ?, ?, ?)
");

$stmt->bind_param("isss", $user_id, $title, $content, $imagePath);
$stmt->execute();

// Перенаправление
header("Location: index.php");
exit;