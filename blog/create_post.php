<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    die("Сначала войдите");
}
?>

<h1>Создать пост</h1>

<form method="POST" action="save_post_front.php" enctype="multipart/form-data">

Заголовок:<br>
<input type="text" name="title" required><br><br>

Текст:<br>
<textarea name="content" required></textarea><br><br>

Картинка:<br>
<input type="file" name="image"><br><br>

<button type="submit">Опубликовать</button>

</form>

<a href="index.php">← Назад</a>