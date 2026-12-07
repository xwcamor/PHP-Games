<?php
declare(strict_types=1);

session_start();

$error = '';
$dbHost = getenv('PHP_GAMES_DB_HOST') ?: '127.0.0.1';
$dbUser = getenv('PHP_GAMES_DB_USER') ?: 'root';
$dbPass = getenv('PHP_GAMES_DB_PASSWORD') ?: '';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname=memorama_db;charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log('Memorama database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check the Memorama database settings.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Completa el usuario y la contraseña.';
    } elseif ($action === 'register') {
        if (mb_strlen($username) > 50) {
            $error = 'El usuario no puede superar los 50 caracteres.';
        } elseif (strlen($password) < 8 || strlen($password) > 72) {
            $error = 'La contraseña debe tener entre 8 y 72 caracteres.';
        } else {
            $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
            $stmt->execute([$username]);

            if ($stmt->fetchColumn()) {
                $error = 'Ese usuario ya existe.';
            } else {
                try {
                    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
                    $stmt->execute([$username, $passwordHash]);

                    session_regenerate_id(true);
                    $_SESSION['username'] = $username;
                    header('Location: game.php');
                    exit;
                } catch (PDOException $exception) {
                    error_log('Memorama registration failed: ' . $exception->getMessage());
                    $error = 'No se pudo crear la cuenta. Inténtalo de nuevo.';
                }
            }
        }
    } elseif ($action === 'login') {
        $stmt = $pdo->prepare('SELECT id, password FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        $authenticated = false;
        if ($user) {
            $storedPassword = (string) $user['password'];
            $authenticated = password_verify($password, $storedPassword);

            // Upgrade old plain-text passwords from previous database dumps on successful login.
            if (!$authenticated && hash_equals($storedPassword, $password)) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $update = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
                $update->execute([$newHash, $user['id']]);
                $authenticated = true;
            }
        }

        if ($authenticated) {
            session_regenerate_id(true);
            $_SESSION['username'] = $username;
            header('Location: game.php');
            exit;
        }

        $error = 'Credenciales incorrectas.';
    } else {
        $error = 'Acción no válida.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memorama Login</title>
    <style>
        body {
            background: linear-gradient(to right, #ffecd2, #fcb69f);
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .login-container {
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            width: min(340px, 100%);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        h2 {
            margin-bottom: 20px;
            color: #ff4e50;
            text-align: center;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 14px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background: #ff4e50;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }
        input[type="submit"]:hover { background: #ff6a6a; }
        .tabs { display: flex; margin-bottom: 16px; gap: 6px; }
        .tab {
            flex: 1;
            text-align: center;
            padding: 10px;
            background: #eee;
            cursor: pointer;
            border-radius: 8px;
            font-weight: bold;
        }
        .tab.active { background: #fff; color: #ff4e50; outline: 2px solid #ff4e50; }
        .form-section { display: none; }
        .form-section.active { display: block; }
        .error { color: #b00020; text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>
<div class="login-container">
    <h2>Memorama</h2>
    <?php if ($error !== ''): ?>
        <div class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <div class="tabs">
        <button type="button" class="tab active" onclick="showTab('login', this)">Iniciar sesión</button>
        <button type="button" class="tab" onclick="showTab('register', this)">Registrarse</button>
    </div>

    <form method="post" id="login" class="form-section active">
        <input type="hidden" name="action" value="login">
        <input type="text" name="username" placeholder="Usuario" autocomplete="username" required>
        <input type="password" name="password" placeholder="Contraseña" autocomplete="current-password" required>
        <input type="submit" value="Ingresar">
    </form>

    <form method="post" id="register" class="form-section">
        <input type="hidden" name="action" value="register">
        <input type="text" name="username" placeholder="Nuevo usuario" maxlength="50" autocomplete="username" required>
        <input type="password" name="password" placeholder="Contraseña (mínimo 8 caracteres)" minlength="8" maxlength="72" autocomplete="new-password" required>
        <input type="submit" value="Registrarse">
    </form>
</div>

<script>
function showTab(tabId, button) {
    document.querySelectorAll('.tab').forEach(element => element.classList.remove('active'));
    document.querySelectorAll('.form-section').forEach(element => element.classList.remove('active'));
    document.getElementById(tabId).classList.add('active');
    button.classList.add('active');
}
</script>
</body>
</html>
