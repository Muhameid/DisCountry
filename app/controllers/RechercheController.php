<?php
/**
 * CONTROLEUR de la recherche par mot-cle.
 *
 * Recupere le mot-cle, lance la recherche et affiche les resultats.
 */
class RechercheController extends Controller
{
    public function index(): void
    {
        // Recupere le mot-cle transmis dans l'URL.
        $motCle = isset($_GET['q']) && is_string($_GET['q'])
            ? trim($_GET['q'])
            : '';

        $resultats = [];

        // Ne lance la recherche que si un mot-cle a ete saisi.
        if ($motCle !== '') {
            $modele = new LieuModel();
            $resultats = $modele->rechercher($motCle);
        }

        $this->afficher('recherche/index', [
            'motCle' => $motCle,
            'resultats' => $resultats,
        ], titre: 'Résultats de recherche', css: 'accueil');
    }
}