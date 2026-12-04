## Ce que fait cette PR

<!-- Décris en 2-3 phrases ce que tu as ajouté ou modifié. -->

## Lien de la carte Trello

<!-- Colle ici le lien de la carte correspondante. -->

## Checklist avant de demander une relecture (voir GUIDE.md)

- [ ] Réflexe 1 : toutes les données affichées passent par `e()`
- [ ] Réflexe 2 : chaque page réservée commence par `$this->exigerRole(...)`
- [ ] Réflexe 3 : chaque formulaire contient `<?= champCsrf() ?>`
- [ ] SQL uniquement dans `app/models/`, en requêtes préparées
- [ ] Formulaire testé : tout bon / champs vides / valeurs trop longues
- [ ] Testé sur ordinateur et sur mobile
- [ ] Mes prompts sont notés dans `prompts/mon-prenom.txt`
- [ ] Je sais expliquer chaque ligne de cette PR
