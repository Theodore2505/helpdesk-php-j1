# Bilan Jour 1 — Questions de recul

## 1. Quelle est la différence entre une classe et un objet ?
Une **classe** est un modèle abstrait (un plan de fabrication) qui définit la structure commune d'un concept métier à travers ses propriétés et ses méthodes (par exemple `Ticket`). Un **objet** est une instance concrète créée à partir de cette classe avec le mot-clé `new`, possédant ses propres valeurs en mémoire.

## 2. Pourquoi peut-on créer plusieurs objets à partir d'une même classe ?
Parce que la classe décrit uniquement le moule (les types de données et les comportements), sans figer les valeurs de chaque instance. À chaque appel à `new Ticket(...)`, PHP alloue un nouvel espace mémoire indépendant, ce qui permet de manipuler plusieurs tickets distincts sans que la modification de l'un n'affecte les autres.

## 3. Quel est le rôle du constructeur ?
Le constructeur (`__construct()`) est une méthode spéciale appelée automatiquement lors de l'instanciation d'un objet avec `new`. Son rôle est d'initialiser les propriétés obligatoires de l'objet et de garantir qu'il démarre dans un état initial valide et cohérent.

## 4. À quoi servent les propriétés ?
Les propriétés sont des variables déclarées à l'intérieur d'une classe qui servent à stocker les données et les caractéristiques d'un objet (son état interne), comme `$id`, `$title`, `$description`, `$priority` ou `$status` pour un ticket.

## 5. Quelle est la différence entre une propriété et une méthode ?
Une **propriété** représente une donnée ou une caractéristique statique de l'objet (ce qu'il *est* ou *possède*), tandis qu'une **méthode** est une fonction déclarée dans la classe qui définit un comportement ou une action que l'objet peut exécuter (ce qu'il *fait*, comme `close()` ou `changeTitle()`).

## 6. Pourquoi utilise-t-on des propriétés privées ?
On utilise la visibilité `private` (encapsulation) pour empêcher toute lecture ou modification directe de l'état interne d'un objet depuis l'extérieur de la classe. Cela protège l'intégrité des données et évite qu'une partie du programme n'affecte des valeurs incohérentes (par exemple un titre vide ou une priorité inexistante).

## 7. Quel est le rôle d'une méthode publique ?
Une méthode `public` constitue l'interface d'accès contrôlée de l'objet vers l'extérieur. Elle permet au reste du programme de consulter les données (via des getters comme `getTitle()`) ou de déclencher des actions métier encadrées (via des méthodes comme `changePriority()` ou `close()`).

## 8. Pourquoi faut-il contrôler les valeurs reçues par une méthode ?
Contrôler les valeurs entrantes permet de garantir le respect des règles métier (invariants) au plus près de la donnée protégée. Si une valeur invalide est transmise, la méthode peut la rejeter immédiatement (en levant une `InvalidArgumentException`), empêchant ainsi l'objet de basculer dans un état corrompu.

## 9. Quelle différence existe entre une méthode d'instance et une méthode statique ?
Une **méthode d'instance** agit sur un objet précis (instancié avec `new`), s'appelle avec l'opérateur `->` et a accès à `$this` pour lire ou modifier les propriétés de cet objet. Une **méthode statique** (`static`) appartient directement à la classe elle-même, s'appelle avec `NomDeClasse::methode()` sans avoir besoin d'instancier d'objet, et n'a pas accès à `$this` (utile pour des opérations utilitaires comme `EmailValidator::isValid()`).

## 10. Pourquoi est-il préférable de séparer la classe Ticket du fichier qui exécute le scénario ?
Séparer la définition de la classe (`src/Ticket.php`) du script d'exécution (`index.php` ou `tests/test-ticket.php`) permet de réutiliser la classe `Ticket` dans plusieurs fichiers (scénario principal, tests, futures fonctionnalités) sans dupliquer son code, tout en rendant le projet plus lisible, modulaire et facile à maintenir.