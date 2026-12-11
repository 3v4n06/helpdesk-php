<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\AuthController;
use App\Repositories\UserRepository;
use App\Services\AuthService;

session_start();


if (isset($_SESSION['user'])) {
    header('Location: /index.php');
    exit;
}

$controller = new AuthController(new AuthService(new UserRepository()));

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success = $controller->login(
        $_POST['email'] ?? '',
        $_POST['password'] ?? ''
    );

    if ($success) {
        header('Location: /index.php');
        exit;
    }


    $error = 'E-mail ou mot de passe incorrect.';
}

require __DIR__ . '/../templates/auth/login.php';