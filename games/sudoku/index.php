<?php
session_start();
require 'db.php';

$message = '';

// Procesar login
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
    } else {
        $message = "Credenciales incorrectas.";
    }
}

// Procesar selección de nivel
if (isset($_POST['level']) && isset($_SESSION['user_id'])) {
    $level = $_POST['level'];
    $valid_levels = ['facil', 'intermedio', 'dificil'];
    if (in_array($level, $valid_levels)) {
        $_SESSION['level'] = $level;
        header("Location: sudoku.php?level=$level");
        exit;
    } else {
        $message = "Nivel inválido.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Sudoku - Inicio</title>
    <link href="https://fonts.googleapis.com/css2?family=Rubik&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Rubik', sans-serif;
            background: linear-gradient(135deg, #eef2f3, #8e9eab);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: #ffffffee;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            max-width: 400px;
            width: 100%;
            text-align: center;
        }
        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }
        input[type=text], input[type=password], select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #27ae60;
            border: none;
            color: white;
            font-size: 18px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        button:hover {
            background: #219150;
        }
        .message {
            color: #e74c3c;
            margin-bottom: 15px;
            font-weight: bold;
        }
        .level-select {
            margin-top: 25px;
        }
        a {
            color: #2980b9;
            text-decoration: none;
            font-size: 14px;
        }
        a:hover {
            text-decoration: underline;
        }
        .sudoku-icon {
            font-size: 60px;
            color: #34495e;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sudoku-icon">🧩</div>

        <?php if (!isset($_SESSION['user_id'])): ?>
            <h2>Iniciar sesión en Sudoku</h2>

            <?php if ($message): ?>
                <div class="message"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="text" name="username" placeholder="Usuario" required autofocus>
                <input type="password" name="password" placeholder="Contraseña" required>
                <button type="submit" name="login">Entrar</button>
            </form>

            <p><a href="register.php">¿No tienes cuenta? Regístrate aquí</a></p>

        <?php else: ?>
            <h2>¡Hola, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
            <p>Selecciona la dificultad para comenzar a jugar:</p>

            <?php if ($message): ?>
                <div class="message"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <form method="POST" class="level-select">
                <select name="level" required>
                    <option value="" disabled selected>Selecciona nivel</option>
                    <option value="facil">🟢 Fácil</option>
                    <option value="intermedio">🟡 Intermedio</option>
                    <option value="dificil">🔴 Difícil</option>
                </select>
                <button type="submit">Jugar Sudoku</button>
            </form>

            <p><a href="logout.php">Cerrar sesión</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
