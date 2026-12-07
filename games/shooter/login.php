<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login_from.php');
    exit;
}

$username = trim((string) ($_POST['usuario'] ?? ''));
$password = (string) ($_POST['clave'] ?? '');

if ($username === '' || $password === '') {
    header('Location: login_from.php?error=empty_fields');
    exit;
}

try {
    $stmt = $conn->prepare('SELECT id, username, password FROM usuarios WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->bind_result($userId, $dbUsername, $passwordHash);

    $authenticated = false;
    if ($stmt->fetch()) {
        $authenticated = password_verify($password, $passwordHash);
    }
    $stmt->close();

    if (!$authenticated) {
        $conn->close();
        header('Location: login_from.php?error=incorrect_credentials');
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $userId;
    $_SESSION['username'] = $dbUsername;
    $_SESSION['loggedin'] = true;

    $conn->close();
    header('Location: index.php');
    exit;
} catch (mysqli_sql_exception $exception) {
    error_log('Shooter login failed: ' . $exception->getMessage());
    header('Location: login_from.php?error=db_error');
    exit;
}
