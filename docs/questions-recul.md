# Questions de recul - Jour 4

**1. Quelle est la différence entre une entité et un repository ?**
Une entité (`Ticket`) représente un objet métier avec ses données et son comportement. Un repository (`TicketRepository`) s'occupe d'enregistrer et de récupérer ces données dans la base. L'entité ne contient aucune requête SQL.

**2. Pourquoi les requêtes SQL ne doivent-elles pas être placées directement dans les contrôleurs ?**
Le contrôleur doit seulement recevoir la demande, appeler le service et préparer la réponse. Si on y met du SQL, les requêtes sont dispersées et dupliquées, et le code devient difficile à relire, à modifier et à tester.

**3. Quel est le rôle de PDO dans l'application ?**
PDO permet à PHP de communiquer avec MySQL : se connecter, exécuter des requêtes préparées, récupérer les résultats, gérer les erreurs avec des exceptions et utiliser des transactions.

**4. Quelle différence existe entre une requête préparée et une requête SQL construite par concaténation ?**
Avec la concaténation, la valeur de l'utilisateur est collée dans la requête et peut en modifier la structure (injection SQL). Avec une requête préparée, la structure SQL est envoyée d'abord avec des paramètres (`:id`), et les valeurs sont transmises à part : elles restent de simples données.

**5. Pourquoi utiliser une clé étrangère entre users et tickets ?**
Elle garantit que chaque ticket appartient à un utilisateur qui existe vraiment. La base refuse un ticket avec un `user_id` inconnu, et refuse aussi de supprimer un utilisateur qui a encore des tickets (`on delete restrict`).

**6. Quelle différence existe entre un mot de passe en clair et un mot de passe haché ?**
Un mot de passe en clair est lisible par toute personne qui accède à la base. Un hash est le résultat d'une transformation à sens unique : on ne peut pas retrouver le mot de passe à partir du hash.

**7. À quoi servent password_hash() et password_verify() ?**
`password_hash()` crée le hash du mot de passe à enregistrer dans la base. `password_verify()` vérifie, à la connexion, si le mot de passe saisi correspond au hash enregistré.

**8. Pourquoi régénérer l'identifiant de session après connexion ?**
Pour qu'un identifiant de session connu avant la connexion ne puisse pas être réutilisé par une autre personne pour prendre la place de l'utilisateur connecté.

**9. Pourquoi un utilisateur ne doit-il pas pouvoir modifier librement le ticket d'un autre utilisateur ?**
Les tickets peuvent contenir des informations personnelles ou internes, et chaque utilisateur ne doit agir que sur ses propres demandes. Masquer un bouton ne suffit pas : le serveur doit vérifier les droits à chaque action.

**10. À quoi sert un jeton CSRF ?**
Il vérifie que le formulaire envoyé vient bien de notre application. Un autre site ne connaît pas le jeton stocké dans la session, donc il ne peut pas faire envoyer une requête à la place de l'utilisateur connecté.

**11. Quelle différence existe entre validation métier et validation des données reçues du navigateur ?**
La validation des données reçues vérifie qu'elles sont présentes et au bon format (texte, nombre…), car le navigateur peut envoyer n'importe quoi. La validation métier vérifie que l'opération respecte les règles de l'application, par exemple une priorité autorisée ou un auteur qui existe.

**12. Quel est l'intérêt d'une transaction SQL ?**
Elle regroupe plusieurs requêtes : soit elles réussissent toutes (`commit()`), soit tout est annulé (`rollBack()`). La base ne reste donc jamais dans un état à moitié modifié.