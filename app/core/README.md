# app/core/

Le socle technique : les classes de base dont dépend tout le reste du projet.

- **On y met** : `Router`, `Controller` (classe de base), `Model` (classe de base),
  `Validator` (classe de base), `Database` (connexion PDO), `Auth` (session, rôle, mots
  de passe, jeton CSRF), `Flash` (messages flash), `fonctions.php` (dont `e()`).
- **On n'y met jamais** : du code propre à une fonctionnalité (ça va dans
  `controllers/`, `models/`, etc.). Ce dossier ne doit jamais avoir besoin d'être modifié
  pour ajouter une page.

Exemple à suivre : aucun, c'est le socle lui-même. Si tu dois le modifier, demande d'abord
au lead.
