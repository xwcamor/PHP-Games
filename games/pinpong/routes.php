<?php
declare(strict_types=1);

$request = trim((string) ($_GET['request'] ?? ''), '/');

if ($request === '') {
    $requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $basePath = rtrim($scriptDirectory, '/');

    if ($basePath !== '' && str_starts_with($requestUri, $basePath)) {
        $requestUri = substr($requestUri, strlen($basePath));
    }

    $request = trim($requestUri, '/');
}

switch ($request) {
    case '':
    case 'login':
        require __DIR__ . '/app/views/login.php';
        break;

    case 'register':
        require __DIR__ . '/app/views/register.php';
        break;

    case 'lobby':
        require __DIR__ . '/app/views/lobby.php';
        break;

    case 'profile':
    case 'perfil':
        require __DIR__ . '/app/views/profile.php';
        break;

    case 'game':
        require __DIR__ . '/app/views/game.php';
        break;

    case 'logout':
        require __DIR__ . '/app/controllers/logout.php';
        break;

    default:
        http_response_code(404);
        echo 'Page not found';
        break;
}
