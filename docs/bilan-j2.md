# Bilan Jour 2 — Questions de réflexion

### 1. Pourquoi un ticket ne doit-il pas hériter de `User` ?
L'héritage exprime une relation de spécialisation de type **« est un »** (*is-a*). Un ticket n'est pas un type particulier d'utilisateur : c'est une demande informatique créée par un utilisateur et traitée par un technicien. Faire hériter `Ticket` de `User` n'aurait aucun sens métier et polluerait le ticket avec des propriétés et comportements propres aux utilisateurs (nom, e-mail, rôle). La relation adaptée est donc une **association** (le ticket référence un créateur de type `User`).

---

### 2. Quel est l'intérêt de rendre `User` abstraite ?
Rendre `User` abstraite (`abstract class User`) permet de :
- **Interdire l'instanciation directe** d'un utilisateur générique qui n'a pas de rôle précis dans l'application (on manipule uniquement des profils concrets comme `Client` ou `Technician`).
- **Mutualiser** les propriétés et méthodes communes (`id`, `name`, `email`, getters) au même endroit.
- **Imposer un contrat** aux classes enfants via des méthodes abstraites (comme `abstract public function getRole(): string;`), garantissant que chaque profil spécialisé définisse son propre rôle.

---

### 3. Quelle différence existe-t-il entre une classe abstraite et une interface ?
- **Classe abstraite (`abstract class`) :**
  - Sert de modèle de base dans une hiérarchie d'héritage (`extends`, héritage simple uniquement en PHP).
  - Peut contenir des propriétés d'état, un constructeur, des méthodes déjà implémentées et des méthodes abstraites.
  - Exprime une relation **« est un »**.
- **Interface (`interface`) :**
  - Définit uniquement un **contrat de comportement** (signatures de méthodes publiques, sans implémentation ni état interne).
  - Peut être implémentée par plusieurs classes sans lien de parenté (`implements`), et une même classe peut implémenter plusieurs interfaces.
  - Exprime une capacité (**« peut faire »** / **« est capable de »**).

---

### 4. Pourquoi utiliser une interface pour les notifications ?
Dans l'application Helpdesk, plusieurs entités très différentes (un `Ticket`, un `Comment`, et potentiellement demain un `User` ou un événement) doivent pouvoir générer un message de notification. Comme ces classes n'ont pas de classe parente commune pertinente, `NotifiableInterface` leur fournit un **contrat commun** (`getNotificationMessage(): string`). Cela permet de les regrouper dans une même collection et de les traiter de façon uniforme.

---

### 5. Quel est l'intérêt du polymorphisme dans une application qui doit évoluer ?
Le polymorphisme permet d'écrire du code générique qui manipule une abstraction (classe parente ou interface) sans connaître la classe réelle des objets manipulés. Lorsqu'on ajoute un nouveau type d'objet (par exemple un nouveau profil utilisateur ou une nouvelle entité notifiable), **le code existant qui utilise l'abstraction n'a pas besoin d'être modifié** : il n'y a pas de chaînes de `if / instanceof` ou de `switch` à mettre à jour, ce qui limite les régressions et facilite la maintenance.

---

### 6. Pourquoi est-il préférable qu'un service dépende d'une interface plutôt que d'une classe concrète ?
Dépendre d'une interface réduit le couplage entre le service et les détails techniques d'implémentation. Par exemple, si `NotificationService` dépend de `NotificationChannelInterface` plutôt que d'une classe `EmailNotificationChannel`, on peut facilement remplacer le canal d'envoi (passer de l'e-mail au SMS ou à une notification interne) ou utiliser un canal fictif pour les tests automatisés, **sans modifier une seule ligne du service**.

---

### 7. Dans quel cas une relation entre objets est-elle préférable à l'héritage ?
Une relation entre objets (association ou composition) est préférable dès que le lien métier est de type **« possède un »** (*has-a*) ou **« utilise un »**, et non une spécialisation (**« est un »**). Par exemple :
- Un `Ticket` **possède** un créateur (`User`), un technicien assigné et une collection de `Comment` (association / composition).
- L'héritage doit être réservé aux cas où la classe enfant est réellement une version spécialisée de la classe parente (comme `Technician` qui *est un* `User`).