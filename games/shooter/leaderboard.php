<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/conexion.php';

try {
    $stmt = $conn->prepare(
        'SELECT nombre_usuario, puntaje
         FROM puntajes
         ORDER BY puntaje DESC, fecha_puntaje ASC
         LIMIT 10'
    );
    $stmt->execute();
    $result = $stmt->get_result();
    $scores = $result->fetch_all(MYSQLI_ASSOC);

    $stmt->close();
    $conn->close();

    echo json_encode($scores, JSON_UNESCAPED_UNICODE);
} catch (mysqli_sql_exception $exception) {
    error_log('Shooter leaderboard failed: ' . $exception->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'The leaderboard is unavailable.']);
}
