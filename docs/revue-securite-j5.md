# Revue de sécurité - Jour 5

Revue ciblée du code du Helpdesk à partir de la checklist du TP. Pour le détail des protections mises en place au Jour 4, voir aussi [securite.md](securite.md).

## Checklist

| # | Contrôle | État | Vérification dans le code |
|---|---|---|---|
| 1 | Les requêtes PDO avec des données saisies sont préparées | Conforme | `TicketRepository` et `UserRepository` : `prepare()` puis `execute()` avec des paramètres nommés (`:id`, `:email`, `:user_id`…). Les seules requêtes avec `query()` (`findAll()`, comptage dans `seed.php`) ne contiennent aucune valeur saisie. Aucune concaténation de valeur utilisateur dans le SQL |
| 2 | Les données affichées sont échappées | Conforme | Toutes les valeurs affichées dans `templates/` passent par `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`. Les identifiants sont convertis avec `(int)` |
| 3 | Les champs obligatoires sont contrôlés côté serveur | Conforme | `TicketService::createTicket()` vérifie le titre (non vide, 180 caractères maximum), la description (10 caractères minimum), la priorité et l'auteur, même si le formulaire a l'attribut `required`. Les pages vérifient que les données reçues sont du texte (`is_string`) |
| 4 | Statut et priorité appartiennent à une liste autorisée | Conforme | Priorités autorisées : `low`, `normal`, `high`, `urgent` (vérifiées dans `TicketService` et dans l'entité `Ticket`). Statuts autorisés : `open`, `in_progress`, `resolved`, `closed` (vérifiés dans l'entité `Ticket`, appelée par `TicketService::changeStatus()`). La base les limite aussi avec des `ENUM` |
| 5 | Les erreurs techniques ne sont pas affichées | Conforme après correction | `Database` écrit l'erreur de connexion dans les logs et lance un message général. Le contrôleur intercepte les `PDOException`. Correction J5 (ANO-01) : les pages de `public/` interceptent toute erreur restante et affichent `templates/errors/500.php` |
| 6 | Pas d'informations de connexion MySQL dans le dépôt | Conforme | Les paramètres sont lus avec `getenv()`. Les valeurs par défaut (`root`, mot de passe vide) sont celles d'une installation WampServer locale, pas un secret. `.env` est exclu par `.gitignore`, et `.env.example` ne contient que des valeurs d'exemple. `git ls-files` ne liste aucun fichier `.env` |
| 7 | Mots de passe hachés et pages réservées protégées | Conforme | `seed.php` utilise `password_hash()`, `AuthService` utilise `password_verify()`. `session_regenerate_id(true)` après connexion. `includes/require_login.php` protège `index.php` et `ticket.php`. Les droits (consulter un ticket, modifier un statut) sont vérifiés dans `TicketService` |
| 8 | Modification en POST avec protection CSRF | Conforme | La création et la modification du statut passent par des formulaires `POST` avec un jeton CSRF vérifié par `checkCsrf()` (`hash_equals`). Les autres méthodes HTTP reçoivent une erreur 405. La suppression n'existe pas dans l'interface |

## Tests effectués

| Test | Comment | Résultat |
|---|---|---|
| Apostrophes dans un champ texte | Ticket « Imprimante d'accueil » avec la description « L'imprimante de l'accueil est en panne. » | Enregistré et affiché tel quel (PASS) |
| Caractères HTML dans le titre ou la description | Titre `<b>test</b>`, description `<script>alert('x')</script>` | Affichés comme du texte, rien n'est interprété (PASS) |
| Priorité non prévue | F12, changer la valeur d'une option de priorité en `tres_haute`, puis envoyer | « Priorite invalide. », aucun ticket créé (PASS) |
| Statut non prévu | Connecté avec LeBron, F12, changer la valeur d'une option de statut en `supprime`, puis envoyer | « Etat invalide. », statut inchangé (PASS) |
| Erreur de base de données | MySQL arrêté dans WAMP, puis ouvrir l'application | Page « Service indisponible », sans mot de passe, requête ni chemin de fichier (PASS après ANO-01) |
| Injection SQL | `php tests/security.php` (titre `'); DROP TABLE tickets; --`) | Enregistrée comme du texte, la table existe toujours (PASS) |
| Accès au ticket d'un autre utilisateur | Connecté avec Evan, ouvrir `/ticket.php?id=3` | « Vous n'avez pas acces a ce ticket. » (PASS) |

Les tests automatiques `php tests/security.php` et `php tests/authentication.php` affichent tous `[OK]`.

## Corrections effectuées au Jour 5

| Anomalie | Correction |
|---|---|
| ANO-01 | Erreur de connexion non interceptée : page d'erreur 500, détail dans les logs uniquement |
| ANO-02 | Données de connexion non vérifiées : contrôle `is_string()` dans `public/login.php` |
| ANO-03 | Longueur du titre non validée (titre coupé en silence par MySQL) : contrôle dans `TicketService` |

Détails et preuves : [recette-j5.md](recette-j5.md).

## Limites connues

- Il n'y a pas de limitation du nombre de tentatives de connexion.
- La page de connexion n'a pas de jeton CSRF : seuls les formulaires de création et de modification du statut sont protégés.
- La déconnexion se fait par un simple lien (GET).
- Les variables du fichier `.env` ne sont pas chargées automatiquement : elles doivent être définies dans le terminal (voir README).
- Le serveur intégré de PHP (`php -S`) sert au développement et à la démonstration, pas à une mise en production.