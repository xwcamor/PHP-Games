<?php
declare(strict_types=1);

session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$userId = (int) $_SESSION['usuario_id'];
$stmt = $conn->prepare(
    'SELECT nombre, avatar, victorias, derrotas, partidas_jugadas FROM usuarios WHERE id = ?'
);
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!$user) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

$avatarPath = (string) ($user['avatar'] ?? '');
if ($avatarPath === '') {
    $avatarPath = '../../public/images/default_avatar.png';
} elseif (str_starts_with($avatarPath, '/pingpong_game/')) {
    // Convert avatar URLs stored by the original standalone repository.
    $avatarPath = '../../' . substr($avatarPath, strlen('/pingpong_game/'));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de <?= htmlspecialchars((string) $user['nombre'], ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../../public/css/profile.css">
</head>
<body>
    <div class="profile-container">
        <h1 class="profile-title">Perfil de <?= htmlspecialchars((string) $user['nombre'], ENT_QUOTES, 'UTF-8') ?></h1>

        <div class="avatar-container">
            <img src="<?= htmlspecialchars($avatarPath, ENT_QUOTES, 'UTF-8') ?>" alt="Avatar de <?= htmlspecialchars((string) $user['nombre'], ENT_QUOTES, 'UTF-8') ?>" class="avatar">
            <form action="../controllers/update_avatar.php" method="POST" enctype="multipart/form-data">
                <label for="avatarUpload" class="btn-upload">Cambiar Avatar</label>
                <input type="file" id="avatarUpload" name="avatar" accept="image/jpeg,image/png" required>
                <button type="submit" class="btn-save">Guardar Cambios</button>
            </form>
        </div>

        <div class="stats-container">
            <h2>Estadísticas</h2>
            <p>🏆 <strong>Victorias:</strong> <?= (int) $user['victorias'] ?></p>
            <p>🔴 <strong>Derrotas:</strong> <?= (int) $user['derrotas'] ?></p>
            <p>🎮 <strong>Partidas Jugadas:</strong> <?= (int) $user['partidas_jugadas'] ?></p>
        </div>

        <a href="lobby.php" class="btn-lobby">Volver al Lobby</a>
    </div>
</body>
</html>
