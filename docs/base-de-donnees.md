# Base de données Helpdesk 

Le script de création est `database/schema.sql`. Il crée la base `helpdesk` (jeu de caractères `utf8mb4`) et deux tables avec le moteur InnoDB.

![Structure des tables](../captures/structure_tables.png)

## Tables

### `users` : les utilisateurs

| Colonne | Type | Contraintes |
|---|---|---|
| id | INT UNSIGNED | clé primaire, AUTO_INCREMENT |
| firstname | VARCHAR(100) | NOT NULL |
| lastname | VARCHAR(100) | NOT NULL |
| email | VARCHAR(190) | NOT NULL, UNIQUE |
| password | VARCHAR(255) | NOT NULL (hash du mot de passe) |
| role | ENUM('user', 'technician', 'admin') | NOT NULL, défaut `user` |
| created_at | DATETIME | NOT NULL, défaut CURRENT_TIMESTAMP |

### `tickets` : les demandes d'assistance

| Colonne | Type | Contraintes |
|---|---|---|
| id | INT UNSIGNED | clé primaire, AUTO_INCREMENT |
| title | VARCHAR(180) | NOT NULL |
| description | TEXT | NOT NULL |
| priority | ENUM('low', 'normal', 'high', 'urgent') | NOT NULL, défaut `normal` |
| status | ENUM('open', 'in_progress', 'resolved', 'closed') | NOT NULL, défaut `open` |
| user_id | INT UNSIGNED | NOT NULL, clé étrangère vers `users.id` |
| created_at | DATETIME | NOT NULL, défaut CURRENT_TIMESTAMP |
| updated_at | DATETIME | NOT NULL, mis à jour automatiquement à chaque modification |

Index : `idx_ticket_status` (status), `idx_ticket_user` (user_id), `idx_ticket_created` (created_at).

## Clés primaires et clé étrangère

- Clés primaires : `users.id` et `tickets.id`. Elles identifient chaque ligne de manière unique et sont générées automatiquement.
- Clé étrangère : `tickets.user_id` référence `users.id` (contrainte `fk_ticket_user`). Un utilisateur peut créer plusieurs tickets, et chaque ticket appartient à un seul utilisateur.
- `on delete restrict` : on ne peut pas supprimer un utilisateur qui possède encore des tickets.

## Pourquoi l'adresse e-mail est unique

L'e-mail sert d'identifiant pour se connecter. Si deux comptes avaient le même e-mail, l'application ne saurait pas quel utilisateur connecter. La contrainte `UNIQUE` empêche donc la création d'un deuxième compte avec le même e-mail.

## Pourquoi un ticket ne peut pas exister sans utilisateur associé

Un ticket doit toujours avoir un auteur : il faut savoir qui a fait la demande pour la suivre et lui répondre. La colonne `user_id` est donc `NOT NULL`, et la clé étrangère vérifie que l'utilisateur existe vraiment dans `users`. Un ticket avec un `user_id` inconnu est refusé.

## Tests réalisés

Les tests sont dans `database/tests-schema.sql` 

| Test | Résultat attendu |
|---|---|
| 1. Insérer un utilisateur de test | L'utilisateur est créé |
| 2. Insérer un ticket associé à cet utilisateur | Le ticket est créé |
| 3. Vérifier que le ticket apparaît dans la table | Le ticket est affiché par le `select` |
| 4. Insérer un ticket avec un utilisateur inexistant | Refusé : erreur #1452 (clé étrangère) |
| 5. Créer deux utilisateurs avec le même e-mail | Refusé : erreur #1062 (e-mail unique) |