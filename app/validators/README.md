# app/validators/

La vraie vérification des formulaires, champ par champ, avec un message d'erreur clair.

- **On y met** : des classes `XxxValidator` qui étendent `Validator`, une méthode
  `valider(array $donnees): bool` qui remplit les erreurs avec `ajouterErreur()`.
- **On n'y met jamais** : du SQL (ça va dans `models/`), du HTML (ça va dans `views/`).
  Un validateur ne regarde que les données reçues, jamais la base.

Exemple à suivre : `FaqValidator.php`.
