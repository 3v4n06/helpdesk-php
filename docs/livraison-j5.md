# Livraison - Jour 5

| Élément | Valeur |
|---|---|
| Dépôt GitHub | https://github.com/3v4n06/helpdesk-php |
| Branche de livraison | `master` (travail du Jour 5 regroupé sur la branche `J5`, fusionnée dans `master`) |
| Commit final | celui pointé par le tag `v1.0.0` (afficher son hash avec `git rev-parse --short v1.0.0`) |
| Tag | `v1.0.0` |

## Checklist fonctionnelle et technique

| Contrôle | État | Preuve |
|---|---|---|
| L'application démarre localement | ☑ | `php -S localhost:8000 -t public`, REC-01 |
| La connexion à MySQL fonctionne | ☑ | `php tests/connection.php` |
| La liste des tickets est consultable | ☑ | REC-02, `captures/page-liste.png` |
| La création d'un ticket valide fonctionne | ☑ | REC-03 |
| Les données invalides sont refusées | ☑ | REC-04, REC-04b, REC-04c, `captures/page-creation-erreurs.png` |
| Le détail d'un ticket est cohérent | ☑ | REC-05, REC-06, `captures/page-detail.png` |
| Les fonctions de statut / attribution sont testées si présentes | ☑ | REC-07, REC-07b (statut). Attribution non réalisée |
| Les requêtes utilisant des entrées sont préparées | ☑ | Revue de sécurité, point 1 |
| Les données affichées sont échappées | ☑ | Revue de sécurité, point 2 |
| Aucun secret n'est versionné | ☑ | `git ls-files` : pas de `.env`, `.gitignore` contrôlé |
| Les scripts SQL sont présents et utilisables | ☑ | `database/schema.sql` importé sur une base vide, puis `php database/seed.php` |
| Le README permet l'installation | ☑ | Procédure suivie depuis une base vide |
| Les limites connues sont documentées | ☑ | README, recette, revue de sécurité |
| Le dépôt GitHub est à jour | ☑ | `git status` propre après `git push` |

## Checklist GitHub

- ☑ Le dépôt porte un nom explicite (`helpdesk-php`).
- ☑ Le README présente le projet et les instructions de démarrage.
- ☑ Le code source et les vues nécessaires sont présents (`src/`, `public/`, `templates/`, `includes/`).
- ☑ Les scripts SQL nécessaires sont présents (`database/schema.sql`, `database/seed.php`).
- ☑ Les fichiers de configuration secrets sont exclus (`.env`).
- ☑ Le fichier `.gitignore` est adapté au projet (`/vendor/`, `.env`, `*.log`).
- ☑ Les commits sont compréhensibles.
- ☑ La branche de livraison contient la version vérifiée.
- ☑ Les documents de recette et de sécurité sont présents (`docs/recette-j5.md`, `docs/revue-securite-j5.md`).
- ☑ L'enseignant dispose de l'accès nécessaire au dépôt (à vérifier selon les consignes).

## Démonstration

1. Besoin : centraliser les demandes adressées à l'équipe informatique.
2. Connexion avec `evan@example.com` : liste « Mes tickets ».
3. Création d'un ticket de démonstration.
4. Consultation du détail du ticket.
5. Déconnexion, connexion avec `lebron@example.com` : changement de statut.
6. Contrôle de saisie : titre vide ou description trop courte, erreurs affichées sous les champs.
7. Organisation en couches : page `public/index.php`, puis `TicketController`, `TicketService`, `TicketRepository` et MySQL.
8. README et dépôt GitHub.

