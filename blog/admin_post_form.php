<?php
require 'check_admin.php';

$id = $_GET['id'] ?? null;
$post = null;

if ($id) {
    $res = $conn->query("SELECT * FROM posts WHERE id=".(int)$id);
    $post = $res->fetch_assoc();
}
?>

<h1><?= $id ? "Редактировать" : "Добавить" ?> пост</h1>

<form method="POST" action="save_post.php" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $post['id'] ?? '' ?>">

Заголовок:<br>
<input type="text" name="title" value="<?= $post['title'] ?? '' ?>"><br><br>

Текст:<br>
<textarea name="content"><?= $post['content'] ?? '' ?></textarea><br><br>

Картинка:<br>
<input type="file" name="image"><br><br>

<?php if (!empty($post['image'])): ?>
    <img src="../<?= $post['image'] ?>" width="150"><br>
<?php endif; ?>

<button type="submit">Сохранить</button>

</form>