<?php

require_once __DIR__ . '/../src/Entities/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\InMemoryTicketRepository;

$user = new Client(1, "Evan Pulice", "evan@example.com");
$repository = new InMemoryTicketRepository();

$repository->save(new Ticket(1, "Ordinateur ne demarre plus", "Ecran noir.", "high", "open", $user->getId()));
$repository->save(new Ticket(2, "Probleme de connexion reseau", "Pas d'acces internet.", "normal", "open", $user->getId()));
$repository->save(new Ticket(3, "Installation d'un logiciel", "Installer la suite bureautique.", "low", "in_progress", $user->getId()));


foreach ($repository->findAll() as $ticket) {
    echo $ticket->getId() . " | " . $ticket->getTitle() . " | " . $ticket->getStatus();
}


echo $repository->findById(2)->getTitle();


$repository->delete(2);
foreach ($repository->findAll() as $ticket) {
    echo $ticket->getId() . " | " . $ticket->getTitle() . " | " . $ticket->getStatus();
}