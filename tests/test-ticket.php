<?php

require_once __DIR__ . '/../src/Ticket.php';



echo "=== Activite 2 ===";

$ticket1 = new Ticket(1, "Ordinateur ne demarre plus", "haute", "ouvert");
$ticket2 = new Ticket(2, "Impossible d'acceder a la messagerie", "normale", "ouvert");

echo $ticket1->getTitle();
echo $ticket2->getTitle();


$ticket2->changeTitle("Messagerie bloquee");
echo $ticket1->getTitle();
echo $ticket2->getTitle();
