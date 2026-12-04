<?php
/**
 * Classe de base pour tous les contrôleurs.
 * Un contrôleur reçoit la requête, appelle un modèle si besoin, puis affiche une vue.
 * Il ne contient JAMAIS de HTML ni de SQL directement.
 */
abstract class Controller
{
    /**
     * Affiche une vue à l'intérieur du gabarit commun (en-tête + pied de page).
     *
     * @param string $cheminVue Chemin relatif à app/views/, sans l'extension .php
     *                          (ex. "faq/index").
     * @param array  $donnees   Variables à rendre disponibles dans la vue.
     */
    protected function vue(string $cheminVue, array $donnees = []): void
    {
        // extract() transforme ['question' => 'Comment ...'] en une variable $question
        // directement utilisable dans le fichier de vue.
        extract($donnees);

        $messagesFlash = Flash::lireEtEffacer();

        // CSS propre à la page, chargé automatiquement par header.php s'il existe (voir
        // $cssPage ci-dessous) : un débutant qui écrit dans public/css/pages/ville.css
        // n'a rien à relier lui-même. Si le fichier n'existe pas encore, $cssPage reste
        // null et header.php n'affiche simplement aucun <link> de plus.
        $cssPage = $this->cheminCssPage($cheminVue);

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $cheminVue . '.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * Déduit le nom du fichier CSS d'une page à partir du chemin de sa vue, et renvoie
     * son URL relative à public/ s'il existe sur le disque, sinon null.
     *
     * Règle : "ville/index" -> "ville.css" (nom du dossier, car le fichier s'appelle
     * index) ; "pages/mentions-legales" -> "mentions-legales.css" (nom du fichier,
     * car ce n'est pas "index").
     */
    private function cheminCssPage(string $cheminVue): ?string
    {
        $segments = explode('/', $cheminVue);
        $nomFichier = array_pop($segments);
        $nomDossier = $segments === [] ? $nomFichier : implode('/', $segments);
        $nomCss = $nomFichier === 'index' ? $nomDossier : $nomFichier;

        // Chemin ABSOLU construit depuis la constante CHEMIN_RACINE (pas de __DIR__ .
        // '/../../...' relatif), pour vérifier si le fichier existe réellement sur le
        // disque avant d'en proposer l'URL.
        $cheminDisque = CHEMIN_RACINE . '/public/css/pages/' . $nomCss . '.css';

        return is_file($cheminDisque) ? 'css/pages/' . $nomCss . '.css' : null;
    }

    /**
     * Bloque l'accès à la page si l'utilisateur n'est pas connecté avec l'un des rôles
     * autorisés, et affiche une erreur 403 à la place.
     *
     * Exemple : $this->exigerRole('admin');
     *
     * @param string|string[] $rolesAutorises Un code de rôle, ou un tableau de codes.
     */
    protected function exigerRole(string|array $rolesAutorises): void
    {
        $rolesAutorises = (array) $rolesAutorises;

        if (!Auth::estConnecte() || !in_array(Auth::role(), $rolesAutorises, true)) {
            $this->afficherErreur(403);
            exit;
        }
    }

    /**
     * Bloque l'exécution si le POST reçu n'a pas le bon jeton CSRF, et affiche une 403
     * à la place. À appeler avant toute action qui écrit en base (ajout, modification,
     * suppression).
     *
     * Exemple : $this->exigerCsrf();
     */
    protected function exigerCsrf(): void
    {
        if (!Auth::jetonCsrfValide($_POST['jeton_csrf'] ?? null)) {
            $this->afficherErreur(403);
            exit;
        }
    }

    /**
     * Affiche une page d'erreur (403 ou 404) avec le bon code HTTP.
     */
    protected function afficherErreur(int $codeHttp): void
    {
        http_response_code($codeHttp);
        $this->vue('erreurs/' . $codeHttp);
    }

    /**
     * Redirige le navigateur vers une autre route et arrête le script.
     * Exemple : $this->rediriger('faq/admin-liste');
     */
    protected function rediriger(string $route): never
    {
        header('Location: ?route=' . $route);
        exit;
    }
}
