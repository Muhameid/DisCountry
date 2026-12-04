# Explications — pour préparer l'oral

Ce document est pour toi, lead : ce que fait chaque fichier du socle, et pourquoi les
choix non évidents ont été faits ainsi. Les coéquipiers doivent se référer à
`ARCHITECTURE.md` (les règles) ; ce fichier-ci, c'est la justification derrière les
règles.

## Vue d'ensemble

Le socle met en place le trajet complet d'une requête (voir `ARCHITECTURE.md` §1) et un
exemple de bout en bout (la FAQ) qui illustre chaque couche. Rien d'autre n'est
implémenté : pas d'inscription, pas de connexion réelle, pas de lieux. Le but est que
chaque membre de l'équipe copie la FAQ pour sa propre fonctionnalité.

## Racine

- **`index.php`** — Un simple `header('Location: public/')`. Pourquoi ce fichier existe :
  tout le projet est dans `htdocs/discountry/`, donc `http://localhost/discountry/`
  pointe sur ce dossier racine, pas sur `public/`. Sans ce fichier, on devrait toujours
  taper `/discountry/public/` à la main.
- **`.gitignore`** — Fichiers système (Thumbs.db, .DS_Store, logs). Rien de plus : pas de
  `vendor/` ou `node_modules/` puisqu'on n'utilise ni Composer ni npm.
- **`README.md`** — Installation XAMPP. **`ARCHITECTURE.md`** — règles d'équipe. Ce
  fichier — pour toi.

## `config/`

- **`database.php`** — Renvoie un tableau de paramètres (pas de connexion ici). La
  connexion elle-même est créée par `Database.php`, pour qu'il n'y en ait qu'une par
  requête (singleton). Pourquoi séparer les deux : si un jour il faut des identifiants
  différents en local et sur un serveur de démo, on ne change qu'un fichier de
  configuration, pas le code de connexion.
- **`constantes.php`** — Les trois seuils d'alerte de modération (10 avis, 50 %, 5
  signalements/24h), en `const` globales. Pas encore utilisées par la FAQ, mais câblées
  dès maintenant pour que personne ne les réinvente avec des valeurs différentes dans son
  coin. Contient aussi `CHEMIN_RACINE` (`define('CHEMIN_RACINE', dirname(__DIR__))`),
  le dossier racine du projet en chemin absolu — utilisé par `Controller::vue()` pour
  vérifier si un CSS de page existe sur le disque, sans construire ce chemin par un
  `__DIR__ . '/../../...'` relatif répété à chaque fois. Pourquoi `define()` et pas
  `const` : `const` n'accepte pas un appel de fonction comme `dirname()` dans sa valeur,
  seulement des expressions constantes au sens strict de PHP.
- **`.htaccess`** — `Require all denied` : empêche d'ouvrir
  `http://localhost/discountry/config/database.php` dans le navigateur, qui afficherait
  sinon du code PHP non exécuté (donc les identifiants de connexion en clair) si jamais
  PHP n'était pas configuré pour s'exécuter sur ce chemin.

## `app/core/` — le socle technique

- **`fonctions.php`** — `e()` : raccourci pour `htmlspecialchars(..., ENT_QUOTES,
  'UTF-8')`. Choix non évident : c'est une fonction globale, pas une méthode statique
  d'une classe, parce qu'elle est utilisée dans PRESQUE chaque ligne de chaque vue —
  autant que ce soit le plus court possible à écrire.
  `asset('img/lyon.jpg')` : construit l'URL d'un fichier de `public/` à partir de
  `dirname($_SERVER['SCRIPT_NAME'])`. Point vérifié empiriquement (pas supposé) :
  `SCRIPT_NAME` vaut TOUJOURS `.../public/index.php`, que l'URL tapée affiche
  `index.php` ou soit juste `.../public/` (servie via le `DirectoryIndex` d'Apache) —
  les deux cas ont été testés avec un script de diagnostic temporaire. `dirname()` y
  retire `index.php` et donne exactement la même base que le lien relatif
  `href="css/style.css"` de `header.php`. Mis en cache dans une variable `static` : le
  calcul ne se refait pas à chaque appel d'`asset()` sur la même page.
- **`Database.php`** — Singleton PDO. Pourquoi un singleton : si chaque modèle ouvrait sa
  propre connexion, on gaspillerait des connexions MySQL pour rien ; avec le singleton,
  toute la requête HTTP partage la même connexion PDO.
- **`Model.php`** — Classe abstraite minimale : son seul rôle est de donner `$this->pdo`
  à tous les modèles enfants, pour qu'ils n'aient pas à répéter
  `Database::connexion()` dans chaque constructeur.
- **`Validator.php`** — Classe abstraite avec `ajouterErreur()`, `estValide()`,
  `erreurs()`. Choix non évident : `ajouterErreur()` ignore une deuxième erreur sur le
  même champ (`if (!isset(...))`), pour n'afficher qu'UN message par champ à l'écran, le
  plus utile (le premier détecté).
- **`Auth.php`** — Regroupe session, rôle, mots de passe et CSRF dans une seule classe,
  comme demandé dans le sujet. Points à pouvoir justifier à l'oral :
  - `password_hash()` / `password_verify()` : l'algorithme et le "sel" sont générés et
    gérés automatiquement, on ne les manipule jamais à la main.
  - `session_regenerate_id(true)` à la connexion : change l'identifiant de session tout
    en gardant son contenu, pour qu'une session interceptée AVANT la connexion ne soit
    plus valable APRÈS. C'est une protection contre la "fixation de session".
  - Le jeton CSRF est généré une fois par session (`bin2hex(random_bytes(32))`) et
    comparé avec `hash_equals()`, qui compare en temps constant — une comparaison `===`
    classique peut en théorie laisser deviner le jeton octet par octet en mesurant le
    temps de réponse.
  - `deconnecter()` efface `$_SESSION['utilisateur']` ET `$_SESSION['jeton_csrf']` :
    sans ça, le jeton généré pendant la session connectée resterait valable pour le
    visiteur anonyme suivant sur la même session.
- **`Flash.php`** — Stocke les messages en session, les vide dès qu'on les lit
  (`unset`). Pourquoi en session et pas en variable PHP classique : le message doit
  survivre à la redirection HTTP qui suit un formulaire (`header('Location: ...')`
  recharge entièrement la page, donc toute variable PHP non stockée disparaît).
- **`Controller.php`** — `vue()` fait un `extract($donnees)` puis inclut header + vue +
  footer dans cet ordre. `exigerRole()` vérifie la session AVANT d'exécuter la suite de
  la méthode (donc placée en première ligne du contrôleur). `exigerCsrf()` fait la même
  chose pour le jeton CSRF : à appeler juste après avoir détecté un POST, avant toute
  écriture en base (voir `FaqController`). Les deux affichent une 403 et arrêtent
  l'exécution (`exit`) si le contrôle échoue — `afficherErreur()` est donc partagée par
  `exigerRole()`, `exigerCsrf()` (403) et le `Router` (404).
  la méthode (donc placée en première ligne du contrôleur). `afficherErreur()` est
  partagée par `exigerRole()` (403) et par le `Router` (404).
  `vue()` calcule aussi `$cssPage` en appelant `cheminCssPage($cheminVue)` avant
  d'inclure le header : cette méthode privée déduit un nom de fichier CSS depuis le
  chemin de la vue (`ville/index` → `ville`, `pages/mentions-legales` →
  `mentions-legales` — nom du dossier si le fichier s'appelle `index`, nom du fichier
  sinon), teste `is_file(CHEMIN_RACINE . '/public/css/pages/<nom>.css')` avec un chemin
  ABSOLU (pas de `__DIR__ . '/../../...'`), et renvoie l'URL relative du CSS s'il
  existe, sinon `null`. `$cssPage` reste une variable locale de `vue()` : comme
  `header.php` est inclus par un `require` à l'intérieur de cette méthode, il voit
  automatiquement cette variable sans qu'on ait besoin de la passer explicitement.
- **`Router.php`** — Lit `$_GET['route']`, sépare en `controleur/action`, transforme
  `admin-ajouter` (tiret, lisible dans une URL) en `adminAjouter` (camelCase, requis pour
  un nom de méthode PHP). Si le contrôleur, la classe ou la méthode n'existe pas :
  404. Pas de table de routes à tenir à jour : le nom de la classe et de la méthode sont
  déduits directement de l'URL, ce qui limite ce fichier à une cinquantaine de lignes
  pour toujours.

## `app/controllers/`

- **`AccueilController.php`** — Une seule méthode `index()`, affiche une vue provisoire.
  C'est la route par défaut (`Router::ROUTE_PAR_DEFAUT = 'accueil/index'`), donc
  `http://localhost/discountry/public/` sans paramètre tombe ici.
- **`ErreurController.php`** — Deux méthodes, appelées automatiquement par le Router
  (404) ou par `exigerRole()` (403), mais aussi accessibles en direct pour les tester
  (`?route=erreur/404`).
- **`DevController.php`** — **À supprimer avant la démo.** Appelle directement
  `Auth::connecter(0, 'admin_dev', 'admin')` : aucune requête SQL, aucun vrai compte.
  Choix volontaire pour respecter la consigne « pas d'inscription, pas de connexion » :
  dès que l'inscription/connexion réelle existera, ce fichier (et tout lien vers lui)
  doit disparaître. En attendant, la route ne répond qu'en local : elle compare
  `$_SERVER['REMOTE_ADDR']` à `127.0.0.1` / `::1` et renvoie une 404 (pas une 403, pour
  ne même pas laisser deviner que la route existe) sinon. Limite à connaître : si le
  site est un jour exposé derrière un proxy ou un load balancer, `REMOTE_ADDR` devient
  l'adresse du proxy, pas celle du visiteur — raison de plus pour supprimer ce fichier
  avant toute mise en ligne, cette protection n'étant qu'un filet pour le développement
  local.
- **`FaqController.php`** — Voir ARCHITECTURE.md §5 pour le détail méthode par méthode ;
  c'est le fichier à lire en premier pour comprendre tout le reste.
- **`VilleController.php`, `LieuController.php`, `ContactController.php`,
  `PagesController.php`** — Des pages "vides" pour les membres qui n'écrivent que du
  HTML/CSS (voir ARCHITECTURE.md §6 et `docs/GUIDE-DEBUTANT.md`). Chaque méthode ne fait
  que `$this->vue('mondossier/mavue')` : aucun modèle, aucun validateur, puisque ces
  pages n'ont pour l'instant que des données écrites en dur dans la vue.
  `PagesController` regroupe CGU et mentions légales (deux pages statiques très
  proches) plutôt que deux contrôleurs séparés pour un fichier chacun.

## `app/validators/FaqValidator.php`

Vérifie question (non vide, ≤ 255 caractères), réponse (non vide), ordre (entier ≥ 0,
vérifié avec `ctype_digit` plutôt que `is_numeric` pour refuser explicitement les
négatifs et les décimaux — `is_numeric('-1')` et `is_numeric('1.5')` renvoient tous les
deux `true`, ce qui aurait laissé passer des valeurs invalides pour un `ordre`).

## `app/models/FaqModel.php`

Cinq méthodes, chacune une requête préparée. Pourquoi des requêtes préparées partout,
même pour `lister()` qui n'a pas de paramètre : pure cohérence de style (toutes les
méthodes de tous les modèles se lisent pareil), même si ici `query()` aurait aussi été
sûr.

## `app/views/`

- **`layout/header.php` + `footer.php`** — Entourent chaque vue (voir
  `Controller::vue()`). Les polices Google Fonts sont chargées par un simple `<link>`
  dans le `<head>` : si la machine n'a pas internet, les polices de secours définies dans
  les variables CSS (`Georgia, serif` / `Arial, sans-serif`) prennent le relais sans rien
  casser. `header.php` ajoute un second `<link>` seulement `if ($cssPage !== null)` :
  c'est ce test, combiné au calcul fait dans `Controller::vue()`, qui permet à un
  débutant de ne jamais avoir à relier son CSS lui-même. `footer.php` pointe vers
  `?route=pages/cgu` et `?route=pages/mentions-legales` (pluriel, comme
  `PagesController`) — corrigé à l'occasion de ce chantier : ces liens pointaient encore
  vers `page/...` (singulier), un nom de route qui n'a jamais existé.
- **`faq/index.php`** — Chaque question dans `<details><summary>`, l'accordéon natif du
  navigateur : zéro JavaScript nécessaire pour ouvrir/fermer une question.
- **`faq/admin_liste.php` / `admin_form.php`** — Le formulaire d'ajout et de
  modification partagent la MÊME vue (`admin_form.php`), appelée avec des variables
  différentes (`$titreFormulaire`, `$routeFormulaire`, `$faq` déjà rempli ou vide) : pour
  éviter de dupliquer les mêmes champs dans deux fichiers.

## `public/css/style.css`

Variables CSS dans `:root` pour les couleurs et polices : un seul endroit à modifier si
la charte change, et une base directement réutilisable si l'équipe branche Bootstrap
plus tard (les variables resteraient valides, seules les classes utilitaires de
Bootstrap s'ajouteraient par-dessus). Une seule `@media (min-width: 768px)` : le CSS est
écrit pensé pour mobile d'abord (flex-wrap sur les menus), et cette unique règle ajuste
les grands écrans.

## `public/css/pages/`

Un fichier CSS vide par page "débutant" (`accueil.css`, `ville.css`, `lieu.css`,
`cgu.css`, `mentions-legales.css`, `contact.css`), créé dès maintenant pour que le
mécanisme automatique de `Controller::vue()` ait quelque chose à trouver (ou pas) sans
qu'un membre ait besoin de créer le fichier lui-même avant de commencer. Un fichier vide
ou absent ont exactement le même effet : aucun style supplémentaire, le gabarit n'en
souffre pas.

## `docs/GUIDE-DEBUTANT.md`

Écrit pour quelqu'un qui n'a jamais codé : où est son fichier, quelle adresse ouvrir, un
exemple complet (HTML + CSS + image avec `asset()`), les 4 règles (contenu seul, CSS
dans son fichier, variables de `style.css`, données en dur), et la recette Git en 5
commandes. Volontairement séparé d'`ARCHITECTURE.md` (qui s'adresse à toute l'équipe, y
compris ceux qui touchent au PHP) pour ne pas noyer un débutant dans des règles qui ne
le concernent pas encore (SQL, CSRF, rôles...).

## `public/index.php`

Trois étapes avant de rendre la main au Router : `session_start()`, chargement de
`fonctions.php` et `constantes.php`, puis un `spl_autoload_register` qui cherche une
classe par son nom dans `app/core/`, `app/controllers/`, `app/models/`,
`app/validators/`, `app/services/`, dans cet ordre. Pas de Composer : cet autoload fait
à la main exactement ce que ferait `composer dump-autoload`, en une dizaine de lignes
lisibles.

## Sécurité — récapitulatif pour l'oral

| Risque | Protection mise en place | Où |
|---|---|---|
| XSS (injection HTML/JS dans la page) | `e()` autour de chaque donnée affichée | toutes les vues |
| Injection SQL | Requêtes préparées uniquement | tous les modèles |
| CSRF (formulaire déclenché depuis un autre site) | Jeton en session, vérifié à chaque POST via `Controller::exigerCsrf()` | `Auth::jetonCsrf()` / `jetonCsrfValide()`, `Controller.php` |
| Mot de passe en clair en base | `password_hash()` / `password_verify()` | `Auth.php` |
| Fixation de session | `session_regenerate_id(true)` à la connexion | `Auth::connecter()` |
| Accès à une page réservée | `exigerRole()` en première ligne du contrôleur | chaque contrôleur backoffice |
| Route de développement accessible depuis l'extérieur | Restriction à `REMOTE_ADDR` local (404 sinon) | `DevController.php` |
| Exécution de PHP uploadé | `.htaccess` qui bloque les `.php` dans `uploads/` | `public/uploads/.htaccess` |
| Lecture de `config/database.php` par le navigateur | `.htaccess` qui bloque tout accès | `app/`, `config/`, `sql/`, `prompts/` |
