<?php
session_start();
require 'db.php';

$message = '';

// Registro de usuario
if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $message = "Por favor, complete todos los campos para registrar.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $message = "El usuario ya existe.";
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            if ($stmt->execute([$username, $hash])) {
                $message = "Usuario registrado correctamente. Ya puede iniciar sesión.";
            } else {
                $message = "Error al registrar usuario.";
            }
        }
    }
}

// Inicio de sesión
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: sudoku.php");
        exit;
    } else {
        $message = "Credenciales incorrectas.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Sudoku - Iniciar sesión / Registro</title>
    <link href="https://fonts.googleapis.com/css2?family=Rubik&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Rubik', sans-serif;
            background: linear-gradient(135deg, #f0f4f8, #d9e2ec);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: #ffffffee;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            max-width: 400px;
            width: 100%;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        h3 {
            color: #34495e;
            margin-bottom: 10px;
        }

        .form-section {
            margin-bottom: 25px;
        }

        input[type=text], input[type=password] {
            width: 100%;
            padding: 12px;
            margin: 8px 0 16px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #27ae60;
            border: none;
            color: white;
            font-size: 16px;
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
            text-align: center;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .sudoku-icon {
            font-size: 50px;
            text-align: center;
            margin-bottom: 10px;
            color: #2c3e50;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="sudoku-icon">🧠</div>
        <h2>Sudoku - Acceso</h2>

        <?php if ($message): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <!-- Formulario Login -->
        <div class="form-section">
            <form method="POST" action="">
                <h3>Iniciar sesión</h3>
                <input type="text" name="username" placeholder="Usuario" required />
                <input type="password" name="password" placeholder="Contraseña" required />
                <button type="submit" name="login">Iniciar sesión</button>
            </form>
        </div>

        <!-- Formulario Registro -->
        <div class="form-section">
            <form method="POST" action="">
                <h3>Registrarse</h3>
                <input type="text" name="username" placeholder="Usuario" required />
                <input type="password" name="password" placeholder="Contraseña" required />
                <button type="submit" name="register">Registrar</button>
            </form>
        </div>
    </div>

</body>
</html>
