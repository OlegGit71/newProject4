<?php
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../auth/Auth.php';

$userId = Auth::check($pdo);
if (!$userId) {
    header("Location: ../auth/login.php");
    exit;
}


$taskId = $_GET['taskId'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE taskId = ? ");
$stmt->execute([$taskId]);
$task = $stmt->fetch();

if (!$task) {
    die("Задача не найдена");
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../tasks/css/style.css">
    <title>Товар</title>
</head>
<body>

  <h2>Ваш товар</h2>
  <form action="../tasks/tasks.php" method="post">
    <p>Название</p>
    <input type="hidden" name="taskId" value="<?= $taskId ?>">
    <input type="text" name="title" value="<?= $task['title']?>">
    <p>Описание</p>
    <textarea name="description"><?= $task['description']?></textarea>
    <p>Цена</p>
    <input type="number" name="price" value="<?= $task['price']?>">
    <button type="submit" >Все товары</button>
 </form>
    
</body>
</html>