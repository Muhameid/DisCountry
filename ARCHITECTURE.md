# Architecture — règles de l'équipe

Ce document est la référence commune. En cas de doute sur "où mettre ce code", c'est ici
qu'on regarde — pas dans un autre projet, pas "comme on a l'habitude de faire ailleurs".

## 1. Le trajet d'une requête

Chaque page suit exactement le même chemin :

```
Navigateur
   │  http://localhost/discountry/public/?route=faq/admin-ajouter
   ▼
public/index.php            (point d'entrée unique, démarre la session, charge l'autoload)
   ▼
Router                      (lit ?route=, trouve le contrôleur et l'action)
   ▼
Controller                  (ex. FaqController::adminAjouter)
   │
   ├─▶ Validator             (si c'est un formulaire : vérifie les données)
   ├─▶ Service                (seulement si l'action touche plusieurs tables à la fois)
   └─▶ Model                  (seul endroit avec du SQL ; renvoie un tableau PHP)
   ▼
Controller                  (reçoit le résultat, décide quoi afficher)
   ▼
View                         (affichée à l'intérieur du gabarit : header + vue + footer)
   ▼
Navigateur (HTML)
```

Aucune étape ne doit être sautée : un contrôleur n'écrit jamais de SQL lui-même, une vue
n'appelle jamais un modèle elle-même.

## 2. Où est le MVC

- **M (Modèle)** = `app/models/` : un modèle par table, qui lit/écrit la base et renvoie
  des tableaux PHP. `app/validators/` (vérifie les données avant qu'elles touchent le
  modèle) et `app/services/` (orchestre plusieurs modèles dans une transaction) sont en
  appui du Modèle, sans contenir eux-mêmes de SQL.
- **V (Vue)** = `app/views/` : uniquement de l'affichage (HTML + un minimum de PHP pour
  boucler et afficher), jamais de logique métier ni de SQL.
- **C (Contrôleur)** = `app/controllers/` : reçoit la requête, appelle validateur /
  service / modèle dans cet ordre, puis demande à une vue de s'afficher. Il ne contient
  ni HTML ni SQL.

## 3. Chaque dossier, ce qu'on y met, ce qu'on n'y met jamais

| Dossier | On y met | On n'y met jamais |
|---|---|---|
| `app/core/` | Les classes de base (Router, Controller, Model, Validator, Database, Auth, Flash) | Du code propre à une fonctionnalité |
| `app/controllers/` | Un `XxxController` par fonctionnalité, qui orchestre | Du HTML, du SQL |
| `app/validators/` | Un `XxxValidator` par formulaire, qui vérifie les champs | Du SQL, du HTML |
| `app/services/` | Des actions qui touchent plusieurs tables en une transaction | Une action qui ne touche qu'une table (le contrôleur appelle le modèle directement) |
| `app/models/` | Un `XxxModel` par table, avec des requêtes préparées | Du HTML, de la logique de formulaire |
| `app/views/` | Du HTML + boucles/conditions PHP simples, toujours avec `e()` | Du SQL, un calcul métier, un `new PDO` |
| `config/` | Paramètres de connexion et constantes du site | Rien d'affiché au navigateur (dossier protégé par `.htaccess`) |
| `public/` | Tout ce qui est servi directement au navigateur (CSS, JS, images, le point d'entrée) | Du code métier (modèles, contrôleurs...) |

## 4. Les règles d'or

1. **Pas de SQL hors des modèles.** Si tu écris `SELECT`, `INSERT`, `UPDATE` ou `DELETE`
   ailleurs que dans `app/models/`, tu es au mauvais endroit.
2. **Pas de HTML hors des vues.** Si tu écris `echo '<div>'` dans un contrôleur, tu es au
   mauvais endroit.
3. **Toujours `e()` pour afficher une donnée.** `<?= e($faq['question']) ?>`, jamais
   `<?= $faq['question'] ?>`. Sans ça, un utilisateur malveillant peut injecter du HTML
   ou du JavaScript dans la page (faille XSS).
4. **Toujours des requêtes préparées.** `$this->pdo->prepare('... WHERE id = :id')`,
   jamais `"... WHERE id = $id"`. Une variable collée dans du SQL est une faille
   d'injection SQL.
5. **Toujours le jeton CSRF dans un formulaire.** Un champ caché
   `<input type="hidden" name="jeton_csrf" value="...">`, vérifié avec
   `Auth::jetonCsrfValide()` au tout début du traitement du POST.
6. **Toujours `exigerRole()` pour une page réservée.** Première ligne de la méthode du
   contrôleur : `$this->exigerRole('admin');` (ou un tableau de rôles).

## 5. Comment ajouter une fonctionnalité — en suivant l'exemple de la FAQ

Imaginons que tu dois ajouter la gestion des "étiquettes" (terrasse, pas cher, vue...).
Dans l'ordre :

1. **Regarde la table** dans `sql/discountry.sql` (ici : `etiquette`, avec `id_etiquette`
   et `libelle`).
2. **Crée le modèle** `app/models/EtiquetteModel.php`, en copiant `FaqModel.php` : mêmes
   méthodes (`lister`, `trouverParId`, `ajouter`, `modifier`, `supprimer`), adaptées aux
   colonnes de `etiquette`.
3. **Crée le validateur** `app/validators/EtiquetteValidator.php`, en copiant
   `FaqValidator.php` : adapte les règles (ex. `libelle` obligatoire, ≤ 50 caractères).
4. **Crée le contrôleur** `app/controllers/EtiquetteController.php`, en copiant
   `FaqController.php` : mêmes méthodes (`index`, `adminListe`, `adminAjouter`,
   `adminModifier`, `adminSupprimer`), en remplaçant `Faq` par `Etiquette` et en adaptant
   les champs du formulaire.
5. **Crée les vues** dans `app/views/etiquette/`, en copiant celles de `app/views/faq/`.
6. **Teste** la page publique puis le backoffice, avec et sans le bon rôle, avec et sans
   erreurs de saisie (la saisie doit être conservée en cas d'erreur).
7. Si (et seulement si) ta fonctionnalité touche plusieurs tables à la fois dans une
   même opération (ex. créer un lieu ET ses étiquettes ET ses photos), ajoute un service
   dans `app/services/` — demande d'abord au lead si tu n'es pas sûr.

## 6. Pages vides pour débutants (HTML/CSS seulement)

Certaines pages (Accueil, Villes, Lieux, CGU, Mentions légales, Contact) n'ont pour
l'instant qu'un contrôleur de 2 lignes et une vue avec un `<!-- ÉCRIS TON CONTENU ICI -->`.
Objectif : qu'un membre qui n'écrit que du HTML/CSS avec des données en dur puisse
remplir sa page sans jamais toucher au PHP. Voir **`docs/GUIDE-DEBUTANT.md`** pour le
mode d'emploi complet (adresses à ouvrir, exemple, 4 règles, recette Git) ; ici, les
deux mécanismes qui le rendent possible :

- **CSS automatique par page.** `Controller::vue('ville/index')` déduit le nom
  `ville.css`, cherche `public/css/pages/ville.css` et, s'il existe, demande à
  `header.php` d'ajouter le `<link>` correspondant. Rien à relier à la main ; si le
  fichier n'existe pas (ou pas encore), rien ne se passe. Règle de déduction : nom du
  dossier si le fichier de vue s'appelle `index` (`ville/index` → `ville`), nom du
  fichier sinon (`pages/mentions-legales` → `mentions-legales`).
- **`asset('img/lyon.jpg')`** construit l'adresse d'un fichier de `public/` (une image,
  typiquement), quel que soit le dossier d'installation sous XAMPP. À utiliser dans
  tout `src="..."` d'image : `<img src="<?= e(asset('img/lyon.jpg')) ?>">`.

Pour ajouter une nouvelle page "vide" sur ce modèle : un contrôleur avec une seule
méthode qui appelle `$this->vue('mondossier/maVue')`, une vue avec juste le contenu, et
(optionnel) un fichier `public/css/pages/<nom>.css`.

## 7. Conventions de nommage

- **Fichiers et classes** : PascalCase. `FaqController.php` contient `class
  FaqController`.
- **Méthodes et variables PHP** : camelCase. `adminAjouter()`, `$titrePage`.
- **Tables et colonnes SQL** : snake_case, exactement comme dans `sql/discountry.sql`
  (ex. `id_faq`, `date_inscription`). On ne renomme jamais une colonne en PHP : le
  tableau renvoyé par un modèle garde les noms de colonnes tels quels.

## 8. Règles Git

- **Jamais de commit direct sur `main`.** Une branche par fonctionnalité
  (`faq-backoffice`, `inscription`, ...), créée à partir de `main`.
- **Pull request relue par quelqu'un d'autre avant fusion.** Utilise la checklist du
  template de PR.
- **Messages de commit qui indiquent l'objectif** (ou le prompt utilisé si l'IA a aidé à
  écrire le commit), pas juste "fix" ou "update".

## 9. Règle IA

Si l'IA t'a aidé à écrire du code, note ton prompt dans `prompts/ton-prenom.txt` (voir
`prompts/README.md`). Tu dois dans tous les cas être capable d'expliquer chaque ligne de
ton code à l'oral — c'est la seule règle qui ne se discute pas.
