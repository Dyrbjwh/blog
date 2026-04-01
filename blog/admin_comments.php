<?php
require 'check_admin.php';

$result = $conn->query("
SELECT comments.*, users.name, posts.title 
FROM comments
JOIN users ON comments.user_id = users.id
JOIN posts ON comments.post_id = posts.id
ORDER BY comments.created_at DESC
LIMIT 50
");
?>

<h1>Комментарии</h1>

<table border="1" cellpadding="5">
<tr>
    <th>Пост</th>
    <th>Автор</th>
    <th>Текст</th>
    <th>Дата</th>
    <th></th>
</tr>

<?php while($c = $result->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($c['title']) ?></td>
    <td><?= htmlspecialchars($c['name']) ?></td>
    <td><?= htmlspecialchars($c['content']) ?></td>
    <td><?= $c['created_at'] ?></td>
    <td>
        <a href="delete_comment.php?id=<?= $c['id'] ?>" onclick="return confirm('Удалить?')">❌</a>
    </td>
</tr>
<?php endwhile; ?>

</table>

<br>
<a href="posts.php">← Назад</a>