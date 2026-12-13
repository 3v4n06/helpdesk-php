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

try {
    $controller = new AuthController(new AuthService(new UserRepository()));

    $pageTitle = 'Connexion';
    $error = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // Les donnees recues doivent etre du texte avant d'etre transmises au controleur
        $success = is_string($email)
            && is_string($password)
            && $controller->login($email, $password);

        if ($success) {
            header('Location: /index.php');
            exit;
        }


        $error = 'E-mail ou mot de passe incorrect.';
    }

    require __DIR__ . '/../templates/auth/login.php';
} catch (Throwable $exception) {
    // Le detail technique va dans les logs, l'utilisateur voit une page d'erreur simple
    error_log((string) $exception);

    http_response_code(500);
    require __DIR__ . '/../templates/errors/500.php';
}