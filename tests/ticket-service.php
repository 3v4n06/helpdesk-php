<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\TicketController;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;

function check(string $label, bool $result): void
{
    if ($result) {
        echo "[OK]     " . $label . PHP_EOL;
    } else {
        echo "[ERREUR] " . $label . PHP_EOL;
    }
}

echo "=== Tests du service et du controleur (UC-04.4) ===" . PHP_EOL;

$repository = new TicketRepository();
$service = new TicketService($repository, new UserRepository());
$controller = new TicketController($service);


$userId = 1;
$technician = ['id' => 3, 'role' => 'technician'];


$result = $controller->create("Ecran noir", "Le poste reste sur un ecran noir.", "high", $userId);
check("Creation avec un titre valide", $result['success'] === true);


$ticket = $repository->findById($result['id']);
check("Le ticket est present en base", $ticket !== null);
check("Le nouveau ticket a le statut open", $ticket['status'] === 'open');


$result = $controller->create("   ", "Description suffisante.", "normal", $userId);
check("Un titre vide est refuse (" . ($result['error'] ?? '') . ")", $result['success'] === false);


$result = $controller->create(str_repeat("a", 181), "Description suffisante.", "normal", $userId);
check("Un titre de plus de 180 caracteres est refuse (" . ($result['error'] ?? '') . ")", $result['success'] === false);
$result = $controller->create("Titre", "Court", "normal", $userId);
check("Une description trop courte est refusee (" . ($result['error'] ?? '') . ")", $result['success'] === false);


$result = $controller->create("Titre", "Description suffisante.", "tres_haute", $userId);
check("Une priorite inconnue est refusee (" . ($result['error'] ?? '') . ")", $result['success'] === false);


$result = $controller->create("Titre", "Description suffisante.", "normal", 999999);
check("Un auteur inexistant est refuse (" . ($result['error'] ?? '') . ")", $result['success'] === false);


$result = $controller->changeStatus((int) $ticket['id'], "in_progress", $technician);
check("Le statut peut etre modifie", $result['success'] === true);
check("Le nouveau statut est enregistre", $repository->findById((int) $ticket['id'])['status'] === 'in_progress');

$result = $controller->changeStatus((int) $ticket['id'], "inconnu", $technician);
check("Un statut inconnu est refuse (" . ($result['error'] ?? '') . ")", $result['success'] === false);


$result = $controller->show(999999, $technician);
check("Un ticket inexistant est signale (" . ($result['error'] ?? '') . ")", $result['success'] === false);


$service->deleteTicket((int) $ticket['id']);
check("Le ticket de test est supprime", $repository->findById((int) $ticket['id']) === null);