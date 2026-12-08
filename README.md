# Helpdesk PHP - Jour 2

Application de gestion de tickets, développée en PHP orienté objet.

Les collaborateurs signalent un problème informatique en créant un ticket. Les techniciens prennent en charge ces demandes et échangent avec les utilisateurs grâce à des commentaires.

Aucune base de données ni interface web n'est nécessaire : les objets sont manipulés en mémoire et les scripts s'exécutent dans le terminal.

## Prérequis

- PHP 8.4 en ligne de commande (version utilisée : 8.4.28)
- Git

## Organisation

```
src/
  Contract/NotifiableInterface.php  interface des objets notifiables
  Entity/User.php                   classe abstraite User
  Entity/Client.php                 Client (hérite de User)
  Entity/Technician.php             Technician (hérite de User)
  Entity/Ticket.php                 Ticket
  Entity/Comment.php                Comment
examples/
  demo_relations.php                Jour 2 – activité 1 : relations entre objets
  demo_inheritance.php              Jour 2 – activité 2 : héritage
  demo_polymorphism.php             Jour 2 – activité 3 : interface et polymorphisme
tests/
  TicketTest.php                    tests des relations du ticket
  UserTest.php                      tests de l'héritage
  NotificationTest.php              tests de l'interface et du polymorphisme
  test-ticket.php                   tests du Jour 1
docs/
  modelisation.md                   modélisation métier du Jour 1
  bilan-j1.md                       questions de recul du Jour 1
  relations-objets.md               relations entre les objets (Jour 2)
index.php                           scénario de démonstration du Jour 1
```

## Lancer les scripts

```bash
# Démonstrations
php examples/demo_relations.php
php examples/demo_inheritance.php
php examples/demo_polymorphism.php
php index.php
git add src examples tests index.php

# Tests
php tests/TicketTest.php
php tests/UserTest.php
php tests/NotificationTest.php
php tests/test-ticket.php
```

Les tests affichent `[OK]` ou `[ERREUR]` devant chaque vérification. Ils utilisent des conditions explicites plutôt que `assert()`, car les assertions peuvent être désactivées selon la configuration de PHP.

## Fonctionnalités

- **Relations entre objets** : un ticket connaît son créateur (`getCreator()`), peut être affecté à un technicien (`assignTo()`, `getAssignedTechnician()`, `unassign()`) et contient une collection de commentaires (`addComment()`, `getComments()`). Un commentaire a un auteur et appartient à un ticket.
- **Héritage** : `User` est une classe abstraite qui regroupe l'id, le nom et l'e-mail (`getId()`, `getName()`, `getEmail()`, `getDisplayName()`). `Client` et `Technician` héritent de `User` et redéfinissent `getRole()`. Le technicien a en plus une spécialité (`getSpeciality()`).
- **Interface et polymorphisme** : `Ticket` et `Comment` implémentent `NotifiableInterface` et fournissent chacun un message avec `getNotificationMessage()`. La fonction `displayNotification()` affiche le message de n'importe quel objet notifiable, sans connaître sa classe.

## Choix de conception

- **Adaptations du Jour 1** : la classe `Ticket` a été déplacée de `src/` vers `src/Entity/`. Elle a reçu la propriété `description`, et son constructeur demande maintenant le créateur du ticket. Les scripts du Jour 1 (`index.php`, `tests/test-ticket.php`) ont été adaptés en conséquence.
- **`User` est abstraite** : l'application ne crée jamais d'utilisateur générique, seulement des clients ou des techniciens. Ses propriétés sont `protected` pour rester accessibles aux classes enfants.
- **Un seul champ pour le nom** (`name`), comme dans l'exemple du TP2.
- **Le technicien affecté peut valoir `null`** (`?Technician`), car un ticket qui vient d'être créé n'a pas encore de technicien.
- **Le créateur reste de type `User`** : un ticket peut être créé par n'importe quel type d'utilisateur.
- **`Ticket` n'hérite pas de `User`** : un ticket *possède* un créateur, il n'*est* pas un utilisateur. Les relations sont détaillées dans `docs/relations-objets.md`.
- **Chargement des classes** : chaque script charge les fichiers avec `require_once`, dans l'ordre nécessaire (l'interface et la classe parente avant les classes qui les utilisent).

## Difficultés rencontrées

- Rendre `User` abstraite a obligé à remplacer tous les `new User(...)` par `new Client(...)` ou `new Technician(...)`.
- L'ordre des `require_once` compte. Une classe enfant ou une classe qui implémente une interface doit être chargée après son parent ou son interface.
