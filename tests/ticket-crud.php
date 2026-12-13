<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\Database;
use App\Entities\Ticket;
use App\Repositories\TicketRepository;

function check(string $label, bool $result): void
{
    if ($result) {
        echo "[OK]     " . $label . PHP_EOL;
    } else {
        echo "[ERREUR] " . $label . PHP_EOL;
    }
}

echo "=== Tests du TicketRepository (UC-04.3) ===";


$statement = Database::getConnection()->prepare("SELECT id FROM users WHERE email = :email");
$statement->execute(['email' => 'evan@example.com']);
$user = $statement->fetch();

check("L'utilisateur de test existe", $user !== false);

$userId = (int) $user['id'];
$repository = new TicketRepository();


$ticket = new Ticket(null, "Test CRUD", "Ticket cree par le test CRUD.", "normal", "open", $userId);
$id = $repository->create($ticket);

check("create() retourne un identifiant (" . $id . ")", $id > 0);


$row = $repository->findById($id);

check("findById() retrouve le ticket", $row !== null);
check("Le titre enregistre est correct", $row['title'] === "Test CRUD");
check("Le ticket appartient a l'utilisateur", (int) $row['user_id'] === $userId);
check("findAll() contient des tickets", count($repository->findAll()) > 0);
$found = false;
foreach ($repository->findByUserId($userId) as $userTicket) {
    if ((int) $userTicket['id'] === $id) {
        $found = true;
    }
}
check("findByUserId() contient le nouveau ticket", $found);


$modified = new Ticket($id, "Test CRUD modifie", $row['description'], "urgent", $row['status'], $userId);

check("update() s'execute", $repository->update($modified) === true);


$row = $repository->findById($id);

check("Le nouveau titre est enregistre", $row['title'] === "Test CRUD modifie");
check("La nouvelle priorite est enregistree", $row['priority'] === "urgent");


check("delete() retourne true", $repository->delete($id) === true);


check("Le ticket n'est plus retrouve", $repository->findById($id) === null);
check("Supprimer a nouveau retourne false", $repository->delete($id) === false);


check("findById(999999) retourne null", $repository->findById(999999) === null);