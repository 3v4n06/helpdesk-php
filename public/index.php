<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../includes/require_login.php';
require_once __DIR__ . '/../includes/csrf.php';

use App\Controllers\TicketController;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;


if ($_SERVER['REQUEST_METHOD'] !== 'GET' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Methode non autorisee.');
}

try {
    $controller = new TicketController(
        new TicketService(new TicketRepository(), new UserRepository())
    );

    $user = $_SESSION['user'];
    $userId = (int) $user['id'];

    $pageTitle = 'Tickets';
    $error = null;
    $errors = [];

    // Valeurs du formulaire, reaffichees si la creation echoue
    $old = ['title' => '', 'description' => '', 'priority' => 'normal'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        checkCsrf();

        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $priority = $_POST['priority'] ?? '';

        if (!is_string($title) || !is_string($description) || !is_string($priority)) {
            $error = 'Donnees du formulaire invalides.';
        } else {
            $old = ['title' => $title, 'description' => $description, 'priority' => $priority];

            $result = $controller->create($title, $description, $priority, $userId);

            if ($result['success']) {
                header('Location: /index.php?created=1');
                exit;
            }

            $error = $result['error'];
            $errors = $result['errors'] ?? [];
        }
    }

    $tickets = $controller->index($user);

    require __DIR__ . '/../templates/tickets/index.php';
} catch (Throwable $exception) {
    // Le detail technique va dans les logs, l'utilisateur voit une page d'erreur simple
    error_log((string) $exception);

    http_response_code(500);
    require __DIR__ . '/../templates/errors/500.php';
}