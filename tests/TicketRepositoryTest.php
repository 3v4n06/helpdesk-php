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

function check(string $label, bool $result): void
{
    if ($result) {
        echo "[OK]     " . $label . PHP_EOL;
    } else {
        echo "[ERREUR] " . $label . PHP_EOL;
    }
}

echo "=== Tests du repository en memoire (activite 2) ===";

$user = new Client(1, "Evan Pulice", "evan@example.com");
$repository = new InMemoryTicketRepository();


$ticket1 = new Ticket(1, "Ordinateur ne demarre plus", "Ecran noir.", "high", "open", $user->getId());
$repository->save($ticket1);


check("Le premier ticket est present", $repository->findById(1) === $ticket1);


$repository->save(new Ticket(2, "Probleme de connexion reseau", "Pas d'acces internet.", "normal", "open", $user->getId()));
$repository->save(new Ticket(3, "Installation d'un logiciel", "Installer la suite bureautique.", "low", "in_progress", $user->getId()));


check("findAll() retourne 3 tickets", count($repository->findAll()) === 3);


check("findById(99) retourne null", $repository->findById(99) === null);


check("delete(2) retourne true", $repository->delete(2) === true);


check("Le ticket 2 n'est plus retrouve", $repository->findById(2) === null);
check("La liste ne contient plus que 2 tickets", count($repository->findAll()) === 2);


check("delete(99) retourne false", $repository->delete(99) === false);