<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registro_from.php');
    exit;
}

$username = trim((string) ($_POST['usuario'] ?? ''));
$password = (string) ($_POST['clave'] ?? '');
$confirmPassword = (string) ($_POST['confirmar_clave'] ?? '');

if ($username === '' || $password === '' || $confirmPassword === '') {
    header('Location: registro_from.php?error=empty_fields');
    exit;
}

if (!preg_match('/^[A-Za-z0-9]{3,20}$/', $username)) {
    header('Location: registro_from.php?error=invalid_username');
    exit;
}

if (strlen($password) < 6 || strlen($password) > 72) {
    header('Location: registro_from.php?error=invalid_password');
    exit;
}

if ($password !== $confirmPassword) {
    header('Location: registro_from.php?error=password_mismatch');
    exit;
}

try {
    $stmt = $conn->prepare('SELECT id FROM usuarios WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();
        header('Location: registro_from.php?error=username_taken');
        exit;
    }
    $stmt->close();

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare('INSERT INTO usuarios (username, password) VALUES (?, ?)');
    $stmt->bind_param('ss', $username, $passwordHash);
    $stmt->execute();

    session_regenerate_id(true);
    $_SESSION['user_id'] = $stmt->insert_id;
    $_SESSION['username'] = $username;
    $_SESSION['loggedin'] = true;

    $stmt->close();
    $conn->close();

    header('Location: index.php');
    exit;
} catch (mysqli_sql_exception $exception) {
    error_log('Shooter registration failed: ' . $exception->getMessage());
    header('Location: registro_from.php?error=db_error');
    exit;
}
