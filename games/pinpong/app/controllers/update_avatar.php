<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../views/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['avatar'])) {
    header('Location: ../views/profile.php');
    exit;
}

$upload = $_FILES['avatar'];
if ($upload['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($upload['tmp_name']) || $upload['size'] > 500000) {
    header('Location: ../views/profile.php?error=' . rawurlencode('Archivo inválido o mayor a 500 KB'));
    exit;
}

$mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
$extensions = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
];

if (!isset($extensions[$mimeType])) {
    header('Location: ../views/profile.php?error=' . rawurlencode('Solo se permiten imágenes JPG o PNG'));
    exit;
}

$userId = (int) $_SESSION['usuario_id'];
$fileName = $userId . '.' . $extensions[$mimeType];
$avatarDirectory = dirname(__DIR__, 2) . '/public/avatars';

if (!is_dir($avatarDirectory) && !mkdir($avatarDirectory, 0755, true) && !is_dir($avatarDirectory)) {
    error_log('Ping Pong avatar directory could not be created: ' . $avatarDirectory);
    header('Location: ../views/profile.php?error=' . rawurlencode('No se pudo guardar el avatar'));
    exit;
}

$destination = $avatarDirectory . DIRECTORY_SEPARATOR . $fileName;
if (!move_uploaded_file($upload['tmp_name'], $destination)) {
    header('Location: ../views/profile.php?error=' . rawurlencode('No se pudo guardar el avatar'));
    exit;
}

$avatarUrl = '../../public/avatars/' . $fileName;

try {
    $stmt = $conn->prepare('UPDATE usuarios SET avatar = ? WHERE id = ?');
    $stmt->bind_param('si', $avatarUrl, $userId);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header('Location: ../views/profile.php?avatar=updated');
    exit;
} catch (mysqli_sql_exception $exception) {
    error_log('Ping Pong avatar update failed: ' . $exception->getMessage());
    header('Location: ../views/profile.php?error=' . rawurlencode('No se pudo actualizar el avatar'));
    exit;
}
