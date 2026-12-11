# Sécurité des formulaires et des accès (UC-04.6)

## Protections appliquées

| Protection | Où dans le code |
|---|---|
| Requêtes SQL préparées | `src/Repositories/TicketRepository.php`, `src/Repositories/UserRepository.php` : toutes les valeurs passent par des paramètres (`:id`, `:email`…), jamais par concaténation |
| Validation côté serveur | `src/Services/TicketService.php` (titre, description, priorité, auteur, statut) et `src/Entities/Ticket.php` (valeurs autorisées). Les pages vérifient aussi que les données reçues sont bien du texte (`is_string`) |
| Échappement des données affichées | `templates/` : chaque valeur affichée passe par `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` |
| Protection CSRF | `includes/csrf.php` : un jeton est créé dans la session et ajouté aux formulaires de création et de modification du statut, puis vérifié avec `hash_equals()` à la réception |
| Contrôle des droits | `src/Services/TicketService.php` : un utilisateur ne voit que ses tickets, un technicien ou un administrateur voit tous les tickets et peut modifier le statut |
| Pages privées | `includes/require_login.php` : sans session, redirection vers `/login.php` |
| Méthodes HTTP | `public/index.php` et `public/ticket.php` n'acceptent que GET (lecture) et POST (création, modification). Toute autre méthode reçoit une erreur 405 |
| Erreurs techniques masquées | `src/Database/Database.php` et `src/Controllers/TicketController.php` : le détail est écrit dans les logs avec `error_log()`, l'utilisateur ne voit qu'un message général |

L'auteur d'un ticket est toujours l'utilisateur de la session : il n'est jamais lu depuis le formulaire.

## Règles d'accès

| Action | user | technician | admin |
|---|---|---|---|
| Créer un ticket | Oui | Oui | Oui |
| Consulter ses tickets | Oui | Oui | Oui |
| Consulter les tickets des autres | Non | Oui | Oui |
| Modifier le statut | Non | Oui | Oui |

## Tests de sécurité réalisés

Tests automatiques : `php tests/security.php`

| Test | Résultat attendu |
|---|---|
| Titre avec une apostrophe | Enregistré et affiché tel quel |
| Injection SQL dans un champ (`'); DROP TABLE tickets; --`) | Enregistrée comme du simple texte, la table existe toujours |
| Titre contenant des balises HTML (`<script>…</script>`) | Affiché comme du texte, le script ne s'exécute pas |
| Accès au ticket d'un autre utilisateur | Refusé pour un utilisateur simple, autorisé pour un technicien |
| Liste des tickets d'un utilisateur | Ne contient que ses propres tickets |
| Modification du statut par un utilisateur simple | Refusée |

Tests dans le navigateur (`php -S localhost:8000 -t public`) :

| Test | Comment faire | Résultat attendu |
|---|---|---|
| Formulaire sans jeton CSRF | Outils de développement (F12), supprimer le champ caché `csrf_token`, puis envoyer le formulaire | « Requete non autorisee. » (erreur 403) |
| Formulaire avec un jeton incorrect | F12, modifier la valeur du champ `csrf_token`, puis envoyer | « Requete non autorisee. » (erreur 403) |
| Accès au ticket d'un autre utilisateur | Connecté avec `evan@example.com`, ouvrir `/ticket.php?id=3` (ticket de Steph) | « Vous n'avez pas acces a ce ticket. » |
| Modification du statut par un technicien | Connecté avec `lebron@example.com`, ouvrir un ticket et changer son statut | « Le statut a ete modifie. » |
| Modification sans être connecté | Se déconnecter, puis ouvrir `/index.php` ou `/ticket.php?id=1` | Redirection vers `/login.php` |
| Titre avec du HTML | Créer un ticket avec le titre `<b>test</b>` | Le titre s'affiche avec les balises visibles, pas en gras |