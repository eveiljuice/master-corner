<?php
/**
 * Database Configuration
 * Уголок Мастера
 */

return [
    'host'     => getenv('DB_HOST') ?: '127.0.1.28',
    'database' => getenv('DB_NAME') ?: 'master_corner',
    'username' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASS') ?: '',
    'charset'  => 'utf8mb4',
    'options'  => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ],
];
