<?php

require_once __DIR__ . '/src/Entities/NotifiableInterface.php';
require_once __DIR__ . '/src/Entities/User.php';
require_once __DIR__ . '/src/Entities/Client.php';
require_once __DIR__ . '/src/Entities/Technician.php';
require_once __DIR__ . '/src/Entities/Ticket.php';
require_once __DIR__ . '/src/Entities/Comment.php';

use App\Entities\Client;
use App\Entities\Ticket;

$user = new Client(1, "Evan Pulice", "evan@example.com");

$ticket1 = new Ticket(1, "Ordinateur ne demarre plus", "Le PC du poste 12 ne s'allume plus.", "high", "open", $user->getId());
$ticket2 = new Ticket(2, "Probleme de connexion Wi-Fi", "Le Wi-Fi est instable.", "normal", "open", $user->getId());
$ticket3 = new Ticket(3, "Acces a la messagerie impossible", "Impossible de se connecter à la messagerie.", "urgent", "open", $user->getId());

$ticket1->display();
$ticket2->display();
$ticket3->display();
