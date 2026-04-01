<?php
require 'check_admin.php';

$result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
?>

<h1>Управление постами</h1>

<a href="post_form.php">➕ Добавить пост</a>

<table border="1" cellpadding="5">
<tr>
    <th>ID</th>
    <th>Заголовок</th>
    <th>Действия</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['title']) ?></td>
    <td>
        <a href="post_form.php?id=<?= $row['id'] ?>">✏ Редактировать</a> |
        <a href="delete_post.php?id=<?= $row['id'] ?>" onclick="return confirm('Удалить?')">❌ Удалить</a>
    </td>
</tr>
<?php endwhile; ?>

</table>

<br>
<a href="comments.php">Комментарии</a>