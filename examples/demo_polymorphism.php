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

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage();
}

$user = new Client(1, "Evan Pulice", "evan@example.com");
$ticket = new Ticket(12, "Connexion impossible", "Mot de passe refuse.", "normale", "ouvert", $user->getId());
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