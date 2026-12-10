<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\Database;

try {
    $pdo = Database::getConnection();

    echo 'Connexion MySQL reussie';

    $secondPdo = Database::getConnection();

    if ($pdo === $secondPdo) {
        echo 'Les deux appels reutilisent la meme connexion';
    } else {
        echo 'ERREUR : une nouvelle connexion a ete creee';
    }
} catch (RuntimeException $exception) {
    echo 'Erreur : ' . $exception->getMessage();
}