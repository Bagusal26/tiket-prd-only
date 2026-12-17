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
        'host' => getenv('DB_HOST') ?: (getenv('MYSQLHOST') ?: '127.0.0.1'),
        'port' => getenv('DB_PORT') ?: (getenv('MYSQLPORT') ?: '3306'),
        'name' => getenv('DB_NAME') ?: (getenv('MYSQLDATABASE') ?: 'tiket_prd_only'),
        'user' => getenv('DB_USER') ?: (getenv('MYSQLUSER') ?: 'root'),
        'pass' => getenv('DB_PASS') !== false
            ? (string) getenv('DB_PASS')
            : (getenv('MYSQLPASSWORD') !== false ? (string) getenv('MYSQLPASSWORD') : ''),
        'charset' => 'utf8mb4',
    ],
];
