<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\TicketController;
use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$repository = new InMemoryTicketRepository();

$ticketService = new TicketService($repository);

$controller = new TicketController($ticketService);


$user = new Client(1, "Evan Pulice", "evan@example.com");

$result = $controller->create("Ecran noir au demarrage", "Le poste reste sur un ecran noir.", $user);
$firstTicketId = $result["ticket"]->getId();

$controller->create("Probleme de messagerie", "Impossible d'envoyer des e-mails.", $user);

echo "=== Liste des tickets ===";
foreach ($controller->index() as $ticket) {
    echo "  #" . $ticket->getId() . " " . $ticket->getTitle() . " (" . $ticket->getStatus() . ")";
}

$result = $controller->show($firstTicketId);
echo "=== Detail du premier ticket ===";
echo "  Titre : " . $result["ticket"]->getTitle();
echo "  Statut : " . $result["ticket"]->getStatus();

$controller->close($firstTicketId);

echo "=== Liste apres fermeture ===";
foreach ($controller->index() as $ticket) {
    echo "  #" . $ticket->getId() . " " . $ticket->getTitle() . " (" . $ticket->getStatus() . ")";
}

$result = $controller->show($firstTicketId);
if ($result["ticket"]->getStatus() === "ferme") {
    echo "Verification : le premier ticket est bien ferme.";
}

$result = $controller->close($firstTicketId);

if ($result["success"] === false) {
    echo "Deuxieme fermeture refusee : " . $result["error"];
}