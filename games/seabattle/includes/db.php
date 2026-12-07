<?php
declare(strict_types=1);

$dbHost = getenv('PHP_GAMES_DB_HOST') ?: '127.0.0.1';
$dbName = 'seabattle_db';
$dbUser = getenv('PHP_GAMES_DB_USER') ?: 'root';
$dbPass = getenv('PHP_GAMES_DB_PASSWORD') ?: '';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log('Sea Battle database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check the Sea Battle database settings.');
}
