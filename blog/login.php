<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        echo "Вы вошли! <a href='index.php'>На главную</a>";
    } else {
        echo "Неверный логин или пароль";
    }
}
?>

<h2>Вход</h2>

<form method="POST">
    Email:<br>
    <input type="email" name="email" required><br><br>

    Пароль:<br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Войти</button>
</form>