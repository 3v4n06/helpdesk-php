<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\Database;

$pdo = Database::getConnection();


$password = 'MotDePasseTest123!';
$hash = password_hash($password, PASSWORD_DEFAULT);

$users = [
    ['Evan', 'Pulice', 'evan@example.com', 'user'],
    ['Steph', 'Curry', 'steph@example.com', 'user'],
    ['Lebron', 'James', 'lebron@example.com', 'technician'],
    ['Kevin', 'Durant', 'kevin@example.com', 'admin']
];

$insertUser = $pdo->prepare("
    INSERT INTO users (firstname, lastname, email, password, role)
    VALUES (:firstname, :lastname, :email, :password, :role)
");

$findUser = $pdo->prepare("SELECT id FROM users WHERE email = :email");

foreach ($users as $user) {
    $findUser->execute(['email' => $user[2]]);

    if ($findUser->fetch()) {
        echo 'Deja present : ' . $user[2] . PHP_EOL;
        continue;
    }

    $insertUser->execute([
        'firstname' => $user[0],
        'lastname' => $user[1],
        'email' => $user[2],
        'password' => $hash,
        'role' => $user[3]
    ]);

    echo 'Utilisateur cree : ' . $user[2] . ' (' . $user[3] . ')' . PHP_EOL;
}

$count = (int) $pdo->query("SELECT COUNT(*) FROM tickets")->fetchColumn();

if ($count === 0) {
    $tickets = [
        ['Ordinateur ne demarre plus', 'Le PC du poste 12 ne s\'allume plus.', 'high', 'evan@example.com'],
        ['Probleme de connexion Wi-Fi', 'Le Wi-Fi se coupe plusieurs fois par jour.', 'normal', 'evan@example.com'],
        ['Imprimante hors service', 'L\'imprimante du 2e etage affiche une erreur.', 'low', 'steph@example.com']
    ];

    $insertTicket = $pdo->prepare("
        INSERT INTO tickets (title, description, priority, status, user_id)
        VALUES (:title, :description, :priority, 'open', :user_id)
    ");

    foreach ($tickets as $ticket) {
        $findUser->execute(['email' => $ticket[3]]);
        $owner = $findUser->fetch();

        $insertTicket->execute([
            'title' => $ticket[0],
            'description' => $ticket[1],
            'priority' => $ticket[2],
            'user_id' => $owner['id']
        ]);

        echo 'Ticket cree : ' . $ticket[0] . PHP_EOL;
    }
}

echo 'Mot de passe des comptes de test : ' . $password . PHP_EOL;