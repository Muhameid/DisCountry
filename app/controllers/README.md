# app/controllers/

Un contrôleur par fonctionnalité : il reçoit la requête, appelle un modèle (et un
validateur si c'est un formulaire), puis demande à une vue de s'afficher.

- **On y met** : des classes `XxxController` qui étendent `Controller`. Chaque méthode
  publique correspond à une route (`?route=xxx/action`).
- **On n'y met jamais** : du HTML (ça va dans `views/`), du SQL (ça va dans `models/`).
  Un contrôleur ne fait qu'orchestrer, il n'affiche rien lui-même.

Deux garde-fous fournis par `Controller` (classe de base) à utiliser systématiquement :
`$this->exigerRole('admin')` en première ligne d'une méthode réservée, et
`$this->exigerCsrf()` juste après avoir détecté un POST, avant toute écriture en base.

Exemple à suivre : `FaqController.php`.
