<?php
declare(strict_types=1);

session_start();
if (!isset($_SESSION['usuario_nombre'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lobby - Ping Pong Retro</title>
    <link rel="stylesheet" href="../../public/css/lobby.css">
</head>
<body>
    <header class="lobby-header">
        <h1 class="lobby-title">PING PONG RETRO</h1>
        <h2 class="username-display">Jugador: <?= htmlspecialchars((string) $_SESSION['usuario_nombre'], ENT_QUOTES, 'UTF-8') ?></h2>
    </header>

    <main class="lobby-content">
        <a href="game.php" class="btn-lobby">Jugar</a>
        <a href="profile.php" class="btn-lobby">Perfil</a>
        <a href="../controllers/logout.php" class="btn-lobby logout-btn">Cerrar Sesión</a>
    </main>
</body>
</html>
