<?php
/**
 * LE SOMMAIRE DU SITE : toutes les pages qui existent, et qui s'en occupe.
 *
 *   'adresse'  =>  ['NomDuController', 'nomDeLaMethode'],
 *
 * L'adresse se tape après "?route=" :
 *   http://localhost/discountry/public/?route=faq   ->   FaqController, méthode index()
 *
 * Une page qui n'est pas dans cette liste N'EXISTE PAS (erreur 404) : personne ne peut
 * appeler une méthode qu'on n'a pas volontairement listée ici.
 *
 * Pour ajouter une page : une ligne ici, une méthode dans le contrôleur, une vue.
 */

$routes = [
    // --- Pages publiques -----------------------------------------------------
    'accueil'           => ['AccueilController', 'index'],   // Maëlle
    'recherche'         => ['RechercheController', 'index'],        // Maëlle    
    'villes'            => ['VilleController', 'index'],     // Timothy
    'ville'             => ['VilleController', 'voir'],      // Timothy - page d'une ville
    'lieux'             => ['LieuController', 'index'],      // Olivier
    'lieu'              => ['LieuController', 'voir'],       // Olivier - fiche individuelle
    'lieu/avis'         => ['AvisController', 'ajouter'],    // Olivier - ajout d'un avis
    'lieu/signaler'     => ['SignalementController', 'signaler'],
    'faq'               => ['FaqController', 'index'],
    'contact'           => ['ContactController', 'index'],   // Patricia
    'cgu'               => ['PageController', 'cgu'],        // Patricia
    'mentions-legales'  => ['PageController', 'mentionsLegales'], // Patricia
    'connexion'         => ['CompteController', 'connexion'], // Mouhammed
    'inscription'       => ['CompteController', 'inscription'], // Mouhammed
    'deconnexion'       => ['CompteController', 'deconnexion'], // Mouhammed
    'mot-de-passe-oublie'               => ['CompteController', 'motDePasseOublie'],
    'mot-de-passe-oublie/reinitialiser' => ['CompteController', 'reinitialiserMotDePasse'],
    'profil'                 => ['ProfilController', 'index'],            // Mouhammed
    'profil/infos'            => ['ProfilController', 'modifierInfos'],    // formulaire POST
    'profil/mot-de-passe'     => ['ProfilController', 'modifierMotDePasse'], // formulaire POST
    'profil/favori/retirer'   => ['ProfilController', 'retirerFavori'],    // formulaire POST

    // --- Backoffice (chaque méthode commence par $this->exigerRole(...)) ------
    'admin/faq'           => ['FaqController', 'adminListe'],
    'admin/journal'       => ['JournalController', 'adminListe'],
    'admin/faq/ajouter'   => ['FaqController', 'adminAjouter'],
    'admin/faq/modifier'  => ['FaqController', 'adminModifier'],   // + &id=…
    'admin/faq/supprimer' => ['FaqController', 'adminSupprimer'],  // formulaire POST uniquement

    'proposer'          => ['PropositionController', 'ajouter'],

    // --- Modération des propositions de lieux (Olivier) -----------------------
    'moderation/propositions'          => ['ModerationController', 'propositions'],
    'moderation/propositions/valider'  => ['ModerationController', 'valider'],  // formulaire POST
    'moderation/propositions/refuser'  => ['ModerationController', 'refuser'],  // formulaire POST

    // --- Backoffice étiquettes (Cédric) ----------------------------------------
    'admin/etiquettes'            => ['EtiquetteController', 'adminListe'],
    'admin/etiquettes/supprimer'  => ['EtiquetteController', 'adminSupprimer'], // formulaire POST

    // --- Backoffice lieux célèbres (Cédric) ------------------------------------
    'admin/lieux'           => ['LieuAdminController', 'adminListe'],
    'admin/lieux/ajouter'   => ['LieuAdminController', 'adminAjouter'],
    'admin/lieux/modifier'  => ['LieuAdminController', 'adminModifier'],
    'admin/lieux/activer'   => ['LieuAdminController', 'adminActiver'], // formulaire POST
];

// --- Route de test, en local UNIQUEMENT ------------------------------------------
// Connecte le premier compte admin de la base, sans page de connexion.
// Elle n'existe que si MODE_DEV vaut true ET que la requête vient de l'ordinateur
// lui-même (127.0.0.1) : un autre ordinateur du réseau ne peut pas s'en servir.
$depuisCetOrdinateur = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);

if (MODE_DEV && $depuisCetOrdinateur) {
    $routes['dev/connexion-admin']  = ['DevController', 'connexionAdmin'];
    $routes['dev/deconnexion']      = ['DevController', 'deconnexion'];
}

return $routes;
