<?php
/**
 * CONFIGURATION DU SITE — le seul fichier à adapter d'un ordinateur à l'autre.
 *
 * Ce fichier n'est jamais accessible depuis le navigateur : tout le dossier app/ est
 * interdit par app/.htaccess. Seul public/index.php le charge, avec require.
 */

// ---------------------------------------------------------------------------
//  Mode développement
// ---------------------------------------------------------------------------
// true  = on travaille en local : les erreurs PHP s'affichent en détail à l'écran,
//         et la route de test "dev/connexion-admin" est disponible.
// false = démonstration ou mise en ligne : aucune erreur technique n'est montrée au
//         visiteur (il voit une page "500" propre), et la route de test disparaît.
// À PASSER À false AVANT LA DÉMO DU 18/12.
const MODE_DEV = true;

// ---------------------------------------------------------------------------
//  Base de données (réglages par défaut de XAMPP : root sans mot de passe)
// ---------------------------------------------------------------------------
// Ne jamais commit ce fichier avec un vrai mot de passe dedans.
const BDD_HOTE         = 'localhost';
$nomBase = getenv('DISCOUNTRY_BDD_NOM');
define('BDD_NOM', $nomBase !== false && $nomBase !== '' ? $nomBase : 'discountry');
const BDD_UTILISATEUR  = 'root';
const BDD_MOT_DE_PASSE = '';

// ---------------------------------------------------------------------------
//  Règles métier (un seul endroit à modifier si un seuil change)
// ---------------------------------------------------------------------------
// Modération : à partir de combien d'avis un lieu est-il assez noté pour être surveillé ?
const SEUIL_ALERTE_NB_AVIS = 10;

// Modération : à partir de quel pourcentage d'avis négatifs alerte-t-on un modérateur ?
const SEUIL_ALERTE_POURCENTAGE_NEGATIF = 50;

// Modération : au-delà de combien de signalements en 24h un lieu est-il mis en alerte ?
const SEUIL_ALERTE_SIGNALEMENTS_24H = 5;

// ---------------------------------------------------------------------------
//  Envoi d'e-mails (mot de passe oublié)
// ---------------------------------------------------------------------------
const SMTP_HOTE = 'sandbox.smtp.mailtrap.io'; // à remplacer par un vrai SMTP avant la démo du 18/12
const SMTP_PORT = 2525;
const SMTP_UTILISATEUR = ''; // identifiants SMTP à renseigner
const SMTP_MOT_DE_PASSE = '';
const SMTP_EXPEDITEUR = 'no-reply@discountry.fr';
const SMTP_EXPEDITEUR_NOM = 'Discountry';
