<?php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$dbHost = getenv('PHP_GAMES_DB_HOST') ?: '127.0.0.1';
$dbUser = getenv('PHP_GAMES_DB_USER') ?: 'root';
$dbPass = getenv('PHP_GAMES_DB_PASSWORD') ?: '';
$dbName = 'road_fighter';

try {
    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    error_log('Road Fighter database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check the Road Fighter database settings.');
}
