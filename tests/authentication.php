<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Repositories\UserRepository;
use App\Services\AuthService;

function check(string $label, bool $result): void
{
    if ($result) {
        echo "[OK]     " . $label . PHP_EOL;
    } else {
        echo "[ERREUR] " . $label . PHP_EOL;
    }
}

echo "=== Tests de l'authentification (UC-04.5) ===" . PHP_EOL;

$users = new UserRepository();
$auth = new AuthService($users);


$evan = $users->findByEmail('evan@example.com');
check("L'utilisateur de test existe", $evan !== null);
check("Le mot de passe n'est pas stocke en clair", $evan['password'] !== 'MotDePasseTest123!');
check("Le hash correspond au mot de passe", password_verify('MotDePasseTest123!', $evan['password']));


$user = $auth->authenticate('evan@example.com', 'MotDePasseTest123!');
check("Connexion avec des identifiants valides", $user !== null && $user['email'] === 'evan@example.com');


check("Connexion refusee avec un e-mail inconnu", $auth->authenticate('inconnu@example.com', 'MotDePasseTest123!') === null);


check("Connexion refusee avec un mauvais mot de passe", $auth->authenticate('evan@example.com', 'mauvais') === null);


check("Connexion refusee avec une injection SQL", $auth->authenticate("' OR '1'='1", "' OR '1'='1") === null);

echo PHP_EOL . "Tests a faire dans le navigateur (php -S localhost:8000 -t public) :" . PHP_EOL;
echo "- ouvrir /index.php sans etre connecte : redirection vers /login.php" . PHP_EOL;
echo "- se connecter : la liste des tickets s'affiche avec le nom de l'utilisateur" . PHP_EOL;
echo "- cliquer sur Deconnexion puis rouvrir /index.php : redirection vers /login.php" . PHP_EOL;