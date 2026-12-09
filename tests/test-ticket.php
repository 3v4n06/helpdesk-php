<?php

require_once __DIR__ . '/../src/Entities/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Entities/Comment.php';

use App\Entities\Client;
use App\Entities\Ticket;

$user = new Client(1, "Evan Pulice", "evan@example.com");


echo "=== Activite 2 ===";

$ticket1 = new Ticket(1, "Ordinateur ne demarre plus", "Le PC du poste 12 ne s'allume plus.", "haute", "ouvert", $user);
$ticket2 = new Ticket(2, "Impossible d'acceder a la messagerie", "Impossible de se connecter à la messagerie.", "normale", "ouvert", $user);

echo $ticket1->getTitle();
echo $ticket2->getTitle();


$ticket2->changeTitle("Messagerie bloquee");
echo $ticket1->getTitle();
echo $ticket2->getTitle();



echo "=== Activite 3 ===";

$t3 = new Ticket(3, "Probleme imprimante", "L'imprimante ne fonctionne plus.", "normale", "ouvert", $user);

echo "--- Avant ---";
$t3->display();

$t3->changeTitle("Imprimante hors service");
$t3->changePriority("haute");
$t3->close();

echo "--- Apres ---";
$t3->display();



echo "=== Activite 4 ===";

echo $t3->getTitle();                 

$t3->changeTitle("Imprimante reparee");         
echo $t3->getTitle();

$t3->changePriority("critique");               
echo $t3->getPriority();

$t3->changeStatus("en_cours");                  
echo $t3->getStatus();

