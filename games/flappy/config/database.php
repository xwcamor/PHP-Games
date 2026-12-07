<?php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = getenv('PHP_GAMES_DB_HOST') ?: '127.0.0.1';
$user = getenv('PHP_GAMES_DB_USER') ?: 'root';
$pass = getenv('PHP_GAMES_DB_PASSWORD') ?: '';
$db = 'flappybird';

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset('utf8mb4');
    $mysqli = $conn; // Backward-compatible alias for JSON endpoints.
} catch (mysqli_sql_exception $exception) {
    error_log('Flappy Bird database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    if (str_contains($_SERVER['SCRIPT_NAME'] ?? '', '.php') &&
        in_array(basename($_SERVER['SCRIPT_NAME'] ?? ''), ['get_best_score.php', 'get_top_scores.php'], true)) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Database connection failed.']);
        exit;
    }
    exit('Database connection failed. Check the Flappy Bird database settings.');
}
