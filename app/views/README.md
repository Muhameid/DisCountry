# app/views/

L'affichage, uniquement. Une vue reçoit des variables déjà prêtes depuis le contrôleur
(via `extract()`) et se contente de les afficher.

- **On y met** : du HTML, mélangé à un minimum de PHP (boucles `foreach`, conditions
  `if`, et toujours `e()` autour de chaque donnée affichée).
- **On n'y met jamais** : du SQL, un `new PDO`, une règle de validation, un calcul
  métier. Si tu as besoin de "réfléchir", ce n'est pas à la vue de le faire : prépare la
  donnée dans le contrôleur avant de l'envoyer à la vue.

Dossiers :
- `layout/` — en-tête et pied de page communs.
- `erreurs/` — pages 403 et 404.
- `faq/`, `accueil/` — une vue par fonctionnalité.

Exemple à suivre : `faq/index.php` (page publique), `faq/admin_liste.php` et
`faq/admin_form.php` (backoffice).
