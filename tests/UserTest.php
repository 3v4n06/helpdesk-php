<?php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';

function check(string $label, bool $result): void
{
    if ($result) {
        echo "[OK]     " . $label;
    } else {
        echo "[ERREUR] " . $label;
    }
}

echo "=== Tests de l'heritage (activite 2) ===";

try {
    $user = new User(0, "Test", "test@example.com");
    check("Impossible d'instancier User", false);
} catch (Error $exception) {
    check("Impossible d'instancier User", true);
}

$client = new Client(1, "Lebron James", "lebron@example.com");
$technician = new Technician(2, "Kevin Durant", "kevin@example.com", "Reseau");

check("Le client a un nom", $client->getName() === "Lebron James");
check("Le client a un e-mail", $client->getEmail() === "lebron@example.com");

check("Le technicien a un nom", $technician->getName() === "Kevin Durant");
check("Le technicien a un e-mail", $technician->getEmail() === "kevin@example.com");

check("Le role du client est Client", $client->getRole() === "Client");

check("Le role du technicien est Technicien", $technician->getRole() === "Technicien");

check("La specialite du technicien est Reseau", $technician->getSpeciality() === "Reseau");

check("Le client est un User", $client instanceof User);
check("Le technicien est un User", $technician instanceof User);