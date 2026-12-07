<?php
declare(strict_types=1);

session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmation = (string) ($_POST['password_confirmation'] ?? '');

    if ($username === '' || $password === '' || $confirmation === '') {
        $error = 'Completa todos los campos.';
    } elseif (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
        $error = 'El usuario debe tener entre 3 y 50 caracteres.';
    } elseif (strlen($password) < 8 || strlen($password) > 72) {
        $error = 'La contraseña debe tener entre 8 y 72 caracteres.';
    } elseif ($password !== $confirmation) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        require_once __DIR__ . '/db.php';

        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $stmt->bind_param('ss', $username, $hash);
            $stmt->execute();

            $userId = $stmt->insert_id;
            $stmt->close();
            $conn->close();

            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $userId;
            $_SESSION['username'] = $username;
            header('Location: game.php');
            exit;
        } catch (mysqli_sql_exception $exception) {
            error_log('Road Fighter registration failed: ' . $exception->getMessage());
            $error = $exception->getCode() === 1062
                ? 'Ese nombre de usuario ya está registrado.'
                : 'No se pudo crear la cuenta. Revisa la base de datos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Road Fighter</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <main id="gamePageContainer">
        <h2>Crear cuenta - Road Fighter</h2>
        <?php if ($error !== ''): ?>
            <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form method="post" action="register.php">
            <label for="username">Usuario:</label>
            <input type="text" id="username" name="username" minlength="3" maxlength="50" required>
            <br>
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" minlength="8" maxlength="72" required>
            <br>
            <label for="password_confirmation">Confirmar contraseña:</label>
            <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" maxlength="72" required>
            <br>
            <button type="submit">Registrarse</button>
        </form>
        <p>¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a></p>
    </main>
</body>
</html>
