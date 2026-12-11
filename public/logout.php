<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\AuthController;
use App\Repositories\UserRepository;
use App\Services\AuthService;

session_start();

try {
    $controller = new AuthController(new AuthService(new UserRepository()));

    $controller->logout();
} catch (Throwable $exception) {
    // Meme si la base est indisponible, la session est fermee
    error_log((string) $exception);

    $_SESSION = [];
    session_destroy();
}

header('Location: /login.php');
exit;