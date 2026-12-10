# Helpdesk — Gestion des incidents informatiques (Jour 1)

Application PHP 8.4 orientée objet représentant la première brique métier d'un système interne de gestion des incidents informatiques (tickets et utilisateurs).

---

## Prérequis techniques

- **Version de PHP :** PHP 8.6
- **Outils :** Terminal, éditeur de code (VS Code), Git / GitHub
- **Base de données :** Aucune

---

## Architecture du projet

```text
helpdesk/
├── src/
│   ├── Ticket.php
│   └── Utilisateur.php
├── tests/
│   └── test-ticket.php
├── docs/
│   ├── modelisation.md
│   └── bilan-j1.md
├── index.php
└── README.md
```

---

## Fonctionnalités disponibles

1. **Modélisation métier :**
   - Représentation des entités `Ticket` et `Utilisateur` avec séparation claire entre les données (propriétés typées) et les comportements (méthodes).
2. **Instanciation et constructeur :**
   - Création d'objets `Ticket` indépendants via `__construct(int $id, string $title, string $description, string $priority, string $status)`.
3. **Encapsulation et règles métier :**
   - Protection des propriétés de `Ticket` avec la visibilité `private` et accès en lecture via des getters (`getId()`, `getTitle()`, `getPriority()`, `getStatus()`).
   - Contrôle des modifications via des méthodes métier (`changeTitle()`, `changePriority()`, `close()`, `display()`).
   - Validation des entrées avec déclenchement d'une `InvalidArgumentException` si le titre est vide ou si la priorité n'appartient pas aux valeurs autorisées (`basse`, `normale`, `haute`, `critique`).
4. **Scénario complet et tests :**
   - Exécution d'un scénario automatisé dans `index.php` manipulant trois tickets distincts et vérifications unitaires dans `tests/test-ticket.php`.

---

## Exécution du projet et des tests

Depuis la racine du dossier `helpdesk/`, exécuter les commandes suivantes :

### Exécuter le scénario principal
```bash
php index.php
```

### Exécuter les tests de la classe Ticket
```bash
php tests/test-ticket.php
```

### Vérifier la syntaxe des fichiers PHP
```bash
php -l src/Ticket.php
php -l tests/test-ticket.php
php -l index.php
```

---

## Difficultés rencontrées

- **Passage des propriétés `public` à `private` :** L'ajout de l'encapsulation a nécessité de remplacer tous les accès directs (`$ticket->title`) dans `index.php` et les tests par les getters et méthodes métier dédiés.
- **Validation des données métier :** Mise en place de `trim()` pour rejeter les titres composés uniquement d'espaces et utilisation de `in_array(..., true)` pour vérifier strictement les priorités autorisées.