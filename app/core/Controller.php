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

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $cheminVue . '.php';
        require __DIR__ . '/../views/layout/footer.php';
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
