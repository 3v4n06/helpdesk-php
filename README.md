# Helpdesk PHP - Jour 4

Application interne de gestion des incidents informatiques (tickets), développée en PHP orienté objet.
Le Jour 4 rend l'application **persistante** : les utilisateurs et les tickets sont enregistrés dans MySQL avec PDO. Il ajoute aussi une **authentification** et les premières **protections de sécurité**. L'architecture en couches du Jour 3 est conservée : entités, repositories, services et contrôleurs.

## 1. Prérequis

- PHP 8.4 (version utilisée : 8.4.28)
- MySQL ou MariaDB (fourni par WampServer 3.4.3)
- Composer (pour l'autoloading des classes)
- Git

## 2. Extensions PHP nécessaires

- `PDO`
- `pdo_mysql`

Vérification :

```bash
php -m
```

La liste doit contenir `PDO` et `pdo_mysql`. Si `pdo_mysql` manque, il faut l'activer dans le `php.ini` (`extension=pdo_mysql`).

## Structure des dossiers

```
src/
  Database/       connexion PDO : Database
  Entities/       objets métier : User, Client, Technician, Ticket, Comment, NotifiableInterface
  Repositories/   accès aux données : TicketRepository, UserRepository (MySQL)
                  et InMemoryTicketRepository (version en mémoire du Jour 3)
  Services/       règles métier : TicketService, AuthService
  Controllers/    coordination des demandes : TicketController, AuthController
public/           pages web : index.php (liste et création), ticket.php (détail), login.php, logout.php
templates/        affichage HTML : tickets/, auth/
includes/         require_login.php (pages privées), csrf.php (jeton CSRF)
database/         schema.sql, tests-schema.sql, seed.php
tests/            scripts de test
docs/             documentation (base de données, sécurité, questions de recul)
captures/         captures d'écran
.env.example      exemple de configuration de la connexion
```

## 3. Création de la base de données

1. Démarrer WampServer (icône verte).
2. Ouvrir phpMyAdmin (`http://localhost/phpmyadmin`), onglet **Importer**, choisir `database/schema.sql` et cliquer sur **Importer**.
3. Vérifier que la base `helpdesk` contient les tables `users` et `tickets`.

Explications sur les tables, les clés et les contraintes : [docs/base-de-donnees.md](docs/base-de-donnees.md).

## 4. Configuration

Les paramètres de connexion sont lus dans les variables d'environnement par `src/Database/Database.php` :

| Variable | Valeur par défaut |
|---|---|
| DB_HOST | 127.0.0.1 |
| DB_PORT | 3306 |
| DB_NAME | helpdesk |
| DB_USER | root |
| DB_PASSWORD | (vide) |

Les valeurs par défaut correspondent à WampServer. Pour en changer une, il faut la définir dans le terminal avant de lancer PHP, par exemple dans PowerShell :

```powershell
$env:DB_PORT = "3308"
```

Le fichier `.env.example` montre les variables à utiliser. Le vrai fichier `.env` (avec de vrais mots de passe) n'est jamais publié : il est exclu par `.gitignore`.

## 5. Lancement

```bash
composer dump-autoload
php -S localhost:8000 -t public
```

Ouvrir ensuite `http://localhost:8000` dans le navigateur.

## 6. Utilisateurs de test

```bash
php database/seed.php
```

Ce script crée 4 comptes (mot de passe `MotDePasseTest123!` pour tous, enregistré sous forme de hash avec `password_hash()`) et 3 tickets :

| E-mail | Rôle |
|---|---|
| evan@example.com | user |
| steph@example.com | user |
| lebron@example.com | technician |
| kevin@example.com | admin |

Les tests utilisent ces comptes. Pour avoir les bons identifiants (Evan = 1, Steph = 2, LeBron = 3, Kevin = 4), il faut lancer `seed.php` sur une base fraîchement créée.

## 7. Fonctionnalités

- **Connexion PDO** (`Database`) : une seule connexion par exécution, encodage `utf8mb4`, exceptions activées, erreurs techniques écrites dans les logs et jamais affichées.
- **TicketRepository** : `findAll()`, `findById()`, `findByUserId()`, `create()`, `update()`, `delete()` avec des requêtes préparées.
- **UserRepository** : `findById()`, `findByEmail()`.
- **TicketService** : règles métier (titre obligatoire, description d'au moins 10 caractères, priorité autorisée, auteur existant, statut `open` à la création), modification du statut et contrôle des droits.
- **AuthService** et **AuthController** : connexion par e-mail et mot de passe avec `password_verify()`, session régénérée après connexion, déconnexion.
- **Pages web** : liste des tickets, création, détail d'un ticket, modification du statut (technicien et administrateur).
- **Sécurité** : pages privées protégées, jeton CSRF sur les formulaires, échappement HTML, contrôle des droits côté serveur, méthodes HTTP limitées à GET et POST. Détails : [docs/securite.md](docs/securite.md).

Le contrôleur coordonne, le service décide, et le repository accède aux données.

## 8. Tests réalisés

Prérequis : base créée et `php database/seed.php` lancé.

```bash
php tests/connection.php       # UC-04.2 : connexion PDO
php tests/ticket-crud.php      # UC-04.3 : CRUD du TicketRepository
php tests/ticket-service.php   # UC-04.4 : service et contrôleur
php tests/authentication.php   # UC-04.5 : authentification
php tests/security.php         # UC-04.6 : sécurité
```

Les tests affichent `[OK]` ou `[ERREUR]` devant chaque vérification.

- Tests SQL du schéma : `database/tests-schema.sql`, à exécuter bloc par bloc dans phpMyAdmin.
- Tests de connexion avec de mauvais paramètres : `$env:DB_NAME = "inconnue"` ou `$env:DB_PASSWORD = "faux"` avant `php tests/connection.php`. Le message affiché est « Connexion à la base de données impossible », sans les identifiants.
- Tests dans le navigateur (session, CSRF, accès) : voir [docs/securite.md](docs/securite.md).

Les tests des jours précédents (`TicketTest.php`, `UserTest.php`, `NotificationTest.php`, `TicketRepositoryTest.php`, `test-ticket.php`) fonctionnent toujours.

## 9. Fonctionnalités non terminées

- Seule la partie obligatoire du TP est réalisée. Les parties complémentaire et avancée (transactions, pagination, filtres, historique, objets `Ticket` retournés par le repository, tests automatisés) ne sont pas faites.
- Les repositories retournent des tableaux associatifs et non des objets `Ticket`.
- La suppression d'un ticket existe dans le repository et le service, mais pas dans l'interface web.
- Les catégories et les commentaires ne sont pas encore enregistrés en base.

## Changements par rapport au Jour 3

- L'entité `Ticket` garde l'identifiant de son auteur (`userId`) au lieu de l'objet `User`, comme la colonne `user_id` de la table `tickets`. Elle a aussi une méthode `getDescription()`.
- Les priorités et les statuts utilisent les mêmes valeurs que la base : `low`, `normal`, `high`, `urgent` et `open`, `in_progress`, `resolved`, `closed`.
- `TicketService` et `TicketController` utilisent maintenant MySQL. Les anciens tests et démos du service et du contrôleur en mémoire (`TicketServiceTest.php`, `TicketControllerTest.php`, `demo_service.php`, `demo_controller.php`) sont remplacés par `tests/ticket-service.php`.

## Documentation des jours précédents

- [Bilan du Jour 1](docs/bilan-j1.md)
- [Modélisation](docs/modelisation.md)
- [Relations entre objets](docs/relations-objets.md)

Les réponses aux questions de recul sont dans [docs/questions-recul.md](docs/questions-recul.md).