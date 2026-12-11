# Relations entre les objets

## Relations présentes dans le code

| Relation | Type | Mise en œuvre dans le code |
|---|---|---|
| Un ticket est créé par un utilisateur | Association | `Ticket` : `private User $creator`, reçu dans le constructeur, lu avec `getCreator()` |
| Un ticket peut être affecté à un technicien | Association facultative | `Ticket` : `private ?Technician $assignedTechnician = null`, avec `assignTo()`, `getAssignedTechnician()` et `unassign()` |
| Un ticket contient plusieurs commentaires | Composition | `Ticket` : `private array $comments = []`, avec `addComment()` et `getComments()` |
| Un commentaire a un auteur et appartient à un ticket | Association | `Comment` : `private User $author` et `private Ticket $ticket` |
| Un client et un technicien sont des utilisateurs | Héritage | `abstract class User`, `Client extends User`, `Technician extends User` |
| Un ticket et un commentaire peuvent produire une notification | Implémentation d'interface | `Ticket` et `Comment` : `implements NotifiableInterface` |

## Schéma

```
                  NotifiableInterface
                  getNotificationMessage()
                     ▲               ▲
          implements |               | implements
                     |               |
    ┌────────────────┴──┐    0..*  ┌─┴────────────┐
    │      Ticket       │◆────────▶│   Comment    │
    │ creator           │          │ author       │
    │ assignedTechnician│          │ ticket       │
    │ comments[]        │          └──────────────┘
    └───┬──────────┬────┘
creator │ 1        │ 0..1 assignedTechnician
        ▼          ▼
    ┌──────────────────┐
    │  abstract User   │  id, name, email
    │  getRole()       │
    └────▲────────▲────┘
 extends │        │ extends
    ┌────┴───┐ ┌──┴─────────┐
    │ Client │ │ Technician │  speciality
    └────────┘ └────────────┘
```

## Justifications

- **Ticket → User (association)** : un ticket *possède* un créateur, mais il n'*est* pas un utilisateur. Un héritage `Ticket extends User` n'aurait donc aucun sens.
- **Ticket → Technician (association facultative)** : un ticket qui vient d'être créé n'a pas encore de technicien. La propriété peut donc valoir `null`.
- **Ticket → Comment (composition)** : le ticket gère lui-même la liste de ses commentaires, qui n'existent que dans le cadre de ce ticket.
- **Client et Technician → User (héritage)** : un client *est* un utilisateur, un technicien *est* un utilisateur. Ils partagent l'id, le nom et l'e-mail, mais chacun redéfinit `getRole()`, et le technicien ajoute une spécialité. `User` est abstraite car l'application ne crée jamais d'utilisateur « générique ».
- **Ticket et Comment → NotifiableInterface (interface)** : ces deux classes n'ont pas de parent commun, mais elles doivent toutes les deux fournir un message de notification. L'interface est le contrat qui les relie, et elle permet le polymorphisme avec `displayNotification()`.
