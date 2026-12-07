<?php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = getenv('PHP_GAMES_DB_HOST') ?: '127.0.0.1';
$user = getenv('PHP_GAMES_DB_USER') ?: 'root';
$pass = getenv('PHP_GAMES_DB_PASSWORD') ?: '';
$db = 'tic_tac_toe';

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    error_log('Tic-Tac-Toe database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check the Tic-Tac-Toe database settings.');
}
