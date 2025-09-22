<?php
class Auth {

    // логин с токеном
    public static function login($pdo, $login,  $password, $remember = false) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['user_id'] = $user['user_id'];

           if ($remember) {
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $token);
            $expiresAt = $remember ? time() + 60*60*24*30 : time() + 60*60*10;

            // сохраняем токен в базе
            $stmt = $pdo->prepare("INSERT INTO user_tokens (user_id, token_hash, expires_at) VALUES (?, ?, ?)");
            $stmt->execute([$user['user_id'], $tokenHash, date('Y-m-d H:i:s', $expiresAt)]);

            // сохраняем токен в куки
            setcookie('user', $token, $expiresAt, '/');
           }      

            return true;
        }
        return false;
    }

    // регистрация с автологином
    public static function register($pdo, $login, $username, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (login, username, password) VALUES (?, ?, ?)");
        $stmt->execute([$login, $username, $hash]);

        $userId = $pdo->lastInsertId();

        session_start();
        $_SESSION['user_id'] = $userId;

        // создаём токен
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);
        $expires = time() + 60*60*24*30;

        // сохраняем токен в базе
        $stmt = $pdo->prepare("INSERT INTO user_tokens (user_id, token_hash, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $tokenHash, date('Y-m-d H:i:s', $expires)]);

        // сохраняем токен в куки
        setcookie('user', $token, $expires, '/');

        return $userId;
    }

    // проверка сессии и токена
    public static function check($pdo) {
        session_start();

        if (!empty($_SESSION['user_id'])) {
            return $_SESSION['user_id'];
        }

        if (!empty($_COOKIE['user'])) {
            $tokenHash = hash('sha256', $_COOKIE['user']);
            $stmt = $pdo->prepare("SELECT * FROM user_tokens WHERE token_hash = ? AND expires_at > NOW()");
            $stmt->execute([$tokenHash]);
            $tokenData = $stmt->fetch();

            if ($tokenData) {
                $_SESSION['user_id'] = $tokenData['user_id'];
                return $tokenData['user_id'];
            }
        }

        return null;
    }

    // выход с текущего устройства
    public static function logout($pdo, $token) {
        session_start();
        $_SESSION = [];
        session_destroy();

        if ($token) {
            $stmt = $pdo->prepare("DELETE FROM user_tokens WHERE token_hash = ?");
            $stmt->execute([$token]);
        }

        setcookie('user', '', time() - 3600, '/');
    }

    // выход со всех устройств
    public static function logoutAll($pdo, $userId) {
        session_start();
        $_SESSION = [];
        session_destroy();

        $stmt = $pdo->prepare("DELETE FROM user_tokens WHERE user_id = ?");
        $stmt->execute([$userId]);

        setcookie('user', '', time() - 3600, '/');
    }
}