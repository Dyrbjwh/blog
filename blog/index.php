<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'config.php';


// Сколько постов на странице
$limit = 5;

// Текущая страница
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// OFFSET
$offset = ($page - 1) * $limit;

// Получаем посты + имя автора
$sql = "
SELECT posts.*, users.name 
FROM posts 
LEFT JOIN users ON posts.user_id = users.id
ORDER BY posts.created_at DESC
LIMIT $limit OFFSET $offset
";

$result = $conn->query($sql);

// Общее количество постов
$total = $conn->query("SELECT COUNT(*) as count FROM posts")->fetch_assoc()['count'];
$total_pages = ceil($total / $limit);
?>

<h1>Блог</h1>
<?php if (isset($_SESSION['user_id'])): ?>
    <a href="create_post.php">➕ Создать пост</a>
<?php else: ?>
    <p><a href="login.php">Войди</a>, чтобы создать пост</p>
<?php endif; ?>
<?php if (isset($_SESSION['user_id'])): ?>
    <p>
        Вы вошли как ID: <?= $_SESSION['user_id'] ?>
        |
        <a href="logout.php">🚪 Выйти</a>
    </p>
<?php else: ?>
    <p>
        <a href="login.php">Войти</a> |
        <a href="register.php">Регистрация</a>
    </p>
<?php endif; ?>

<?php while($post = $result->fetch_assoc()): ?>

    <div style="border:1px solid #ccc; padding:10px; margin-bottom:15px;">
        
        <!-- Заголовок -->
        <h2>
            <a href="post.php?id=<?= $post['id'] ?>">
                <?= htmlspecialchars($post['title']) ?>
            </a>
        </h2>

        <!-- Картинка -->
        <?php if (!empty($post['image'])): ?>
            <img src="<?= $post['image'] ?>" width="200"><br>
        <?php endif; ?>

        <!-- Превью текста -->
        <p>
            <?= mb_substr(strip_tags($post['content']), 0, 200) ?>...
        </p>

        <!-- Автор и дата -->
        <small>
            Автор: <?= htmlspecialchars($post['name']) ?> |
            Дата: <?= $post['created_at'] ?>
        </small>

    </div>

<?php endwhile; ?>

<!-- ПАГИНАЦИЯ -->
<div>

<?php if ($page > 1): ?>
    <a href="?page=<?= $page - 1 ?>">⬅ Предыдущая</a>
<?php endif; ?>

<?php for ($i = 1; $i <= $total_pages; $i++): ?>
    <a href="?page=<?= $i ?>">
        <?= $i ?>
    </a>
<?php endfor; ?>

<?php if ($page < $total_pages): ?>
    <a href="?page=<?= $page + 1 ?>">Следующая ➡</a>
<?php endif; ?>

</div>