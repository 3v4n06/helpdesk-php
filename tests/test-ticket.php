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



echo "=== Activite 3 ===";

$t3 = new Ticket(3, "Probleme imprimante", "normale", "ouvert");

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