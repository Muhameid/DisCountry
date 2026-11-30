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
