<?php
/**
 * Fonctions utilitaires disponibles partout dans le projet.
 */

/**
 * Échappe une valeur avant de l'afficher dans une vue, pour empêcher les failles XSS.
 * RÈGLE D'OR : toute donnée affichée dans du HTML doit passer par e().
 *
 * Exemple dans une vue :
 *   <p><?= e($faq['question']) ?></p>
 */
function e(?string $valeur): string
{
    return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Construit l'URL d'un fichier placé dans public/ (une image de public/img/, par
 * exemple), quel que soit le nom du dossier d'installation sous XAMPP.
 *
 * $_SERVER['SCRIPT_NAME'] vaut toujours le chemin de public/index.php vu depuis la
 * racine du site (ex. "/discountry/public/index.php"), que l'URL affiche "index.php"
 * ou non (répertoire servi via DirectoryIndex) : dirname() en retire "index.php" et
 * donne la même base que le lien relatif "css/style.css" utilisé dans header.php.
 *
 * Exemple dans une vue :
 *   <img src="<?= e(asset('img/lyon.jpg')) ?>" alt="Lyon">
 */
function asset(string $chemin): string
{
    static $baseUrl = null;

    if ($baseUrl === null) {
        $baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    }

    return $baseUrl . '/' . ltrim($chemin, '/');
}
