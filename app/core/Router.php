<?php
/**
 * Routeur très simple : lit le paramètre ?route=controleur/action, trouve le
 * contrôleur et la méthode correspondants, et les appelle.
 *
 * Pas de réécriture d'URL : les adresses du site ressemblent à
 *   index.php?route=faq/index
 *   index.php?route=faq/admin-ajouter
 */
class Router
{
    private const ROUTE_PAR_DEFAUT = 'accueil/index';

    public static function distribuer(): void
    {
        $route = $_GET['route'] ?? self::ROUTE_PAR_DEFAUT;

        // "faq/admin-ajouter" -> ['faq', 'admin-ajouter']
        $morceaux = explode('/', $route, 2);
        $nomControleur = $morceaux[0];
        $nomAction = $morceaux[1] ?? 'index';

        // "admin-ajouter" -> "adminAjouter" (une action peut avoir un tiret dans l'URL,
        // mais les méthodes PHP sont en camelCase).
        $nomAction = lcfirst(str_replace('-', '', ucwords($nomAction, '-')));

        $nomClasseControleur = ucfirst($nomControleur) . 'Controller';
        $cheminFichier = __DIR__ . '/../controllers/' . $nomClasseControleur . '.php';

        if (!is_file($cheminFichier)) {
            self::afficherErreur404();
            return;
        }

        require_once $cheminFichier;

        if (!class_exists($nomClasseControleur)) {
            self::afficherErreur404();
            return;
        }

        $controleur = new $nomClasseControleur();

        if (!method_exists($controleur, $nomAction)) {
            self::afficherErreur404();
            return;
        }

        $controleur->$nomAction();
    }

    private static function afficherErreur404(): void
    {
        require_once __DIR__ . '/../controllers/ErreurController.php';
        (new ErreurController())->erreur404();
    }
}
