# app/models/

Un modèle par table. C'est le SEUL dossier du projet où on écrit du SQL.

- **On y met** : des classes `XxxModel` qui étendent `Model`, avec des méthodes qui
  renvoient des tableaux associatifs PHP (jamais des objets "entité"). Uniquement des
  requêtes préparées (`$this->pdo->prepare(...)`).
- **On n'y met jamais** : du HTML, de la logique de formulaire (ça va dans
  `validators/`), des `echo`. Un modèle ne fait que lire/écrire la base et renvoyer des
  tableaux.

Exemple à suivre : `FaqModel.php` (lister, trouverParId, ajouter, modifier, supprimer).
