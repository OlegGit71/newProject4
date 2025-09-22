<?php
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/Auth.php';

session_start();

// удаляем данные сессии
$_SESSION = [];
session_destroy();

// если есть куки с токеном — удаляем и из БД, и из браузера
if (isset($_COOKIE['user'])) {
    $token = $_COOKIE['user'];
    $tokenHash = hash('sha256', $token);

    $stmt = $pdo->prepare("DELETE FROM user_tokens WHERE token_hash = ?");
    $stmt->execute([$tokenHash]);

    setcookie('user', '', time() - 3600, '/');
}

// редирект на страницу входа
header('Location: login.php');
exit;
