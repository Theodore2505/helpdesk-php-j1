# Helpdesk — Architecture PHP en couches (Jour 3)

Application PHP 8.6 orientée objet structurée en couches permettant de créer, consulter, fermer et supprimer des tickets informatiques avec une séparation stricte des responsabilités.

---

## Prérequis techniques

- **Version de PHP :** PHP 8.6
- **Outils :** Composer, Terminal, Git / GitHub, éditeur de code (VS Code)
- **Base de données :** Aucune à cette étape

---

## Structure des dossiers

```text
helpdesk/
|-- src/
|   |-- Entities/
|   |   |-- Ticket.php
|   |   |-- User.php
|   |-- Repositories/
|   |   |-- TicketRepositoryInterface.php
|   |   |-- InMemoryTicketRepository.php
|   |-- Services/
|   |   |-- TicketService.php
|   |-- Controllers/
|   |   |-- TicketController.php
|   |-- Exceptions/
|       |-- TicketNotFoundException.php
|-- public/
|   |-- index.php
|-- tests/
|   |-- TicketServiceTest.php
|-- composer.json
|-- README.md
|-- .gitignore
```

---

## Instructions d'installation

1. Cloner le dépôt GitHub du projet et se placer à la racine :
   ```bash
   git clone <URL_DU_DEPOT>
   cd helpdesk
   ```
2. Générer l'autoloader PSR-4 avec Composer :
   ```bash
   composer dump-autoload
   ```

---

## Commande de lancement

Depuis la racine du projet (`helpdesk/`), exécuter le point d'entrée de démonstration :

```bash
php public/index.php
```

---

## Fonctionnalités disponibles

1. **Architecture en couches et autoloading PSR-4 :**
   - Organisation des classes sous le namespace racine `App\` mappé vers `src/` via `composer.json`.
   - Circulation claire des traitements : `public/index.php` $\rightarrow$ `TicketController` $\rightarrow$ `TicketService` $\rightarrow$ `TicketRepositoryInterface` (`InMemoryTicketRepository`).
2. **Couche Entités (`App\Entities`) :**
   - Modélisation des objets métier (`Ticket`, `User`) et fiabilisation des statuts via l'énumération PHP `TicketStatus` (`ouvert`, `en_cours`, `ferme`).
3. **Couche Accès aux données (`App\Repositories`) :**
   - Contrat `TicketRepositoryInterface` (`save`, `findById`, `findAll`, `delete`) implémenté en mémoire par `InMemoryTicketRepository`.
4. **Couche Métier (`App\Services`) et Exceptions (`App\Exceptions`) :**
   - Centralisation des règles métier dans `TicketService` : validation du titre et de la description, statut initial ouvert, refus de fermer un ticket déjà fermé, et déclenchement de `TicketNotFoundException` si un ticket est introuvable.
5. **Couche Présentation / Coordination (`App\Controllers`) :**
   - `TicketController` délègue les traitements au service, retourne des résultats exploitables et intercepte les erreurs métier sans exposer de détails techniques.

---

## Tests réalisés

- **Tests fonctionnels (`public/index.php`) :** création de deux tickets, consultation de la liste et du détail d'un ticket, fermeture d'un ticket et vérification du refus lors d'une seconde tentative de fermeture.
- **Tests unitaires isolés (`tests/TicketServiceTest.php`) :** validation des règles métier de `TicketService` (création valide, refus d'un titre vide, consultation existante/inexistante, fermeture valide et double fermeture).

Exécution des tests :
```bash
php tests/TicketServiceTest.php
```

---

## Limites connues

- **Persistance temporaire :** Les tickets sont conservés uniquement en mémoire vive durant l'exécution du script (`InMemoryTicketRepository`) et ne sont pas sauvegardés entre deux exécutions (la persistance MySQL/PDO sera intégrée au Jour 4).
- **Interface en ligne de commande :** L'application s'exécute actuellement en CLI sans interface web HTML/Bootstrap.