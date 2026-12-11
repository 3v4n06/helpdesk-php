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


$user = new Client(1, "Evan Pulice", "evan@example.com");
$technician = new Technician(2, "Kevin Durant", "kevin@example.com", "Materiel informatique");


$ticket = new Ticket(1, "Ordinateur ne demarre plus", "Ecran noir au demarrage.", "high", "open", $user->getId());

echo "===== Ticket a sa creation =====";
$ticket->display();

$ticket->assignTo($technician);

$comment1 = new Comment(1, $technician, "Avez-vous essaye de debrancher le cable d'alimentation ?", $ticket);
$comment2 = new Comment(2, $user, "Oui, l'ecran reste noir.", $ticket);

$ticket->addComment($comment1);
$ticket->addComment($comment2);

echo "===== Ticket apres affectation et commentaires =====";
$ticket->display();