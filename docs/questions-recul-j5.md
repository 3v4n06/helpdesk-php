# Questions de recul - Jour 5

**1. Quel scénario de recette vous a permis de détecter le défaut le plus important ?**
Le scénario REC-01b : ouvrir l'application avec MySQL arrêté. La page renvoyait une erreur PHP non maîtrisée (erreur 500, `Fatal error` avec les chemins des fichiers dans le terminal), au lieu d'un message compréhensible (ANO-01). Le scénario REC-04c a aussi révélé un défaut sérieux : un titre trop long était coupé en silence par MySQL alors que l'application affichait « Le ticket a ete cree. » (ANO-03).

**2. Quelle couche était responsable de ce défaut et pourquoi ?**
La classe `Database` transformait bien l'erreur PDO en message général, mais aucune couche au-dessus n'interceptait cette exception. Ce sont les pages de `public/`, qui coordonnent la requête et la réponse, qui devaient l'intercepter. Elles écrivent maintenant le détail dans les logs et affichent une page d'erreur 500.

**3. Quelle différence faites-vous entre validation côté navigateur et validation côté serveur ?**
La validation côté navigateur (`required`, `maxlength`) aide l'utilisateur, mais elle peut être contournée : pendant la recette, il a suffi de supprimer `maxlength` avec les outils de développement. La validation côté serveur est la seule fiable : c'est elle qui empêche d'enregistrer une donnée invalide.

**4. Pourquoi une requête préparée ne remplace-t-elle pas une validation métier ?**
La requête préparée empêche une valeur de modifier la requête SQL (injection), mais elle accepte n'importe quelle valeur : un titre vide ou une priorité inconnue serait enregistré. La validation métier vérifie que la valeur respecte les règles de l'application.

**5. Pourquoi faut-il échapper les données au moment de leur affichage ?**
L'échappement dépend de l'endroit où la donnée est affichée (ici du HTML). On garde la donnée d'origine en base, et on la transforme avec `htmlspecialchars()` au moment de l'afficher. Ainsi une balise saisie s'affiche comme du texte et n'est pas exécutée par le navigateur.

**6. Quelles informations doivent figurer dans le README pour qu'un autre développeur puisse démarrer le projet ?**
Les prérequis (version de PHP, extensions, MySQL), l'installation, la création de la base avec le script SQL, la configuration de la connexion sans secret, la commande de lancement, les comptes de démonstration, les tests à lancer et les limites connues.

**7. Quelles fonctionnalités sont terminées, partielles ou non réalisées ?**
Terminées : authentification, liste des tickets, création, détail, modification du statut, contrôle des droits. Partielle : suppression (repository et service seulement, pas dans l'interface). Non réalisées : assignation à un technicien enregistrée en base, commentaires, catégories, recherche, filtres et pagination.

**8. Quelle amélioration prioritaire proposeriez-vous pour une prochaine version ?**
L'assignation d'un ticket à un technicien, enregistrée en base, avec la liste des tickets qui lui sont assignés : c'est ce qui manque le plus pour que l'équipe puisse se répartir le travail. Ensuite, une recherche et des filtres par statut et priorité.