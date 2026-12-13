<?php

require_once __DIR__ . '/../src/Entities/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Entities/Comment.php';

use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\Ticket;
use App\Entities\Comment;

function check(string $label, bool $result): void
{
    if ($result) {
        echo "[OK]     " . $label . PHP_EOL;
    } else {
        echo "[ERREUR] " . $label . PHP_EOL;
    }
}

echo "=== Tests des relations du ticket (activite 1) ===";

$user = new Client(1, "Evan Pulice", "evan@example.com");
$technician = new Technician(2, "Stephen Curry", "stephen@example.com", "IT Support");
$ticket = new Ticket(1, "Wi-Fi coupe", "Le Wi-Fi se coupe souvent.", "normal", "open", $user->getId());

check("Le createur est l'utilisateur attendu", $ticket->getUserId() === $user->getId());

check("Sans affectation, le technicien vaut null", $ticket->getAssignedTechnician() === null);

$ticket->assignTo($technician);
check("Le technicien affecte est celui selectionne", $ticket->getAssignedTechnician() === $technician);

$comment1 = new Comment(1, $technician, "Je regarde le probleme.", $ticket);
$comment2 = new Comment(2, $user, "Merci !", $ticket);
$ticket->addComment($comment1);
$ticket->addComment($comment2);

check("Le ticket contient 2 commentaires", count($ticket->getComments()) === 2);

$comments = $ticket->getComments();
check("Le 1er commentaire est celui ajoute en premier", $comments[0] === $comment1);
check("Le 2e commentaire est celui ajoute en second", $comments[1] === $comment2);