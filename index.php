<?php

require_once __DIR__ . '/src/Ticket.php';

echo "Bienvenue dans le projet Helpdesk !";

$ticket1 = new Ticket(1, "Ordinateur ne demarre plus", "haute", "ouvert");
$ticket2 = new Ticket(2, "Probleme de connexion Wi-Fi", "normale", "ouvert");
$ticket3 = new Ticket(3, "Acces a la messagerie impossible", "critique", "ouvert");

echo "===== Etat initial =====";
$ticket1->display();
$ticket2->display();
$ticket3->display();

$ticket2->changePriority("haute");                     
$ticket1->changeTitle("PC du poste 12 hors service");  
$ticket3->close();                                     

echo "===== Etat final =====";
$ticket1->display();
$ticket2->display();
$ticket3->display();
