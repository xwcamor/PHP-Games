<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['solution'])) {
    header("Location: index.php");
    exit;
}

$solution = $_SESSION['solution'];
$isCorrect = true;

for ($i = 0; $i < 9; $i++) {
    for ($j = 0; $j < 9; $j++) {
        $name = "cell_{$i}_{$j}";
        if (isset($_POST[$name]) && $_POST[$name] != '') {
            if ((int)$_POST[$name] !== $solution[$i][$j]) {
                $isCorrect = false;
                break 2;
            }
        } elseif ($solution[$i][$j] != $_SESSION['gameGrid'][$i][$j]) {
            $isCorrect = false;
            break 2;
        }
    }
}

if ($isCorrect) {
    echo "<h2 style='text-align:center;color:green;'>¡Correcto! Sudoku resuelto.</h2>";
    // Aquí podrías insertar el score en la base de datos si quieres
} else {
    echo "<h2 style='text-align:center;color:red;'>Incorrecto. Inténtalo de nuevo.</h2>";
}
echo "<p style='text-align:center;'><a href='sudoku.php'>Volver a jugar</a></p>";
