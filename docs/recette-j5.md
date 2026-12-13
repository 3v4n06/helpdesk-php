# Recette fonctionnelle - Jour 5

## Environnement de test

| Élément | Valeur |
|---|---|
| PHP | 8.4.28 (CLI, extension `pdo_mysql` activée) |
| Base de données | MySQL via WampServer 3.4.3, base `helpdesk` |
| Lancement | `php -S localhost:8000 -t public` |
| Données | jeu de données fictif créé par `php database/seed.php` |
| Comptes utilisés | `evan@example.com` (user), `lebron@example.com` (technician), mot de passe `MotDePasseTest123!` |

Pages et actions disponibles : connexion (`/login.php`), déconnexion (`/logout.php`), liste et création des tickets (`/index.php`), détail d'un ticket et modification du statut (`/ticket.php?id=...`).

Statuts possibles : **PASS** (conforme), **FAIL** (non conforme), **BLOCKED** (impossible à tester), **N/A** (fonction non développée).

## Scénarios

| ID | Scénario | Étapes | Résultat attendu | Résultat observé | Statut | Preuve |
|---|---|---|---|---|---|---|
| REC-01 | Ouverture de l'application | WAMP démarré, ouvrir `http://localhost:8000` | La page s'affiche sans erreur | Redirection vers la page de connexion, qui s'affiche sans erreur | PASS | `captures/rec-01.png` |
| REC-01b | Ouverture avec la base arrêtée | Arrêter MySQL dans WAMP, ouvrir `http://localhost:8000/login.php` | Un message compréhensible, sans détail technique | Avant correction : erreur PHP non interceptée (erreur 500 du navigateur, `Fatal error: Uncaught RuntimeException` dans le terminal). Après correction : page « Service indisponible » (code 500) sur `/login.php`, `/index.php` et `/ticket.php`, détail dans les logs uniquement | PASS (après ANO-01) | `captures/rec-01b.png` |
| REC-02 | Affichage de la liste | Se connecter avec Evan | Les tickets existants sont affichés | Les tickets d'Evan sont affichés (id, titre, statut, priorité, date) | PASS | `captures/rec-02.png` |
| REC-03 | Création valide | Titre « Clavier defectueux », description « Plusieurs touches ne repondent plus. », priorité Haute | Le ticket est enregistré et identifiable | Message « Le ticket a ete cree. », le ticket apparaît dans la liste et dans la table `tickets` (phpMyAdmin) avec le statut `open` | PASS | ID du ticket : 16 |
| REC-04 | Création invalide : titre vide | Titre composé d'espaces, description valide | Erreur affichée, aucun ticket créé | Message « Titre vide. », aucun ticket ajouté | PASS | `captures/rec-04.png` |
| REC-04b | Création invalide : description trop courte | Description « Test » | Erreur affichée, aucun ticket créé | Message « La description est trop courte. », aucun ticket ajouté | PASS | `captures/rec-04b.png` |
| REC-04c | Création invalide : titre de plus de 180 caractères | F12, supprimer `maxlength` du champ Titre, coller 200 caractères (vérifié dans la console : `value.length` = 200) | Message de validation, aucun ticket créé | Avant correction : « Le ticket a ete cree. » et ticket enregistré (tickets 17, 18 et 19), titre coupé en silence à 180 caractères par MySQL. Après correction : « Le titre ne doit pas depasser 180 caracteres. », aucun ticket créé | PASS (après ANO-03) | `captures/rec-04c.png` |
| REC-05 | Détail d'un ticket | Cliquer sur le titre d'un ticket | Les données du ticket sélectionné sont affichées | Titre, description, statut, priorité et dates du bon ticket | PASS | `captures/rec-05.png` |
| REC-06 | Identifiant inexistant | Ouvrir `/ticket.php?id=999` puis `/ticket.php?id=abc` | Réponse contrôlée | Message « Le ticket #999 est introuvable. » (code 404), aucune erreur PHP. Pour `abc` : « Le ticket #0 est introuvable. » | PASS | `captures/rec-06.png` |
| REC-07 | Changement de statut | Connecté avec LeBron, ouvrir un ticket, choisir « En cours », Enregistrer | Le statut est modifié et enregistré | Message « Le statut a ete modifie. », statut `in_progress` affiché et présent en base | PASS | `captures/rec-07.png` |
| REC-07b | Changement de statut refusé | Connecté avec Evan, ouvrir un de ses tickets | Pas de modification possible | Le formulaire de statut n'est pas affiché ; une requête forcée est refusée par le service | PASS | `php tests/security.php` |
| REC-08 | Accès non autorisé | Déconnecté, ouvrir `/index.php` ; connecté avec Evan, ouvrir `/ticket.php?id=3` (ticket de Steph) | Page protégée inaccessible | Redirection vers `/login.php` ; « Vous n'avez pas acces a ce ticket. » | PASS | `captures/rec-08.png` |
| REC-09 | Connexion avec des données inattendues | Sur la page de connexion, F12, remplacer `name="email"` par `name="email[]"`, puis envoyer le formulaire | Connexion refusée avec un message | Avant correction : erreur HTTP 500, `Fatal error: Uncaught TypeError` dans le terminal. Après correction : « E-mail ou mot de passe incorrect. » | PASS (après ANO-02) | `captures/rec-09.png` |
| REC-10 | Scripts d'exemple des jours précédents | Lancer chaque fichier de `examples/` avec `php` | Chaque démonstration s'exécute sans erreur | Avant correction : `examples/demo_polymorphism.php` s'arrête sur `Fatal error: Uncaught InvalidArgumentException: Priorite invalide.`. Après correction : toutes les démonstrations s'exécutent | PASS (après ANO-04) | Sortie du terminal |

Tests automatiques rejoués : `php tests/connection.php`, `php tests/ticket-crud.php`, `php tests/ticket-service.php`, `php tests/authentication.php`, `php tests/security.php`. Tous les tests affichent `[OK]`.

## Anomalies

| ID | Scénario | Comportement observé | Comportement attendu | Couche | Priorité | État |
|---|---|---|---|---|---|---|
| ANO-01 | REC-01b | Si MySQL est arrêté, l'exception de connexion n'est pas interceptée : PHP renvoie une erreur 500 non maîtrisée (`Fatal error` dans le terminal) | Une page d'erreur simple, le détail écrit seulement dans les logs | Pages de `public/` (coordination de la requête) | Bloquante | Corrigée |
| ANO-02 | REC-09 | Un champ e-mail envoyé sous forme de tableau provoque une `TypeError` non maîtrisée | Les données reçues sont vérifiées et la connexion est refusée | `public/login.php` (données reçues) | Haute | Corrigée |
| ANO-03 | REC-04c | Un titre de plus de 180 caractères n'est pas validé par l'application : le ticket est créé et MySQL coupe le titre sans prévenir | Message de validation clair, aucun ticket créé | `TicketService` (règle métier) | Haute | Corrigée |
| ANO-04 | REC-10 | La démonstration du Jour 3 crée un ticket avec les anciennes valeurs françaises (`normale`, `ouvert`), refusées par l'entité depuis le Jour 4 | La démonstration s'exécute | Script d'exemple (`examples/`) | Basse | Corrigée |

### Reproduire les anomalies

- **ANO-01** : clic gauche sur l'icône WAMP, MySQL, Service, Arrêter le service. Puis ouvrir `http://localhost:8000/login.php`.
- **ANO-02** : sur la page de connexion, F12, renommer l'attribut `name="email"` du champ en `name="email[]"`, puis envoyer le formulaire.
- **ANO-03** : connecté, F12, supprimer l'attribut `maxlength="180"` du champ Titre, saisir un titre de 200 caractères avec une description valide, puis envoyer.
- **ANO-04** : `php examples/demo_polymorphism.php`.


## Corrections et non-régression

### ANO-01 : erreur technique non maîtrisée si la base est indisponible

- **Correction** : les pages `public/index.php`, `public/ticket.php`, `public/login.php` et `public/logout.php` entourent leur traitement d'un `try / catch (Throwable $exception)`. En cas d'erreur, le détail est écrit dans les logs avec `error_log()`, la réponse a le code 500 et la page `templates/errors/500.php` s'affiche. La déconnexion ferme la session même si la base est indisponible.
- **Scénario rejoué** : REC-01b (MySQL arrêté) affiche la page « Service indisponible » sur `/login.php`, `/index.php` et `/ticket.php`, sans chemin ni message technique.
- **Non-régression** : MySQL redémarré, connexion, liste, création (ticket de test #20, supprimé ensuite), détail et ticket inexistant (404) rejoués : PASS.

### ANO-02 : données de connexion non vérifiées

- **Correction** : `public/login.php` vérifie avec `is_string()` que l'e-mail et le mot de passe reçus sont du texte avant d'appeler `AuthController::login()`. Sinon, la connexion est refusée avec le message habituel.
- **Scénario rejoué** : REC-09 (`email[]`) affiche « E-mail ou mot de passe incorrect. ».
- **Non-régression** : connexion avec `evan@example.com` : PASS ; mauvais mot de passe refusé : PASS ; `php tests/authentication.php` : tous les tests `[OK]`.

### ANO-03 : longueur du titre non validée

- **Correction** : `TicketService::createTicket()` refuse un titre de plus de 180 caractères (taille de la colonne `title`) avec le message « Le titre ne doit pas depasser 180 caracteres. ». La vérification utilise `strlen()`, comme pour la description.
- **Scénario rejoué** : REC-04c affiche le message de validation et aucun ticket n'est créé. Un test a été ajouté dans `tests/ticket-service.php`.
- **Non-régression** : création avec un titre normal (REC-03) : PASS ; titre vide (REC-04) : PASS ; `php tests/ticket-service.php` : tous les tests `[OK]`.

### ANO-04 : démonstration du Jour 3 non mise à jour

- **Correction** : dans `examples/demo_polymorphism.php`, les valeurs `"normale"` et `"ouvert"` sont remplacées par `"normal"` et `"open"`, les valeurs utilisées depuis le Jour 4.
- **Scénario rejoué** : REC-10, `php examples/demo_polymorphism.php` s'exécute sans erreur.
- **Non-régression** : les autres fichiers de `examples/` et les tests des jours précédents s'exécutent sans erreur.

## Limites connues

- `strlen()` compte les octets : une lettre accentuée compte pour 2, donc un titre très accentué peut être refusé un peu avant 180 caractères.
- Si la base est indisponible, l'utilisateur voit une page d'erreur générale : il n'existe pas de page de maintenance spécifique.


## Rejeu après l'activité 4 (interface)

Les erreurs de saisie sont maintenant affichées sous chaque champ, et les valeurs saisies sont conservées. Les messages viennent tous de `TicketService::validateTicket()` :

| Scénario | Résultat observé après l'activité 4 | Statut |
|---|---|---|
| REC-03 Création valide | Message « Le ticket a ete cree. », ticket visible dans la liste avec ses badges | PASS |
| REC-04 Titre vide | Champ Titre en rouge avec « Le titre est obligatoire. », aucun ticket créé | PASS |
| REC-04b Description trop courte | Champ Description en rouge avec « La description est trop courte (10 caracteres minimum). » | PASS |
| REC-04c Titre de plus de 180 caractères | Champ Titre en rouge avec « Le titre ne doit pas depasser 180 caracteres. » | PASS |
| REC-05 Détail | Badges de statut et de priorité, statut actuel présélectionné dans le formulaire | PASS |
| REC-06 Identifiant inexistant | Titre « Ticket introuvable » et message « Le ticket #999 est introuvable. » (404) | PASS |
| Affichage mobile | Menu replié dans un bouton ☰, tableau qui défile horizontalement | PASS |

Captures : `captures/page-connexion.png`, `captures/page-liste.png`, `captures/page-creation-erreurs.png`, `captures/page-detail.png`, `captures/page-mobile.png`.