<?php
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/Auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($login) || empty($password)) {
        $error = "Заполните все поля!";
    } else {
        // проверяем, нет ли такого пользователя
        $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
        $stmt->execute([$login]);
        if ($stmt->fetch()) {
            $error = "Пользователь с таким логином уже существует!";
        } else {
            // регистрация + автологин и токен
            Auth::register($pdo, $login, $username, $password);
            $success = "Регистрация успешна! ";
            header("Refresh:2; url=/tasks/tasks.php");// редирект через 2 сек
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Регистрация</h2>
    <?php if ($error) echo "<p style='color:red'>$error</p>"; ?>
    <?php if ($success) echo "<p style='color:green'>$success</p>"; ?>

    <form method="post">
        <input type="text" name="login" placeholder="Логин" required><br> 
        <input type="text" name="username" placeholder="Имя" required><br> 
        <input type="password" name="password" placeholder="Пароль" required><br>
        <button type="submit">Зарегистрироваться</button>
    </form>

    <p><a href="login.php">Уже есть аккаунт? Войти</a></p>
</body>
</html>