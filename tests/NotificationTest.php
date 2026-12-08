<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Entity/Comment.php';

function check(string $label, bool $result): void
{
    if ($result) {
        echo "[OK]     " . $label;
    } else {
        echo "[ERREUR] " . $label;
    }
}

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage();
}

echo "=== Tests de l'interface et du polymorphisme (activite 3) ===";

$user = new Client(1, "Evan Pulice", "evan@example.com");
$ticket = new Ticket(12, "Connexion impossible", "Mot de passe refuse.", "normale", "ouvert", $user);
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