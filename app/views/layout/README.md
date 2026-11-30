# app/views/layout/

Le gabarit commun à toutes les pages : en-tête (logo, menu) et pied de page (FAQ, CGU,
mentions légales, contact), plus l'affichage des messages flash.

- **On y met** : `header.php` et `footer.php`, inclus automatiquement par
  `Controller::vue()` autour de chaque vue.
- **On n'y met jamais** : du contenu propre à une page précise. Si tu dois changer le
  menu ou le pied de page, demande d'abord au lead — ce fichier est partagé par tout le
  monde.
