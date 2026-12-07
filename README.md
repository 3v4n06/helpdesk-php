# Helpdesk PHP – Jour 1

Application interne de gestion des incidents informatiques (tickets), développée en PHP orienté objet.

Aujourd'hui, les demandes des collaborateurs arrivent par e-mail ou par téléphone. Le Helpdesk doit les centraliser sous forme de tickets.
Le Jour 1 pose le socle métier : la classe `Ticket`, encapsulée et protégée par des règles métier, et une première classe `Utilisateur`.

## Prérequis

- PHP 8.4 en ligne de commande (version utilisée : 8.4.28)
- Git

Aucune base de données ni interface web n'est nécessaire : les objets sont manipulés en mémoire.

## Lancer le projet

```bash
php index.php              # scénario complet avec 3 tickets
php tests/test-ticket.php  # tests des activités 2, 3 et 4
```

## Fonctionnalités

- Créer un ticket (id, titre, description, priorité, état)
- Afficher les informations d'un ticket
- Modifier le titre (un titre vide est refusé)
- Changer la priorité (`basse`, `normale`, `haute`, `critique` uniquement)
- Changer l'état (`ouvert`, `en_cours`, `ferme` uniquement)
- Fermer un ticket
- Propriétés privées, lues avec des getters (`getId()`, `getTitle()`, `getPriority()`, `getStatus()`)
- Une valeur invalide déclenche une `InvalidArgumentException` et n'est jamais enregistrée
- Classe `Utilisateur` (nom complet, e-mail)

## Organisation

```
src/Ticket.php         classe Ticket
src/Utilisateur.php    classe Utilisateur
tests/test-ticket.php  tests des activités 2, 3 et 4
docs/modelisation.md   modélisation métier (objets, propriétés, comportements)
index.php              scénario de démonstration
```

## Difficultés rencontrées

- Installation de PHP sur Windows : la commande `php` n'était pas reconnue au départ. PHP a été installé avec `winget`, puis le dossier de `php.exe` a dû être ajouté au PATH, car le raccourci créé par winget ne s'exécutait pas correctement dans le terminal.
- Passage des propriétés en `private` : les accès directs comme `$ticket->title` ne fonctionnaient plus et ont dû être remplacés par les getters.
