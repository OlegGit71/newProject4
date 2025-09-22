<?php
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/Auth.php';

session_start();

// если пользователь авторизован
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];

    // удаляем все токены пользователя из базы
    $stmt = $pdo->prepare("DELETE FROM user_tokens WHERE user_id = ?");
    $stmt->execute([$userId]);

    // очищаем данные сессии
    $_SESSION = [];
    session_destroy();

    // чистим куку
    if (isset($_COOKIE['user'])) {
        setcookie('user', '', time() - 3600, '/');
    }
}

header('Location: login.php');
exit;
