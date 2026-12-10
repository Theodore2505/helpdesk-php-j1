# Bilan individuel — TP Jour 3 : Architecture PHP en couches

## 1. Quelle est la différence entre une entité et un repository ?

- **L'entité (`Entity`)** représente un objet du domaine métier (par exemple `Ticket` ou `User`). Elle porte les données (propriétés) et les comportements ou règles internes propres à cet objet, sans savoir comment il est sauvegardé.
- **Le repository (`Repository`)** est responsable uniquement de l'accès aux données (enregistrement, recherche, liste, suppression). Il encapsule le mécanisme de stockage (tableau en mémoire au Jour 3, base de données MySQL/PDO au Jour 4) et restitue des entités.

---

## 2. Pourquoi le service ne doit-il pas contenir de SQL ?

Le rôle du **service** est d'appliquer les **règles métier** de l'application (ex. : refuser de fermer un ticket déjà fermé), et non de gérer la persistance. Séparer le SQL dans un repository permet :
- de respecter le principe de responsabilité unique ;
- de pouvoir changer de mode de stockage (passer d'un tableau en mémoire à MySQL/PDO, ou à un autre SGBD) sans toucher une seule ligne de logique métier ;
- de tester facilement les règles métier sans base de données.

---

## 3. Quel est le rôle du contrôleur ?

Le **contrôleur (`Controller`)** sert de point d'entrée et de coordinateur entre les demandes de l'utilisateur et la couche métier :
- il récupère les données d'entrée ;
- il délègue les traitements au service concerné ;
- il intercepte les éventuelles exceptions métier pour formuler une réponse compréhensible ;
- il retourne le résultat (ou le transmet à une vue), sans jamais contenir de règles métier ni d'accès direct aux données.

---

## 4. Pourquoi le service dépend-il d'une interface ?

En dépendant de `TicketRepositoryInterface` plutôt que d'une classe concrète comme `InMemoryTicketRepository`, le service est **découplé** de l'implémentation technique du stockage :
- le service s'appuie uniquement sur un contrat garanti (`save`, `findById`, `findAll`, `delete`) ;
- on peut remplacer `InMemoryTicketRepository` par `PdoTicketRepository` ou un `FakeRepository` pour les tests sans modifier le code de `TicketService`.

---

## 5. Quel avantage apporte l'injection de dépendances ?

L'injection de dépendances (notamment par le constructeur) consiste à fournir à une classe les objets dont elle a besoin au lieu de les lui faire instancier elle-même avec `new`. Cela apporte :
- un **faible couplage** entre les couches ;
- une **grande testabilité** (on peut injecter un faux repository dans le service lors des tests unitaires) ;
- une **meilleure évolutivité**, car l'assemblage des composants est centralisé au point d'entrée de l'application.

---

## 6. Quelle difficulté avez-vous rencontrée aujourd'hui ?

La principale difficulté a été de bien répartir les responsabilités entre les différentes couches sans mélanger les rôles (par exemple éviter de mettre des vérifications métier dans le contrôleur ou le repository), ainsi que d'aligner strictement les namespaces (`App\...`) et l'arborescence des dossiers pour que l'autoloading PSR-4 de Composer fonctionne sans erreur.

---

## 7. Quelle amélioration proposeriez-vous pour la prochaine version du Helpdesk ?

Pour la prochaine version (Jour 4), l'amélioration prioritaire est de remplacer le stockage en mémoire par une implémentation persistante utilisant **MySQL et PDO** (avec requêtes préparées), tout en ajoutant la gestion des utilisateurs/techniciens en base de données et en enrichissant la couverture de tests automatisés avec PHPUnit.