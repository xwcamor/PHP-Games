<?php
declare(strict_types=1);

$host = getenv('PHP_GAMES_DB_HOST') ?: '127.0.0.1';
$db = 'sudoku_game';
$user = getenv('PHP_GAMES_DB_USER') ?: 'root';
$pass = getenv('PHP_GAMES_DB_PASSWORD') ?: '';

$dsn = "mysql:host={$host};dbname={$db};charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $exception) {
    error_log('Sudoku database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check the Sudoku database settings.');
}
