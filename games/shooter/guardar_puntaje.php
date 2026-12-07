<?php
declare(strict_types=1);

session_start();
header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['success' => false, 'message' => 'Method not allowed.']);
}

if (empty($_SESSION['loggedin']) || empty($_SESSION['user_id']) || empty($_SESSION['username'])) {
    respond(401, ['success' => false, 'message' => 'Your session has expired. Sign in again.']);
}

$score = filter_input(INPUT_POST, 'puntaje', FILTER_VALIDATE_INT);
if ($score === false || $score === null || $score < 0) {
    respond(400, ['success' => false, 'message' => 'Invalid score.']);
}

require_once __DIR__ . '/conexion.php';

try {
    $userId = (int) $_SESSION['user_id'];
    $username = (string) $_SESSION['username'];

    $stmt = $conn->prepare(
        'INSERT INTO puntajes (usuario_id, puntaje, nombre_usuario) VALUES (?, ?, ?)'
    );
    $stmt->bind_param('iis', $userId, $score, $username);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    respond(200, ['success' => true, 'message' => 'Score saved successfully.']);
} catch (mysqli_sql_exception $exception) {
    error_log('Shooter score save failed: ' . $exception->getMessage());
    respond(500, ['success' => false, 'message' => 'The score could not be saved.']);
}
