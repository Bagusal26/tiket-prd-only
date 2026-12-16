<?php

declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

$configPath = dirname(__DIR__) . '/config/config.php';
$exampleConfigPath = dirname(__DIR__) . '/config/config.example.php';

/** @var array<string, mixed> $appConfig */
$appConfig = file_exists($configPath)
    ? require $configPath
    : require $exampleConfigPath;

if (($appConfig['app_env'] ?? 'development') === 'production') {
    ini_set('display_errors', '0');
} else {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/validation.php';
require_once __DIR__ . '/repositories/BookingRepository.php';
