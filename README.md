# Helpdesk — Gestion des tickets

Application PHP orientée objet permettant de modéliser et gérer les demandes informatiques (tickets), les profils utilisateurs, les commentaires associés ainsi que le système de notifications polymorphiques.

---

## Prérequis techniques

- **Version de PHP :** PHP 8.4 (utilisable en ligne de commande via CLI)
- **Base de données :** Aucune (les entités sont instanciées et manipulées en mémoire)

---

## Architecture du projet

```text
helpdesk/
├── src/
│   ├── Contract/
│   │   └── NotifiableInterface.php
│   └── Entity/
│       ├── User.php
│       ├── Client.php
│       ├── Technician.php
│       ├── Ticket.php
│       └── Comment.php
├── examples/
│   └── demo_notifications.php
├── tests/
│   └── tests_notifications.php
├── docs/
│   └── bilan-jour-2.md
└── README.md
```

---

## Fonctionnalités réalisées (Jour 2)

1. **Encapsulation et validation :**
   - Propriétés privées/protégées sur l'ensemble des entités (`Ticket`, `User`, `Comment`).
   - Validation des données sensibles via des setters et exceptions (`InvalidArgumentException`), notamment sur le titre et les priorités autorisées d'un ticket.

2. **Relations entre objets (Association et Composition) :**
   - Un `Ticket` référence son créateur (`User`).
   - Un `Ticket` peut être affecté à un technicien responsable (`assignTo()`, `getAssignedTechnician()`, `unassign()`).
   - Un `Ticket` gère une collection d'objets `Comment` (`addComment()`, `getComments()`).

3. **Héritage et classe abstraite :**
   - `User` est définie comme une classe `abstract` regroupant les propriétés et méthodes communes (`id`, `name`, `email`, `getRole()`).
   - `Client` et `Technician` héritent de `User` (`extends`) et spécialisent leurs comportements (`getRole()`, `getSpeciality()`).

4. **Interfaces et polymorphisme :**
   - Définition du contrat `NotifiableInterface` imposant `getNotificationMessage(): string`.
   - Implémentation de l'interface par `Ticket` et `Comment`.
   - Fonction polymorphe `displayNotification(NotifiableInterface $item): void` capable de traiter uniformément tout objet notifiable sans tester sa classe concrète.

---

## Exécution des scripts et des tests

Depuis la racine du projet (`helpdesk/`), exécuter les commandes suivantes dans un terminal :

### Lancer le script de démonstration
```bash
php examples/demo_notifications.php
```

### Lancer les tests automatisés (assertions)
```bash
php tests/tests_notifications.php
```
*Note : si les assertions PHP sont désactivées dans votre `php.ini`, vous pouvez les activer explicitement à l'exécution :*
```bash
php -d zend.assertions=1 tests/tests_notifications.php
```

---

## Choix de conception importants

- **Classe abstraite `User` :** Empêche l'instanciation d'un utilisateur générique sans rôle métier tout en mutualisant les attributs communs aux clients et techniciens.
- **Composition plutôt qu'héritage pour `Ticket` :** Un ticket *possède* un créateur, un technicien assigné et des commentaires, mais *n'est pas* un utilisateur.
- **Programmation par contrat (`NotifiableInterface`) :** Découple l'affichage des notifications des classes concrètes (`Ticket`, `Comment`), facilitant l'ajout futur de nouvelles entités notifiables sans modifier la fonction de traitement.

---

## Difficultés rencontrées et résolutions

- **Ordre et typage des arguments dans les constructeurs :** Ajustement des appels lors de l'instanciation de `Ticket` (passage de l'objet `User` en 4e position) et de `Comment` (utilisation de `DateTimeImmutable`).
- **Indépendance des tests :** Instanciation directe des objets dans `tests/tests_notifications.php` afin d'éviter les effets de bord et doubles affichages liés à l'inclusion des scripts de démonstration.