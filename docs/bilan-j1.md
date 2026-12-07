# Bilan Jour 1 – Questions de recul

## 1. Quelle est la différence entre une classe et un objet ?

Une classe est un modèle : elle décrit les propriétés et les méthodes communes à un ensemble d'objets, mais elle ne contient pas de valeurs concrètes.
Un objet est une instance de cette classe, créée avec `new`. Par exemple, `Ticket` est la classe et `$ticket1` est un objet.

## 2. Pourquoi peut-on créer plusieurs objets à partir d'une même classe ?

Parce que la classe décrit seulement la structure. Chaque objet créé à partir d'elle possède ses propres valeurs.
Dans le projet, `$ticket1` et `$ticket2` sont deux tickets différents : modifier le titre de l'un ne change pas celui de l'autre.

## 3. Quel est le rôle du constructeur ?

Le constructeur `__construct()` est une méthode spéciale appelée automatiquement lors de l'instanciation avec `new`.
Il initialise les propriétés de l'objet, pour que celui-ci soit complet et cohérent dès sa création.
Dans `Ticket`, il passe aussi par les méthodes de contrôle, ce qui empêche de créer un ticket avec une priorité ou un état invalide.

## 4. À quoi servent les propriétés ?

Les propriétés stockent les données d'un objet, c'est-à-dire son état.
Pour un ticket : l'identifiant, le titre, la description, la priorité et l'état.

## 5. Quelle est la différence entre une propriété et une méthode ?

Une propriété est une donnée (ce que l'objet possède).
Une méthode est une fonction déclarée dans la classe (ce que l'objet sait faire), comme `close()` ou `changeTitle()`.
On reconnaît un appel de méthode aux parenthèses : `$ticket->close()`.

## 6. Pourquoi utilise-t-on des propriétés privées ?

Pour protéger les données de l'objet. Une propriété `private` ne peut pas être modifiée directement depuis l'extérieur de la classe.
On ne peut donc pas écrire `$ticket->priority = "n'importe quoi"` : PHP refuse l'accès. C'est le principe de l'encapsulation.

## 7. Quel est le rôle d'une méthode publique ?

C'est le moyen autorisé pour utiliser l'objet depuis l'extérieur.
Les getters (`getTitle()`, `getPriority()`…) permettent de lire les propriétés privées, et les méthodes métier (`changeTitle()`, `changePriority()`, `close()`…) permettent de les modifier de façon contrôlée.

## 8. Pourquoi faut-il contrôler les valeurs reçues par une méthode ?

Pour éviter d'enregistrer des valeurs incohérentes, comme un titre vide ou une priorité qui n'existe pas.
Dans le projet, une valeur invalide déclenche une `InvalidArgumentException` : elle n'est jamais enregistrée et le ticket reste dans un état correct.

## 9. Quelle différence existe-t-il entre une méthode d'instance et une méthode statique ?

Une méthode d'instance s'appelle sur un objet (`$ticket->close()`) et utilise ses données grâce à `$this`.
Une méthode statique appartient à la classe elle-même : elle s'appelle avec le nom de la classe et l'opérateur `::`, sans créer d'objet, et ne peut pas utiliser `$this`.
Le projet du Jour 1 n'utilise que des méthodes d'instance.

## 10. Pourquoi est-il préférable de séparer la classe Ticket du fichier qui exécute le scénario ?

Pour pouvoir réutiliser la classe dans plusieurs fichiers : `index.php` et `tests/test-ticket.php` l'utilisent tous les deux grâce à `require_once`.
Le code est aussi mieux organisé : la classe définit le modèle, et les autres fichiers l'utilisent. Une modification de la classe se fait à un seul endroit.
