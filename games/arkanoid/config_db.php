<?php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

define('DB_HOST', getenv('PHP_GAMES_DB_HOST') ?: '127.0.0.1');
define('DB_USER', getenv('PHP_GAMES_DB_USER') ?: 'root');
define('DB_PASS', getenv('PHP_GAMES_DB_PASSWORD') ?: '');
define('DB_NAME', 'juego_arkanoid_db');

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    $conn->set_charset('utf8mb4');

    $conn->query(
        'CREATE DATABASE IF NOT EXISTS ' . DB_NAME .
        ' CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
    );
    $conn->select_db(DB_NAME);

    $conn->query(
        "CREATE TABLE IF NOT EXISTS usuarios (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            nombre_usuario VARCHAR(50) NOT NULL UNIQUE,
            email VARCHAR(100) NOT NULL UNIQUE,
            contrasena VARCHAR(255) NOT NULL,
            fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );
} catch (mysqli_sql_exception $exception) {
    error_log('Arkanoid database initialization failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Database initialization failed. Check the Arkanoid database settings.');
}
