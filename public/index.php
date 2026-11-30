<?php
/**
 * Point d'entrée UNIQUE du site. Toute requête passe par ce fichier, qui :
 *  1. démarre la session ;
 *  2. charge les fonctions globales et les constantes ;
 *  3. déclare l'autoload (charge automatiquement chaque classe quand on en a besoin) ;
 *  4. confie la suite au Router.
 *
 * Pas de réécriture d'URL : les adresses ressemblent à index.php?route=faq/index
 */

session_start();

require __DIR__ . '/../app/core/fonctions.php';
require __DIR__ . '/../config/constantes.php';

/**
 * Autoload très simple : quand PHP rencontre une classe inconnue (ex. "FaqModel"),
 * cette fonction cherche un fichier du même nom dans chacun des dossiers de app/.
 */
spl_autoload_register(function (string $nomClasse): void {
    $dossiers = ['core', 'controllers', 'models', 'validators', 'services'];

    foreach ($dossiers as $dossier) {
        $chemin = __DIR__ . '/../app/' . $dossier . '/' . $nomClasse . '.php';

        if (is_file($chemin)) {
            require $chemin;
            return;
        }
    }
});

Router::distribuer();
