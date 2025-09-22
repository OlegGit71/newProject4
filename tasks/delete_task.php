<?php
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../auth/Auth.php';

$userId = Auth::check($pdo);
if (!$userId) {
    header("Location: ../auth/login.php");
    exit;
}

$taskId = $_POST['taskId'] ?? 0;

// проверяем, что задача существует и принадлежит текущему пользователю
$stmt = $pdo->prepare("SELECT * FROM users_tasks WHERE taskId = ? AND user_id = ?");
$stmt->execute([$taskId, $userId]);
$relation = $stmt->fetch();

if ($relation) {
    die("Ошибка: вы не можете удалить чужую задачу!");
}
// Удаляем задачу
$stmt = $pdo->prepare("DELETE FROM tasks WHERE taskId = ?");
$stmt->execute([$taskId]);
// Удаляем связь в users_tasks
$stmt = $pdo->prepare("DELETE FROM users_tasks WHERE taskId = ?");
$stmt->execute([$taskId]);

header("Location: tasks.php");
exit;
