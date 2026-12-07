<?php
session_start();
require 'db.php';  // tu conexión PDO a BD

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$levels = [
    'facil' => 30,
    'intermedio' => 40,
    'dificil' => 50
];

$level = $_GET['level'] ?? 'facil';
if (!array_key_exists($level, $levels)) {
    $level = 'facil';
}

$emptyCells = $levels[$level];

// Funciones para generar y resolver el tablero
function generateSolvedBoard() {
    $board = array_fill(0, 9, array_fill(0, 9, 0));
    solveBoard($board);
    return $board;
}

function solveBoard(&$board) {
    for ($row = 0; $row < 9; $row++) {
        for ($col = 0; $col < 9; $col++) {
            if ($board[$row][$col] == 0) {
                $numbers = range(1, 9);
                shuffle($numbers);
                foreach ($numbers as $num) {
                    if (isSafe($board, $row, $col, $num)) {
                        $board[$row][$col] = $num;
                        if (solveBoard($board)) {
                            return true;
                        }
                        $board[$row][$col] = 0;
                    }
                }
                return false;
            }
        }
    }
    return true;
}

function isSafe($board, $row, $col, $num) {
    for ($x = 0; $x < 9; $x++) {
        if ($board[$row][$x] == $num || $board[$x][$col] == $num) return false;
    }
    $startRow = $row - $row % 3;
    $startCol = $col - $col % 3;
    for ($r = $startRow; $r < $startRow + 3; $r++) {
        for ($c = $startCol; $c < $startCol + 3; $c++) {
            if ($board[$r][$c] == $num) return false;
        }
    }
    return true;
}

$validationMessage = '';
$showSolution = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $solvedBoard = json_decode($_POST['solved_board'], true);
    $gameBoard = json_decode($_POST['game_board'], true);
    $elapsedTime = intval($_POST['elapsed_time']); // tiempo en segundos enviado desde JS

    $userBoard = [];
    $correct = true;

    for ($r = 0; $r < 9; $r++) {
        for ($c = 0; $c < 9; $c++) {
            $cellName = "cell_{$r}_{$c}";
            if (isset($_POST[$cellName])) {
                $val = trim($_POST[$cellName]);
                if ($val === '' || !ctype_digit($val)) {
                    $userBoard[$r][$c] = 0;
                } else {
                    $userBoard[$r][$c] = (int)$val;
                }
            } else {
                // Casillas fijas con valor original
                $userBoard[$r][$c] = $gameBoard[$r][$c];
            }

            if ($userBoard[$r][$c] !== (int)$solvedBoard[$r][$c]) {
                $correct = false;
            }
        }
    }

    if ($correct) {
        $validationMessage = "¡Felicidades! Sudoku completado correctamente en $elapsedTime segundos.";

        // Guardar tiempo en BD solo si es mejor
        $stmt = $pdo->prepare("SELECT MIN(score) AS best_time FROM scores WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $best = $stmt->fetch();

        if (!$best['best_time'] || $elapsedTime < $best['best_time']) {
            $stmtInsert = $pdo->prepare("INSERT INTO scores (user_id, score) VALUES (?, ?)");
            $stmtInsert->execute([$user_id, $elapsedTime]);
            $validationMessage .= " Nuevo récord personal!";
        }
    } else {
        $validationMessage = "Sudoku incorrecto. Aquí tienes la solución:";
        $showSolution = true;
    }
} else {
    $solvedBoard = generateSolvedBoard();
    $gameBoard = $solvedBoard;

    $cellsToRemove = $emptyCells;
    while ($cellsToRemove > 0) {
        $row = rand(0, 8);
        $col = rand(0, 8);
        if ($gameBoard[$row][$col] != 0) {
            $gameBoard[$row][$col] = 0;
            $cellsToRemove--;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<title>Sudoku - Nivel <?= htmlspecialchars(ucfirst($level)) ?></title>
<style>
    body { font-family: Arial, sans-serif; max-width: 600px; margin: 30px auto; text-align: center; }
    table { border-collapse: collapse; margin: 0 auto 20px; }
    td { border: 1px solid #555; width: 40px; height: 40px; text-align: center; vertical-align: middle; font-size: 20px; }
    td.box-border-right { border-right: 3px solid #000; }
    td.box-border-bottom { border-bottom: 3px solid #000; }
    input[type=number] { width: 38px; height: 38px; text-align: center; font-size: 20px; border: none; }
    input[type=number]:focus { outline: 2px solid #3498db; }
    button { padding: 10px 20px; font-size: 18px; cursor: pointer; background-color: #3498db; border: none; color: white; border-radius: 6px; margin: 10px 5px; }
    .message { font-size: 18px; margin: 15px 0; }
    .error { color: red; }
    .success { color: green; }
    a { text-decoration: none; color: #e74c3c; }
    #timer { font-size: 22px; margin-bottom: 15px; }
</style>
</head>
<body>

<h1>Sudoku - Nivel <?= htmlspecialchars(ucfirst($level)) ?></h1>

<div id="timer">Tiempo: 0s</div>

<?php if ($validationMessage): ?>
    <div class="message <?= $showSolution ? 'error' : 'success' ?>">
        <?= htmlspecialchars($validationMessage) ?>
    </div>
<?php endif; ?>

<form method="POST" action="" id="sudokuForm">
    <input type="hidden" name="solved_board" value='<?= json_encode($solvedBoard) ?>'>
    <input type="hidden" name="game_board" value='<?= json_encode($gameBoard) ?>'>
    <input type="hidden" name="elapsed_time" id="elapsed_time" value="0">
    <table>
        <?php for ($r = 0; $r < 9; $r++): ?>
            <tr>
                <?php for ($c = 0; $c < 9; $c++):
                    $val = $gameBoard[$r][$c];
                    $boxBorderRight = (($c + 1) % 3 === 0 && $c !== 8) ? 'box-border-right' : '';
                    $boxBorderBottom = (($r + 1) % 3 === 0 && $r !== 8) ? 'box-border-bottom' : '';
                ?>
                <td class="<?= $boxBorderRight . ' ' . $boxBorderBottom ?>">
                    <?php if ($val !== 0): ?>
                        <?= $val ?>
                    <?php else: ?>
                        <input type="number" name="cell_<?= $r ?>_<?= $c ?>" min="1" max="9" required>
                    <?php endif; ?>
                </td>
                <?php endfor; ?>
            </tr>
        <?php endfor; ?>
    </table>
    <button type="submit" name="submit">Verificar solución</button>
</form>

<a href="index.php">Volver a elegir nivel</a>

<?php if ($showSolution): ?>
    <h2>Solución correcta:</h2>
    <table>
        <?php for ($r = 0; $r < 9; $r++): ?>
            <tr>
                <?php for ($c = 0; $c < 9; $c++):
                    $val = $solvedBoard[$r][$c];
                    $boxBorderRight = (($c + 1) % 3 === 0 && $c !== 8) ? 'box-border-right' : '';
                    $boxBorderBottom = (($r + 1) % 3 === 0 && $r !== 8) ? 'box-border-bottom' : '';
                ?>
                <td class="<?= $boxBorderRight . ' ' . $boxBorderBottom ?>"><?= $val ?></td>
                <?php endfor; ?>
            </tr>
        <?php endfor; ?>
    </table>
<?php endif; ?>

<script>
let seconds = 0;
let timerEl = document.getElementById('timer');
let elapsedInput = document.getElementById('elapsed_time');

function updateTimer() {
    seconds++;
    timerEl.textContent = "Tiempo: " + seconds + "s";
    elapsedInput.value = seconds;
}

let timer = setInterval(updateTimer, 1000);

document.getElementById('sudokuForm').addEventListener('submit', function() {
    clearInterval(timer);
});
</script>

</body>
</html>
