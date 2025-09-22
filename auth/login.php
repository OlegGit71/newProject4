<?php
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/Auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';
    $remember = !empty($_POST['remember']);

    if (Auth::login($pdo, $login,  $password,  $remember)) {
        header("Location:../tasks/tasks.php");
        exit;
    } else {
        $error = "Неверный логин или пароль";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Вход</h2><td>
    <form method="post">
    <input type="text" name="login" placeholder="Логин" required>
    <input type="text" name="username" placeholder="Имя" required>
    <input type="password" name="password" placeholder="Пароль" required>
    <label>
        <input type="checkbox" name="remember"> Запомнить меня
    </label>
    <button type="submit">Войти</button>
</form>

<?php if (!empty($error)): ?>
        <p style="color:red;"><?= $error ?></p>
    <?php endif; ?>    
</body>
</html>

