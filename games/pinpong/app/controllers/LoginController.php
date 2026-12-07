<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/login.php');
    exit;
}

$username = trim((string) ($_POST['nombre_usuario'] ?? ''));
$password = (string) ($_POST['contrasena'] ?? '');

if ($username === '' || $password === '') {
    header('Location: ../views/login.php?error=' . rawurlencode('Completa todos los campos'));
    exit;
}

try {
    $stmt = $conn->prepare(
        'SELECT id, nombre, contrasena FROM usuarios WHERE nombre_usuario = ? LIMIT 1'
    );
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $conn->close();

    if (!$user || !password_verify($password, $user['contrasena'])) {
        header('Location: ../views/login.php?error=' . rawurlencode('Usuario o contraseña incorrectos'));
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['usuario_id'] = (int) $user['id'];
    $_SESSION['usuario_nombre'] = $user['nombre'];

    header('Location: ../views/lobby.php');
    exit;
} catch (mysqli_sql_exception $exception) {
    error_log('Ping Pong login failed: ' . $exception->getMessage());
    header('Location: ../views/login.php?error=' . rawurlencode('No se pudo iniciar sesión'));
    exit;
}
