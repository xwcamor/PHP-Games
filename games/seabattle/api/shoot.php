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
    respond(401, ['error' => 'Not authenticated.']);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['error' => 'Method not allowed.']);
}

$data = json_decode(file_get_contents('php://input'), true);
$gameId = filter_var($data['game_id'] ?? null, FILTER_VALIDATE_INT);
$row = filter_var($data['row'] ?? null, FILTER_VALIDATE_INT);
$col = filter_var($data['col'] ?? null, FILTER_VALIDATE_INT);

if ($gameId === false || $gameId === null || $row === false || $row === null ||
    $col === false || $col === null || $row < 0 || $row >= BOARD_SIZE ||
    $col < 0 || $col >= BOARD_SIZE) {
    respond(400, ['error' => 'Invalid game or shot coordinates.']);
}

$userId = (int) $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM games WHERE id = ? AND user_id = ? LIMIT 1");
$stmt->execute([$gameId, $userId]);
$game = $stmt->fetch();

if (!$game || $game['status'] !== 'playing' || $game['current_turn'] !== 'player') {
    respond(409, ['error' => 'The game is not active or it is not your turn.']);
}

$opponentBoard = json_decode($game['opponent_board'], true);
$playerShots = json_decode($game['player_shots'], true);
$playerBoard = json_decode($game['player_board'], true);
$opponentShots = json_decode($game['opponent_shots'], true);

foreach ([$opponentBoard, $playerShots, $playerBoard, $opponentShots] as $board) {
    if (!is_array($board) || count($board) !== BOARD_SIZE) {
        respond(500, ['error' => 'Stored game data is invalid.']);
    }
}

if (isset($playerShots[$row][$col])) {
    respond(409, ['error' => 'You have already fired at this cell.']);
}

$shipsConfig = [
    ['name' => 'Carrier', 'size' => 5, 'count' => 1],
    ['name' => 'Battleship', 'size' => 4, 'count' => 1],
    ['name' => 'Cruiser', 'size' => 3, 'count' => 1],
    ['name' => 'Submarine', 'size' => 3, 'count' => 1],
    ['name' => 'Destroyer', 'size' => 2, 'count' => 1],
];

$playerShot = process_shot($opponentBoard, $playerShots, $row, $col, $shipsConfig, 'opponent');
$playerShots = $playerShot['updated_shots_board'];

if ($playerShot['win']) {
    $stmt = $pdo->prepare(
        "UPDATE games
         SET player_shots = ?, status = 'player_won', current_turn = 'none'
         WHERE id = ? AND user_id = ? AND status = 'playing'"
    );
    $stmt->execute([json_encode($playerShots, JSON_THROW_ON_ERROR), $gameId, $userId]);

    respond(200, ['player_shot_outcome' => $playerShot]);
}

$aiTarget = select_ai_shot_target($opponentShots);
if ($aiTarget === null) {
    respond(500, ['error' => 'No available target remains for the computer player.']);
}

$aiShot = process_shot(
    $playerBoard,
    $opponentShots,
    $aiTarget['row'],
    $aiTarget['col'],
    $shipsConfig,
    'player'
);
$opponentShots = $aiShot['updated_shots_board'];
$aiShot['row'] = $aiTarget['row'];
$aiShot['col'] = $aiTarget['col'];

$gameStatus = $aiShot['win'] ? 'opponent_won' : 'playing';
$nextTurn = $aiShot['win'] ? 'none' : 'player';
if ($aiShot['win']) {
    $aiShot['loss'] = true;
}

$stmt = $pdo->prepare(
    "UPDATE games
     SET player_shots = ?, opponent_shots = ?, status = ?, current_turn = ?
     WHERE id = ? AND user_id = ? AND status = 'playing'"
);
$stmt->execute([
    json_encode($playerShots, JSON_THROW_ON_ERROR),
    json_encode($opponentShots, JSON_THROW_ON_ERROR),
    $gameStatus,
    $nextTurn,
    $gameId,
    $userId,
]);

if ($stmt->rowCount() !== 1) {
    respond(409, ['error' => 'The game changed while processing this shot. Refresh and try again.']);
}

respond(200, [
    'player_shot_outcome' => $playerShot,
    'ai_shot_outcome' => $aiShot,
]);
