<?php

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'taskBase';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
   PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
   PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_BOTH,

];
try {
  $pdo = new PDO($dsn,$user, $pass, $options);
  } catch (\PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}