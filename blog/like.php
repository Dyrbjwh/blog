<?php
require 'config.php';

$type = $_POST['type']; // post или comment
$id = (int)$_POST['id'];

if ($type == "post") {
    $conn->query("UPDATE posts SET likes = likes + 1 WHERE id = $id");
    $res = $conn->query("SELECT likes FROM posts WHERE id = $id")->fetch_assoc();
} else {
    $conn->query("UPDATE comments SET likes = likes + 1 WHERE id = $id");
    $res = $conn->query("SELECT likes FROM comments WHERE id = $id")->fetch_assoc();
}

echo $res['likes'];