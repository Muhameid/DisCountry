<?php
/** Page d'accueil (Maëlle). Contenu à écrire dans app/views/accueil/index.php. */
class AccueilController extends Controller
{
    public function index(): void
    {
        $modele = new LieuModel();
        $types = ['Manger', 'Voir', 'Faire', 'Sortir'];
        $lieuxParType = [];

        foreach ($types as $type) {
            $lieuxParType[$type] = $modele->listerParType($type);
        }

        $this->afficher(
            'accueil/index',
            ['lieuxParType' => $lieuxParType],
            titre: 'Accueil - DisCountry',
            css: 'accueil',
            theme: 'verre'
        );
    }
}
