<?php
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../auth/Auth.php';

$userId = Auth::check($pdo);
if (!$userId) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $desc = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';
    if (!empty($title)) {
        $stmt = $pdo->prepare("INSERT INTO tasks (title, description, price) VALUES (?, ?, ?)");
        $stmt->execute([$title, $desc, $price]);
        header("Location: tasks.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить задачу</title>
    <link rel="stylesheet" href="../tasks/css/style.css">
</head>
<body>
<div class="container"> 
<h2>Добавить задачу</h2>
<form method="post">
    <p>Название</p>
    <input type="text" name="title" placeholder="Название" required><br>
    <p>Описание</p>
    <textarea name="description" placeholder="Описание"></textarea><br>
    <p>Цена</p>
    <input type="number" name="price" placeholder="Цена"><br>
    <button type="submit">Сохранить</button>
    <a href="tasks.php" class="btn">Назад к списку</a>
</form>

  <footer>
   <a href="../auth/logout.php">Выйти с этого устройства</a> I
   <a href="../auth/logout_all.php">Выйти со всех устройств</a>
  </footer>
 </div> 
</body>
</html>