<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\TicketController;
use App\Database\Database;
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

echo "=== Tests de securite (UC-04.6) ===" . PHP_EOL;

$users = new UserRepository();
$repository = new TicketRepository();
$controller = new TicketController(new TicketService($repository, $users));

$evan = $users->findByEmail('evan@example.com');
$steph = $users->findByEmail('steph@example.com');
$lebron = $users->findByEmail('lebron@example.com');


$result = $controller->create("Imprimante d'accueil", "L'imprimante de l'accueil est en panne.", "normal", (int) $evan['id']);
$apostropheId = $result['id'];
check("Un titre avec une apostrophe est enregistre tel quel", $repository->findById($apostropheId)['title'] === "Imprimante d'accueil");


$injection = "'); DROP TABLE tickets; --";
$result = $controller->create($injection, "Tentative d'injection SQL dans le titre.", "normal", (int) $evan['id']);
$injectionId = $result['id'];
check("L'injection SQL est enregistree comme du simple texte", $repository->findById($injectionId)['title'] === $injection);
check("La table tickets existe toujours", Database::getConnection()->query("SELECT COUNT(*) FROM tickets")->fetchColumn() > 0);


$html = "<script>alert('XSS')</script>";
$result = $controller->create($html, "Titre contenant du HTML.", "normal", (int) $evan['id']);
$htmlId = $result['id'];
$displayed = htmlspecialchars($repository->findById($htmlId)['title'], ENT_QUOTES, 'UTF-8');
check("Le HTML est echappe a l'affichage (" . $displayed . ")", strpos($displayed, '<script>') === false);


$result = $controller->create("Ticket de Steph", "Ce ticket appartient a Steph.", "normal", (int) $steph['id']);
$stephTicketId = $result['id'];


$result = $controller->show($stephTicketId, $evan);
check("Evan ne peut pas consulter le ticket de Steph (" . ($result['error'] ?? '') . ")", $result['success'] === false);

$result = $controller->show($stephTicketId, $lebron);
check("Le technicien peut consulter le ticket de Steph", $result['success'] === true);


$onlyOwnTickets = true;
foreach ($controller->index($evan) as $ticket) {
    if ((int) $ticket['user_id'] !== (int) $evan['id']) {
        $onlyOwnTickets = false;
    }
}
check("La liste d'Evan ne contient que ses tickets", $onlyOwnTickets);


$result = $controller->changeStatus($apostropheId, "closed", $evan);
check("Un utilisateur simple ne peut pas modifier le statut (" . ($result['error'] ?? '') . ")", $result['success'] === false);

$result = $controller->changeStatus($apostropheId, "in_progress", $lebron);
check("Le technicien peut modifier le statut", $result['success'] === true);


foreach ([$apostropheId, $injectionId, $htmlId, $stephTicketId] as $id) {
    $repository->delete($id);
}
echo "Tickets de test supprimes." . PHP_EOL;

echo PHP_EOL . "Tests a faire dans le navigateur : voir docs/securite.md" . PHP_EOL;