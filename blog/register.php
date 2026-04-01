<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    // Проверки
    if (strlen($password) < 6) {
        die("Пароль должен быть не менее 6 символов");
    }

    if ($password !== $confirm) {
        die("Пароли не совпадают");
    }

    // Проверка email
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        die("Пользователь уже существует");
    }

    // Хеширование пароля
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // Сохранение
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hash);

    if ($stmt->execute()) {
        echo "Регистрация успешна! <a href='login.php'>Войти</a>";
    } else {
        echo "Ошибка: " . $conn->error;
    }
}
?>

<h2>Регистрация</h2>

<form method="POST">
    Имя:<br>
    <input type="text" name="name" required><br><br>

    Email:<br>
    <input type="email" name="email" required><br><br>

    Пароль:<br>
    <input type="password" name="password" required><br><br>

    Подтвердите пароль:<br>
    <input type="password" name="confirm" required><br><br>

    <button type="submit">Зарегистрироваться</button>
</form>