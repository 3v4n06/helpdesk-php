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

$user = new Client(1, "Evan Pulice", "evan@example.com");
$ticketService = new TicketService(new InMemoryTicketRepository());

$ticket = $ticketService->createTicket(
    "Ordinateur en panne",
    "Le poste ne demarre plus.",
    $user
);
echo "Ticket cree : #" . $ticket->getId() . " " . $ticket->getTitle() . " (" . $ticket->getStatus() . ")";

$ticketService->closeTicket($ticket->getId());
echo "Apres fermeture : " . $ticketService->getTicket($ticket->getId())->getStatus();