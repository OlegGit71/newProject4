<?php
require_once __DIR__ . '/config/connect.php';
require_once __DIR__ . '/auth/Auth.php';

// проверяем, авторизован ли пользователь
$userId = Auth::check($pdo);

if ($userId) {
    // если авторизован, перенаправляем в личный кабинет (tasks.php)
    header("Location: tasks/tasks.php");
} else {
    // если нет — на страницу входа
    header("Location: auth/register.php");
}
exit;