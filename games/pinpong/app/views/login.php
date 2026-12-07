<?php
declare(strict_types=1);

session_start();
$error = (string) ($_GET['error'] ?? '');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ping Pong - Retro Game</title>
    <link rel="stylesheet" href="../../public/css/login.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="login-container">
        <h1 class="login-title">PING PONG RETRO</h1>

        <form action="../controllers/LoginController.php" method="POST">
            <div class="input-group">
                <input type="text" name="nombre_usuario" class="login-input" placeholder="Usuario" autocomplete="username" required>
            </div>
            <div class="input-group">
                <input type="password" name="contrasena" class="login-input" placeholder="Contraseña" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn-login">Iniciar Sesión</button>
        </form>

        <div class="footer-links">
            <a href="register.php">¿No tienes cuenta? Registrarse</a>
        </div>
    </div>

    <script>
        const errorMsg = <?= json_encode($error, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        if (errorMsg) {
            Swal.fire({
                icon: 'error',
                title: 'Error de inicio de sesión',
                text: errorMsg,
                confirmButtonColor: '#d33'
            });
        }
    </script>
</body>
</html>
