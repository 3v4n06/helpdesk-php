# Helpdesk

Application de gestion des tickets informatiques, développée en PHP 8 orienté objet.

## Présentation

Le Helpdesk centralise les demandes adressées à l'équipe informatique d'une organisation :

- un **utilisateur** dépose un ticket (titre, description, priorité) et suit l'évolution de ses demandes ;
- un **technicien** consulte tous les tickets et fait évoluer leur statut ;
- un **administrateur** a les mêmes droits que le technicien.

Le projet a été construit en 5 jours : modèle objet (J1), relations entre objets (J2), héritage, interfaces et architecture en couches (J3), persistance MySQL avec PDO, authentification et sécurité (J4), puis recette, corrections, interface et livraison (J5).

L'application est organisée en couches :

| Couche | Dossier | Rôle |
|---|---|---|
| Entities | `src/Entities/` | Objets métier : `Ticket`, `User`, `Client`, `Technician`, `Comment` |
| Repositories | `src/Repositories/` | Accès à MySQL avec des requêtes préparées : `TicketRepository`, `UserRepository` |
| Services | `src/Services/` | Règles métier et droits : `TicketService`, `AuthService` |
| Controllers | `src/Controllers/` | Coordination des demandes : `TicketController`, `AuthController` |
| Pages | `public/` | Points d'entrée web : réception de la requête, appel du contrôleur, choix de la vue |
| Vues | `templates/` | Affichage HTML avec Bootstrap 5 |

## Fonctionnalités disponibles

| Fonction | État | Détail |
|---|---|---|
| Authentification | Fonctionnel | Connexion par e-mail et mot de passe haché, déconnexion, pages privées protégées |
| Consulter les tickets | Fonctionnel | Un utilisateur voit ses tickets, un technicien ou un administrateur voit tous les tickets. Badges de statut et de priorité |
| Créer un ticket | Fonctionnel | Titre (obligatoire, 180 caractères maximum), description (10 caractères minimum), priorité. Erreurs affichées sous chaque champ |
| Consulter un ticket | Fonctionnel | Page de détail. Un utilisateur ne peut pas voir le ticket d'un autre utilisateur |
| Modifier le statut | Fonctionnel | Réservé aux techniciens et administrateurs : Ouvert, En cours, Résolu, Fermé |
| Supprimer un ticket | Partiel | Existe dans le repository et le service (testé en ligne de commande), pas dans l'interface |
| Assigner un ticket à un technicien | Non réalisé | La méthode existe dans l'entité `Ticket` (J2) mais l'assignation n'est pas enregistrée en base |
| Commentaires et catégories | Non réalisé | Classes du J2 non enregistrées en base |
| Recherche, filtres, pagination | Non réalisé | Partie complémentaire du TP non traitée |

## Technologies

- PHP 8.4 en programmation orientée objet
- MySQL avec PDO
- Bootstrap 5.3 (chargé depuis le CDN jsDelivr)
- Composer, uniquement pour l'autoloading des classes (aucune dépendance externe)
- Git et GitHub

## Prérequis

- PHP 8.4 avec les extensions `PDO` et `pdo_mysql`
- MySQL (projet testé avec WampServer 3.4.3)
- Composer
- Git

Vérifier PHP et ses extensions :

```bash
php -v
php -m
```

La liste affichée par `php -m` doit contenir `PDO` et `pdo_mysql`. Si `pdo_mysql` manque, ouvrir le fichier indiqué par `php --ini`, enlever le `;` devant la ligne `extension=pdo_mysql`, puis rouvrir le terminal.

## Installation

```bash
git clone https://github.com/3v4n06/helpdesk-php.git
cd helpdesk-php
composer dump-autoload
```

`composer dump-autoload` crée le dossier `vendor/` (autoloading des classes du dossier `src/`). Ce dossier n'est pas versionné.

## Configuration de la base de données

### 1. Créer la base et les tables

Le script `database/schema.sql` crée la base `helpdesk` (jeu de caractères `utf8mb4`), les tables `users` et `tickets`, la clé étrangère et les index. Il s'exécute sur un serveur MySQL vide.

**Avec phpMyAdmin** (WampServer) : ouvrir `http://localhost/phpmyadmin`, onglet **Importer**, choisir `database/schema.sql`, puis **Importer**.

**Ou en ligne de commande**, si le client `mysql` est accessible :

```bash
mysql -u root -p < database/schema.sql
```

Pour repartir d'une base vide, exécuter d'abord `drop database if exists helpdesk;`.

Explication des tables et des contraintes : [docs/base-de-donnees.md](docs/base-de-donnees.md).

### 2. Configurer la connexion

Les paramètres sont lus dans les variables d'environnement par `src/Database/Database.php`. Sans variable définie, les valeurs par défaut d'une installation WampServer locale sont utilisées :

| Variable | Valeur par défaut |
|---|---|
| DB_HOST | 127.0.0.1 |
| DB_PORT | 3306 |
| DB_NAME | helpdesk |
| DB_USER | root |
| DB_PASSWORD | (vide) |

Pour changer une valeur, la définir dans le terminal avant de lancer PHP (PowerShell) :

```powershell
$env:DB_PORT = "3308"
$env:DB_PASSWORD = "mon_mot_de_passe_local"
```

Le fichier `.env.example` liste ces variables avec des valeurs d'exemple. Aucun mot de passe réel n'est versionné : un fichier `.env` local est exclu par `.gitignore`. Attention, `.env` n'est pas chargé automatiquement par l'application : les variables doivent être définies dans le terminal.

Vérifier la connexion :

```bash
php tests/connection.php
```

Résultat attendu : `Connexion MySQL reussie`. En cas d'erreur, le message « Connexion à la base de données impossible » s'affiche sans aucun identifiant.

### 3. Charger les données de démonstration

```bash
php database/seed.php
```

Ce script crée les comptes de démonstration et 3 tickets. Les mots de passe sont hachés avec `password_hash()` au moment du chargement.

## Lancement

```bash
php -S localhost:8000 -t public
```

Ouvrir ensuite `http://localhost:8000`. La page de connexion s'affiche. Pour arrêter le serveur : **Ctrl + C**.

Le serveur intégré de PHP sert au développement et à la démonstration locale, pas à une mise en production.

## Comptes de démonstration (fictifs uniquement)

Mot de passe pour tous les comptes : `MotDePasseTest123!`

| E-mail | Rôle |
|---|---|
| evan@example.com | user |
| steph@example.com | user |
| lebron@example.com | technician |
| kevin@example.com | admin |

Les tests supposent que `seed.php` a été lancé sur une base fraîchement créée (Evan = 1, Steph = 2, LeBron = 3, Kevin = 4).

## Tests et recette

Tests en ligne de commande (base créée et `seed.php` lancé) :

```bash
php tests/connection.php       # connexion PDO
php tests/ticket-crud.php      # CRUD du TicketRepository
php tests/ticket-service.php   # règles métier, service et contrôleur
php tests/authentication.php   # authentification
php tests/security.php         # injection SQL, HTML, droits d'accès
```

Chaque vérification affiche `[OK]` ou `[ERREUR]`. Les tests des jours précédents (`TicketTest.php`, `UserTest.php`, `NotificationTest.php`, `TicketRepositoryTest.php`, `test-ticket.php`) fonctionnent toujours.

Documents de recette et de sécurité :

- [docs/recette-j5.md](docs/recette-j5.md) : scénarios de recette, résultats, anomalies et corrections ;
- [docs/revue-securite-j5.md](docs/revue-securite-j5.md) : checklist de sécurité du Jour 5 ;
- [docs/securite.md](docs/securite.md) : protections mises en place au Jour 4 et tests navigateur ;
- `database/tests-schema.sql` : tests SQL du schéma (à exécuter bloc par bloc dans phpMyAdmin) ;
- `captures/` : captures d'écran des pages principales ;
- [docs/livraison-j5.md](docs/livraison-j5.md) : checklist de livraison ;
- [docs/questions-recul-j5.md](docs/questions-recul-j5.md) : questions de recul du Jour 5.


## Limites connues

- Les repositories retournent des tableaux associatifs et non des objets `Ticket`.
- La suppression, l'assignation à un technicien, les commentaires et les catégories ne sont pas disponibles dans l'interface (voir le tableau des fonctionnalités).
- Il n'y a pas de recherche, de filtres ni de pagination.
- Le fichier `.env` n'est pas chargé automatiquement : la configuration passe par les variables d'environnement du terminal.
- Pas de limitation du nombre de tentatives de connexion, et pas de jeton CSRF sur le formulaire de connexion.
- La limite de 180 caractères du titre est vérifiée avec `strlen()`, qui compte les octets : une lettre accentuée compte pour 2.
- Les identifiants utilisés dans les tests (`tests/ticket-service.php`) supposent une base fraîchement initialisée.

## Auteur et contexte pédagogique

- Auteur : Evan Pulice
- Formation : IPSSI, module « Développement PHP 8 orienté objet »
- Projet fil rouge réalisé sur 5 jours de TP

Documentation des jours précédents : [bilan du Jour 1](docs/bilan-j1.md), [modélisation](docs/modelisation.md), [relations entre objets](docs/relations-objets.md), [questions de recul du Jour 4](docs/questions-recul.md).