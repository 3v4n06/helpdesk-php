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
    $id = (int) ($_GET['id'] ?? 0);

    $pageTitle = 'Ticket #' . $id;
    $error = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        checkCsrf();

        $status = $_POST['status'] ?? '';

        if (!is_string($status)) {
            $error = 'Donnees du formulaire invalides.';
        } else {
            $result = $controller->changeStatus($id, $status, $user);

            if ($result['success']) {
                header('Location: /ticket.php?id=' . $id . '&updated=1');
                exit;
            }

            $error = $result['error'];
        }
    }

    $result = $controller->show($id, $user);

    if (!$result['success']) {
        http_response_code(404);
        $ticket = null;
        $error = $result['error'];
    } else {
        $ticket = $result['ticket'];
    }

    require __DIR__ . '/../templates/tickets/show.php';
} catch (Throwable $exception) {
    // Le detail technique va dans les logs, l'utilisateur voit une page d'erreur simple
    error_log((string) $exception);

    http_response_code(500);
    require __DIR__ . '/../templates/errors/500.php';
}