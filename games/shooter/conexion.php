<?php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servername = getenv('PHP_GAMES_DB_HOST') ?: '127.0.0.1';
$usernameDb = getenv('PHP_GAMES_DB_USER') ?: 'root';
$passwordDb = getenv('PHP_GAMES_DB_PASSWORD') ?: '';
$dbname = 'juegos';

try {
    $conn = new mysqli($servername, $usernameDb, $passwordDb, $dbname);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    error_log('Shooter database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check the Shooter database settings.');
}
