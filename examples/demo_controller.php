<?php

require_once __DIR__ . '/../src/Entities/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';
require_once __DIR__ . '/../src/Services/TicketService.php';
require_once __DIR__ . '/../src/Controllers/TicketController.php';

use App\Controllers\TicketController;
use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$user = new Client(1, "Evan Pulice", "evan@example.com");
$controller = new TicketController(new TicketService(new InMemoryTicketRepository()));

$controller->create("Ordinateur en panne", "Le poste ne demarre plus.", $user);
$controller->create("Imprimante bloquee", "Bourrage papier.", $user);

echo "--- Liste ---";
foreach ($controller->index() as $ticket) {
    echo "#" . $ticket->getId() . " " . $ticket->getTitle() . " (" . $ticket->getStatus() . ")";
}

$result = $controller->show(1);
echo "Detail du ticket 1 : " . $result["ticket"]->getTitle();

$result = $controller->close(1);
echo PHP_EOL . "Fermeture du ticket 1 : " . $result["ticket"]->getStatus();