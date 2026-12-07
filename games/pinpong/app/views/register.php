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
    <title>Registro - Ping Pong Retro</title>
    <link rel="stylesheet" href="../../public/css/register.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="register-container">
        <h1 class="register-title">CREAR CUENTA</h1>

        <form action="../controllers/RegisterController.php" method="POST">
            <div class="input-group">
                <input type="text" name="nombre" class="register-input" placeholder="Nombre" maxlength="50" required>
            </div>
            <div class="input-group">
                <input type="text" name="nombre_usuario" class="register-input" placeholder="Nombre de Usuario" maxlength="50" autocomplete="username" required>
            </div>
            <div class="input-group">
                <input type="password" name="contrasena" class="register-input" placeholder="Contraseña" minlength="8" maxlength="72" autocomplete="new-password" required>
            </div>
            <button type="submit" class="btn-register">Registrarse</button>
        </form>

        <div class="footer-links">
            <a href="login.php">¿Ya tienes cuenta? Iniciar sesión</a>
        </div>
    </div>

    <script>
        const errorMsg = <?= json_encode($error, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        if (errorMsg) {
            Swal.fire({
                icon: 'error',
                title: 'Error en el registro',
                text: errorMsg,
                confirmButtonColor: '#d33'
            });
        }
    </script>
</body>
</html>
