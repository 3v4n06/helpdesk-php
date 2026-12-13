<?php

require_once __DIR__ . '/../src/Entities/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Entities/Comment.php';

use App\Entities\NotifiableInterface;
use App\Entities\Client;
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

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . PHP_EOL;
}

echo "=== Tests de l'interface et du polymorphisme (activite 3) ===";

$user = new Client(1, "Evan Pulice", "evan@example.com");
$ticket = new Ticket(12, "Connexion impossible", "Mot de passe refuse.", "normal", "open", $user->getId());
$comment = new Comment(1, $user, "Toujours bloque.", $ticket);

check("Ticket implemente NotifiableInterface", $ticket instanceof NotifiableInterface);

check("Comment implemente NotifiableInterface", $comment instanceof NotifiableInterface);

check("Le ticket retourne un message", $ticket->getNotificationMessage() !== "");
check("Le commentaire retourne un message", $comment->getNotificationMessage() !== "");

displayNotification($ticket);

displayNotification($comment);

$items = [$ticket, $comment];

foreach ($items as $item) {
    displayNotification($item);
}