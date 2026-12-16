<?php

declare(strict_types=1);

/**
 * Contoh konfigurasi aplikasi.
 * Salin file ini menjadi config/config.php untuk penggunaan lokal,
 * atau atur variabel lingkungan (DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS).
 */
return [
    'app_env' => getenv('APP_ENV') ?: 'development',
    'app_url' => getenv('APP_URL') ?: 'http://localhost:8000',
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'name' => getenv('DB_NAME') ?: 'tiket_prd_only',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '',
        'charset' => 'utf8mb4',
    ],
];
