<?php
require 'config.php';

$id = (int)$_GET['id'];

// Получаем пост
$stmt = $conn->prepare("
SELECT posts.*, users.name 
FROM posts 
JOIN users ON posts.user_id = users.id
WHERE posts.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) die("Пост не найден");

// Получаем комментарии
$comments = $conn->query("
SELECT comments.*, users.name 
FROM comments 
JOIN users ON comments.user_id = users.id
WHERE post_id = $id
ORDER BY created_at DESC
");
?>

<h1><?= htmlspecialchars($post['title']) ?></h1>

<?php if ($post['image']): ?>
    <img src="<?= $post['image'] ?>" width="300"><br>
<?php endif; ?>

<p><?= nl2br(htmlspecialchars($post['content'])) ?></p>

<p>
    👍 <span id="post-likes"><?= $post['likes'] ?></span>
    <button onclick="likePost(<?= $post['id'] ?>)">Лайк</button>
</p>

<small>
    Автор: <?= $post['name'] ?> |
    <?= $post['created_at'] ?>
</small>

<hr>

<h3>Комментарии</h3>

<div id="comments">

<?php while($c = $comments->fetch_assoc()): ?>
    <div style="border:1px solid #ccc; margin:5px; padding:5px;">
        <b><?= htmlspecialchars($c['name']) ?></b><br>
        <?= htmlspecialchars($c['content']) ?><br>
        <small><?= $c['created_at'] ?></small>

        <br>
        👍 <span id="like-c-<?= $c['id'] ?>"><?= $c['likes'] ?></span>
        <button onclick="likeComment(<?= $c['id'] ?>)">Лайк</button>
    </div>
<?php endwhile; ?>

</div>

<hr>

<?php if (isset($_SESSION['user_id'])): ?>

<h3>Добавить комментарий</h3>

<textarea id="comment-text"></textarea><br>
<button onclick="addComment(<?= $id ?>)">Отправить</button>

<?php else: ?>

<p>Чтобы оставить комментарий, войдите</p>

<?php endif; ?>

<script src="script.js"></script>