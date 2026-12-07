<?php
declare(strict_types=1);

session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Ingresa tu usuario y contraseña.';
    } else {
        require_once __DIR__ . '/db.php';

        try {
            $stmt = $conn->prepare('SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $stmt->bind_result($userId, $dbUsername, $storedPassword);

            $userFound = $stmt->fetch();
            $stmt->close();

            $passwordValid = false;
            if ($userFound) {
                $passwordValid = password_verify($password, $storedPassword);

                // Upgrade the original plain-text demo password after a successful legacy login.
                if (!$passwordValid && hash_equals((string) $storedPassword, $password)) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $update = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
                    $update->bind_param('si', $newHash, $userId);
                    $update->execute();
                    $update->close();
                    $passwordValid = true;
                }
            }

            $conn->close();

            if ($passwordValid) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $userId;
                $_SESSION['username'] = $dbUsername;
                header('Location: game.php');
                exit;
            }

            $error = 'Usuario o contraseña incorrectos.';
        } catch (mysqli_sql_exception $exception) {
            error_log('Road Fighter login failed: ' . $exception->getMessage());
            $error = 'No se pudo iniciar sesión. Revisa la configuración de la base de datos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Road Fighter</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <main id="gamePageContainer">
        <h2>Road Fighter</h2>
        <?php if ($error !== ''): ?>
            <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form method="post" action="login.php">
            <label for="username">Usuario:</label>
            <input type="text" id="username" name="username" maxlength="50" required>
            <br>
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>
            <br>
            <button type="submit">Entrar</button>
        </form>
        <p>¿No tienes cuenta? <a href="register.php">Regístrate</a></p>
    </main>
</body>
</html>
