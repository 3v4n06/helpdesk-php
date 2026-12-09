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

function check(string $label, bool $result): void
{
    if ($result) {
        echo "[OK]     " . $label;
    } else {
        echo "[ERREUR] " . $label;
    }
}

echo "=== Tests du controleur (activite 4) ===";

$user = new Client(1, "Evan Pulice", "evan@example.com");
$controller = new TicketController(new TicketService(new InMemoryTicketRepository()));

$result = $controller->create("Ordinateur en panne", "Le poste ne demarre plus.", $user);
check("Creation d'un ticket depuis le controleur", $result["success"] === true);
$controller->create("Imprimante bloquee", "Bourrage papier.", $user);

check("index() retourne les 2 tickets", count($controller->index()) === 2);

$result = $controller->show(1);
check("show(1) reussit", $result["success"] === true);
check("show(1) retourne le ticket 1", $result["ticket"]->getId() === 1);

$result = $controller->show(99);
check("show(99) signale une erreur", $result["success"] === false);

$result = $controller->close(1);
check("close(1) reussit", $result["success"] === true);
check("Le ticket 1 est ferme", $result["ticket"]->getStatus() === "ferme");

$result = $controller->close(1);
check("Une deuxieme fermeture est refusee", $result["success"] === false);

$result = $controller->create("", "Description", $user);
check("Un titre vide est refuse", $result["success"] === false);