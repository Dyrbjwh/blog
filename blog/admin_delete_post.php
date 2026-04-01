<?php
require 'check_admin.php';

$id = (int)$_GET['id'];

// Удаляем комментарии
$conn->query("DELETE FROM comments WHERE post_id = $id");

// Удаляем пост
$conn->query("DELETE FROM posts WHERE id = $id");

header("Location: posts.php");