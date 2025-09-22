<?php
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../auth/Auth.php';

$userId = Auth::check($pdo);
if (!$userId) {
    header("Location: ../auth/login.php");
    exit;
}

$taskId = $_GET['taskId'] ?? 0;


// проверка принадлежности задачи
$stmt = $pdo->prepare("SELECT * FROM users_tasks WHERE taskId = ? AND user_id = ?");
$stmt->execute([$taskId, $userId]);
$relation = $stmt->fetch();

if ($relation) {
    die("Ошибка: вы не можете редактировать чужую задачу!");
}

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE taskId = ?");
$stmt->execute([$taskId]);
$task = $stmt->fetch();

    if (!$task) {
    die("Задача не найдена");
}

// обработка формы редактирования
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $desc = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';
    $stmt = $pdo->prepare("UPDATE tasks SET title = ?, description = ?, price = ? WHERE taskId = ?");
    $stmt->execute([$title, $desc, $price, $taskId]);
    header("Location: tasks.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать задачу</title>
    <link rel="stylesheet" href="../tasks/css/style.css">
</head>
<body>
   <div class="container"> 
<h2>Редактировать задачу</h2>
<form method="post">
    <p>Название</p>
    <input type="hidden" name="taskId" value="<?= $taskId ?>"><br>
    <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" required><br>
    <p>Описание</p>
    <textarea name="description"><?= htmlspecialchars($task['description']) ?></textarea><br>
    <p>Цена</p>
    <input type="number" name="price" value="<?= $task['price']?>">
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