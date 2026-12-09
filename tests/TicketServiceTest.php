<?php

require_once __DIR__ . '/../src/Entities/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';
require_once __DIR__ . '/../src/Services/TicketService.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

function check(string $label, bool $result): void
{
    if ($result) {
        echo "[OK]     " . $label;
    } else {
        echo "[ERREUR] " . $label;
    }
}

echo "=== Tests du service metier (activite 3) ===";

$user = new Client(1, "Evan Pulice", "evan@example.com");
$ticketService = new TicketService(new InMemoryTicketRepository());


$ticket = $ticketService->createTicket("Ordinateur en panne", "Le poste ne demarre plus.", $user);
check("Le ticket est cree avec le statut ouvert", $ticket->getStatus() === "ouvert");


check("Le ticket est enregistre", $ticketService->getTicket($ticket->getId()) === $ticket);


try {
    $ticketService->createTicket("   ", "Description", $user);
    check("Un titre vide est refuse", false);
} catch (InvalidArgumentException $exception) {
    check("Un titre vide est refuse (" . $exception->getMessage() . ")", true);
}


$ticketService->closeTicket($ticket->getId());
check("Le statut devient ferme", $ticketService->getTicket($ticket->getId())->getStatus() === "ferme");


try {
    $ticketService->closeTicket($ticket->getId());
    check("Une deuxieme fermeture est refusee", false);
} catch (RuntimeException $exception) {
    check("Une deuxieme fermeture est refusee (" . $exception->getMessage() . ")", true);
}


try {
    $ticketService->getTicket(999);
    check("Un ticket inexistant est signale", false);
} catch (RuntimeException $exception) {
    check("Un ticket inexistant est signale (" . $exception->getMessage() . ")", true);
}