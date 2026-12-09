# Helpdesk PHP - Jour 3

Application interne de gestion des incidents informatiques (tickets), développée en PHP orienté objet.
Le Jour 3 réorganise le projet en une **architecture en couches** : entités, repositories, services et contrôleurs, chacun ayant une responsabilité claire.

## Prérequis

- PHP 8.4 en ligne de commande (version utilisée : 8.4.28)
- Composer (pour l'autoloading des classes)
- Git

Aucune base de données n'est nécessaire : les tickets sont stockés temporairement en mémoire.

## Structure des dossiers

```
src/
  Entities/       objets métier : User, Client, Technician, Ticket, Comment, NotifiableInterface
  Repositories/   accès aux données : TicketRepositoryInterface, InMemoryTicketRepository
  Services/       règles métier : TicketService
  Controllers/    coordination des demandes : TicketController
public/
  index.php       point d'entrée : scénario complet du Jour 3
examples/         scripts de démonstration (Jour 2 et Jour 3)
tests/            scripts de test
docs/             documentation des jours précédents
composer.json     configuration de l'autoloading PSR-4 (App\ → src/)
```

Toutes les classes de `src/` utilisent un namespace qui correspond à leur dossier (convention PSR-4), par exemple `App\Services\TicketService` dans `src/Services/TicketService.php`.

## Installation

```bash
composer dump-autoload
```

Cette commande génère le dossier `vendor/` et le fichier `vendor/autoload.php`, qui charge automatiquement les classes. Le dossier `vendor/` n'est pas versionné (voir `.gitignore`).

## Lancement

```bash
php public/index.php
```

Le scénario crée un utilisateur et deux tickets, affiche la liste, consulte le premier ticket, le ferme, affiche à nouveau la liste, puis vérifie qu'une seconde fermeture est refusée.

## Fonctionnalités

- **Repository en mémoire** (`InMemoryTicketRepository`) : enregistrer (`save`), retrouver (`findById`), lister (`findAll`) et supprimer (`delete`) des tickets. Il respecte le contrat `TicketRepositoryInterface`. Il attribue un identifiant aux tickets créés par le service.
- **Service métier** (`TicketService`) : créer, consulter, lister, fermer et supprimer un ticket, en appliquant les règles métier :
  - le titre et la description sont obligatoires ;
  - un nouveau ticket a le statut `ouvert` et est associé à un demandeur ;
  - un ticket inexistant provoque une erreur explicite ;
  - un ticket déjà fermé ne peut pas être fermé à nouveau ;
  - la suppression d'un ticket inexistant est signalée.
- **Contrôleur** (`TicketController`) : `index()`, `show()`, `create()` et `close()`. Il délègue tout au service et renvoie un tableau `["success" => ..., "ticket" => ...]` ou `["success" => false, "error" => ...]` en cas d'erreur métier.

Le contrôleur coordonne, le service décide, et le repository accède aux données.

## Tests réalisés

```bash
php tests/TicketRepositoryTest.php   # activité 2 : repository
php tests/TicketServiceTest.php      # activité 3 : règles métier
php tests/TicketControllerTest.php   # activité 4 : contrôleur
```

Les tests affichent `[OK]` ou `[ERREUR]` devant chaque vérification. Les tests des jours précédents (`TicketTest.php`, `UserTest.php`, `NotificationTest.php`, `test-ticket.php`) fonctionnent toujours.

Des scripts de démonstration sont aussi disponibles : `examples/demo_repository.php`, `examples/demo_service.php` et `examples/demo_controller.php`.

## Limites connues

- Les données sont perdues à la fin de chaque exécution, car elles sont stockées en mémoire.
- Les exceptions personnalisées (dossier `src/Exceptions/`, `TicketNotFoundException`) font partie de la partie complémentaire et ne sont pas encore réalisées.
- Les scripts du Jour 2 dans `examples/` et `tests/` chargent encore leurs classes avec `require_once`.
- Il n'y a pas encore d'interface web : le projet s'utilise dans le terminal.