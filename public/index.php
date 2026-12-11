<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../includes/require_login.php';

use App\Controllers\TicketController;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;

$controller = new TicketController(
    new TicketService(new TicketRepository(), new UserRepository())
);

$user = $_SESSION['user'];
$userId = (int) $user['id'];

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $controller->create(
        $_POST['title'] ?? '',
        $_POST['description'] ?? '',
        $_POST['priority'] ?? '',
        $userId
    );

    if ($result['success']) {
        header('Location: /index.php?created=1');
        exit;
    }

    $error = $result['error'];
}

$tickets = $controller->index();

require __DIR__ . '/../templates/tickets/index.php';