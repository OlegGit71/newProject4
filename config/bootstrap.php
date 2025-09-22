<?php
// config/bootstrap.php

// Абсолютный путь к корню проекта
define('BASE_PATH', dirname(__DIR__));

/**
 * Функция подключения файлов из проекта
 *
 * @param string $path путь относительно корня проекта
 */
function project_path($path) {
    return BASE_PATH . '/' . ltrim($path, '/');
}

// Подключаем сразу connect.php
require_once project_path('config/connect.php');