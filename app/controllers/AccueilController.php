<?php

/**
 * CONTROLEUR de la page d'accueil.
 *
 * Recupere les lieux visibles et les organise par categorie.
 */
class AccueilController extends Controller
{
    public function index(): void
    {
        $modele = new LieuModel();

        // Categories affichees sur la page d'accueil.
        $types = ['Manger', 'Voir', 'Faire', 'Sortir'];

        $lieuxParType = [];

        foreach ($types as $type) {
            $lieuxParType[$type] = $modele->listerParType($type);
        }

        rendreVue('accueil/index', [
            'titre' => 'Accueil - DisCountry',
            'css' => 'accueil',
            'lieuxParType' => $lieuxParType,
        ]);
    }
}
