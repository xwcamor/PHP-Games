<?php
declare(strict_types=1);

$host = getenv('PHP_GAMES_DB_HOST') ?: '127.0.0.1';
$db = 'bomberman_db';
$user = getenv('PHP_GAMES_DB_USER') ?: 'root';
$pass = getenv('PHP_GAMES_DB_PASSWORD') ?: '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$db};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log('Bomberman database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check the Bomberman database settings.');
}
