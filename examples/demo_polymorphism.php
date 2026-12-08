<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Entity/Comment.php';

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage();
}

$user = new Client(1, "Evan Pulice", "evan@example.com");
$ticket = new Ticket(12, "Connexion impossible", "Mot de passe refuse.", "normale", "ouvert", $user);
$comment = new Comment(1, $user, "Le probleme est toujours present.", $ticket);

displayNotification($ticket);
displayNotification($comment);

$items = [
    $ticket,
    $comment
];

foreach ($items as $item) {
    displayNotification($item);
}