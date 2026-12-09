<?php

require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';

use App\Entities\Client;
use App\Entities\Technician;

$client = new Client(1, "Evan Pulice", "evan@example.com");
$technician = new Technician(2, "Anthony Edwards", "anthony@example.com", "Reseau");

echo "--- Client ---";
echo "Id : " . $client->getId();
echo "Nom : " . $client->getName();
echo "Email : " . $client->getEmail();
echo "Nom affiche : " . $client->getDisplayName();
echo "Role : " . $client->getRole();
echo "--- Technicien ---";
echo "Id : " . $technician->getId();
echo "Nom : " . $technician->getName();
echo "Email : " . $technician->getEmail();
echo "Nom affiche : " . $technician->getDisplayName();
echo "Role : " . $technician->getRole();
echo "Specialite : " . $technician->getSpeciality();