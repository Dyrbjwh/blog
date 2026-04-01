<?php
require 'check_admin.php';

$id = $_POST['id'];
$title = $_POST['title'];
$content = $_POST['content'];

$imagePath = null;

// Загрузка файла
if (!empty($_FILES['image']['name'])) {

    $folder = "../uploads/";
    if (!is_dir($folder)) {
        mkdir($folder);
    }

    $filename = time() . "_" . $_FILES['image']['name'];
    $path = $folder . $filename;

    move_uploaded_file($_FILES['image']['tmp_name'], $path);

    $imagePath = "uploads/" . $filename;
}

// INSERT или UPDATE
if ($id) {

    if ($imagePath) {
        $sql = "UPDATE posts SET title=?, content=?, image=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $title, $content, $imagePath, $id);
    } else {
        $sql = "UPDATE posts SET title=?, content=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $title, $content, $id);
    }

} else {

    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO posts (user_id, title, content, image) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $user_id, $title, $content, $imagePath);
}

$stmt->execute();

header("Location: posts.php");