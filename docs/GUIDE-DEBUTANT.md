# Guide débutant — remplir ta page

Ce guide est pour toi si tu n'as jamais codé, ou presque. Tu n'as besoin que de HTML et
de CSS. Tu ne touches à aucun fichier PHP.

## 1. Où est mon fichier, et quelle adresse ouvrir

| Qui | Ma page | Mon fichier à remplir (HTML) | Mon fichier de style (CSS) | Adresse à ouvrir |
|---|---|---|---|---|
| Maëlle | Accueil | `app/views/accueil/index.php` | `public/css/pages/accueil.css` | `http://localhost/discountry/public/?route=accueil/index` |
| Timothy | Villes | `app/views/ville/index.php` | `public/css/pages/ville.css` | `http://localhost/discountry/public/?route=ville/index` |
| Olivier | Lieux | `app/views/lieu/index.php` | `public/css/pages/lieu.css` | `http://localhost/discountry/public/?route=lieu/index` |
| Patricia | CGU | `app/views/pages/cgu.php` | `public/css/pages/cgu.css` | `http://localhost/discountry/public/?route=pages/cgu` |
| Patricia | Mentions légales | `app/views/pages/mentions-legales.php` | `public/css/pages/mentions-legales.css` | `http://localhost/discountry/public/?route=pages/mentions-legales` |
| Patricia | Contact | `app/views/contact/index.php` | `public/css/pages/contact.css` | `http://localhost/discountry/public/?route=contact/index` |

Dans chaque fichier HTML, tu trouveras déjà :
```html
<h1>Les villes</h1>

<!-- ÉCRIS TON CONTENU ICI -->
```
Remplace le commentaire `<!-- ÉCRIS TON CONTENU ICI -->` par ton HTML. Le `<h1>` peut
rester, être modifié, ou être supprimé si ton design n'en a pas besoin — c'est ta page.

**N'ouvre jamais ton fichier directement dans le navigateur** (en double-cliquant dessus,
ou en tapant son chemin). Utilise toujours l'adresse `http://localhost/...` du tableau
ci-dessus : c'est elle qui passe par tout le mécanisme du site (menu, pied de page,
styles) et affiche ta page à l'intérieur.

## 2. Exemple complet (page "Villes", par Timothy)

**Dans `app/views/ville/index.php`** — uniquement le contenu, rien autour :

```html
<h1>Les villes</h1>

<div class="liste-villes">
    <article class="carte-ville">
        <img src="<?= e(asset('img/lyon.jpg')) ?>" alt="Lyon">
        <h2>Lyon</h2>
        <p>Capitale de la gastronomie, entre Rhône et Saône.</p>
    </article>

    <article class="carte-ville">
        <img src="<?= e(asset('img/marseille.jpg')) ?>" alt="Marseille">
        <h2>Marseille</h2>
        <p>La plus vieille ville de France, entre mer et collines.</p>
    </article>
</div>

<!-- ÉCRIS TON CONTENU ICI -->
```

Deux choses à retenir dans cet exemple :
- **Une image** : place le fichier dans `public/img/` (ex. `public/img/lyon.jpg`), puis
  écris `<?= e(asset('img/lyon.jpg')) ?>` dans l'attribut `src`. `asset(...)` construit
  la bonne adresse toute seule, même chez un camarade dont le projet est installé dans
  un dossier qui porte un autre nom que le tien.
- Les données (noms de villes, descriptions) sont **écrites directement dans le HTML**
  — pas besoin de base de données ni de PHP pour cette étape.

**Dans `public/css/pages/ville.css`** — uniquement le style de CETTE page :

```css
.liste-villes {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
}

.carte-ville {
    background-color: var(--couleur-blanc, #fff);
    border-radius: var(--rayon-coins);
    padding: 1rem;
    max-width: 300px;
}

.carte-ville img {
    width: 100%;
    border-radius: var(--rayon-coins);
}

.carte-ville h2 {
    font-family: var(--police-titres);
    color: var(--couleur-marine);
}
```

Tu n'as **rien à faire** pour que ce fichier CSS soit chargé : dès qu'il existe et qu'il
n'est pas vide, la page `ville/index` l'utilise automatiquement.

## 3. Les 4 règles

1. **Uniquement le contenu de la page.** Pas de `<html>`, `<head>`, `<body>`, pas de
   menu, pas de pied de page dans ton fichier : ça, c'est déjà fait par le gabarit
   commun (`app/views/layout/`). Tu écris seulement ce qu'il y a entre le menu et le
   pied de page.
2. **Ton CSS uniquement dans ton fichier.** Ne touche pas à `public/css/style.css`
   (c'est la charte graphique commune à tout le site) ni aux fichiers CSS des autres
   pages. Si tu as besoin d'une couleur ou d'une police qui n'existe pas encore en
   variable, demande au lead plutôt que de l'inventer toi-même.
3. **Utilise les variables de couleurs et de polices de `style.css`.** Ne mets jamais
   une couleur "en dur" comme `color: #1E3956;` — écris `color: var(--couleur-marine);`
   à la place. Variables disponibles : `--couleur-marine`, `--couleur-terracotta`,
   `--couleur-corail`, `--couleur-teal`, `--couleur-creme`, `--couleur-blanc`,
   `--police-titres`, `--police-texte`, `--rayon-coins`. Ainsi, si l'équipe change une
   couleur plus tard, ta page suit automatiquement.
4. **Données écrites en dur.** Pour l'instant, tu écris direct dans le HTML les textes,
   noms et descriptions (comme dans l'exemple ci-dessus). Personne ne te demande de
   lire la base de données à cette étape — ça viendra plus tard, dans une autre tâche,
   géré par quelqu'un qui touche au PHP.

## 4. La recette Git, en 5 lignes

Depuis `C:\xampp\htdocs\discountry`, dans un terminal :

```
git checkout main
git pull
git checkout -b ma-page-villes
git add app/views/ville/index.php public/css/pages/ville.css public/img/lyon.jpg
git commit -m "Page Villes : premiere maquette HTML/CSS"
git push -u origin ma-page-villes
```

Puis ouvre une pull request sur GitHub vers `main` (le site te propose un lien juste
après le `push`), et ajoute dans `prompts/timothy.txt` (remplace par ton prénom) une
ligne comme :

```
2026-12-01 : Demande a l'IA de m'aider a structurer la grille de cartes-villes en CSS (flexbox).
```

(Une ligne par prompt important, uniquement si l'IA t'a aidé — voir `prompts/README.md`.)
