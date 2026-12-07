<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/game_logic_functions.php';

header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    respond(401, ['success' => false, 'message' => 'Not authenticated.']);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['success' => false, 'message' => 'Method not allowed.']);
}

$data = json_decode(file_get_contents('php://input'), true);
$gameId = filter_var($data['game_id'] ?? null, FILTER_VALIDATE_INT);
$board = $data['player_board'] ?? null;

if ($gameId === false || $gameId === null || !is_array($board) || count($board) !== BOARD_SIZE) {
    respond(400, ['success' => false, 'message' => 'Invalid game or board data.']);
}

$shipCells = 0;
foreach ($board as $row) {
    if (!is_array($row) || count($row) !== BOARD_SIZE) {
        respond(400, ['success' => false, 'message' => 'The board must be a 10 by 10 grid.']);
    }

    foreach ($row as $cell) {
        if (!in_array($cell, [0, 1], true)) {
            respond(400, ['success' => false, 'message' => 'The board contains invalid cells.']);
        }
        $shipCells += $cell;
    }
}

// Carrier (5), battleship (4), two cruisers/submarines (3 + 3), destroyer (2) = 17 cells.
if ($shipCells !== 17) {
    respond(400, ['success' => false, 'message' => 'Place all five ships before starting the game.']);
}

$userId = (int) $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT id FROM games WHERE id = ? AND user_id = ? AND status = 'setup'");
$stmt->execute([$gameId, $userId]);

if (!$stmt->fetchColumn()) {
    respond(404, ['success' => false, 'message' => 'Setup game not found for this account.']);
}

$shipsConfig = [
    ['name' => 'Carrier', 'size' => 5, 'count' => 1],
    ['name' => 'Battleship', 'size' => 4, 'count' => 1],
    ['name' => 'Cruiser', 'size' => 3, 'count' => 1],
    ['name' => 'Submarine', 'size' => 3, 'count' => 1],
    ['name' => 'Destroyer', 'size' => 2, 'count' => 1],
];

$opponentBoard = generate_random_ship_placements(BOARD_SIZE, $shipsConfig);
$emptyShots = array_fill(0, BOARD_SIZE, array_fill(0, BOARD_SIZE, null));

$stmt = $pdo->prepare(
    "UPDATE games
     SET player_board = ?, opponent_board = ?, player_shots = ?, opponent_shots = ?,
         status = 'playing', current_turn = 'player'
     WHERE id = ? AND user_id = ? AND status = 'setup'"
);

$stmt->execute([
    json_encode($board, JSON_THROW_ON_ERROR),
    json_encode($opponentBoard, JSON_THROW_ON_ERROR),
    json_encode($emptyShots, JSON_THROW_ON_ERROR),
    json_encode($emptyShots, JSON_THROW_ON_ERROR),
    $gameId,
    $userId,
]);

if ($stmt->rowCount() !== 1) {
    respond(409, ['success' => false, 'message' => 'The game could not be started. Refresh and try again.']);
}

respond(200, ['success' => true, 'message' => 'Ship placement confirmed. The game has started.']);
