<?php
/**
 * RÈGLES du formulaire FAQ (utilisé pour l'ajout ET la modification).
 * C'est l'exemple de référence : à copier pour tout nouveau formulaire.
 *
 * Une règle par ligne. Les règles disponibles sont listées dans app/Request.php :
 *   obligatoire, longueurMax, longueurMin, email, entier, dansListe, identique.
 *
 * C'est ICI que se fait la vraie vérification. Le "required" du HTML n'est qu'un confort
 * (n'importe qui peut le retirer depuis son navigateur), et les contraintes de la base
 * ne sont qu'un dernier filet de sécurité, avec des messages illisibles pour l'utilisateur.
 */
class FaqRequest extends Request
{
    protected function regles(): void
    {
        $this->obligatoire('question', 'La question est obligatoire.');
        $this->longueurMax('question', 255);   // colonne VARCHAR(255)

        $this->obligatoire('reponse', 'La réponse est obligatoire.');

        $this->obligatoire('ordre', "L'ordre est obligatoire.");
        $this->entier('ordre', min: 0, max: 32767);   // colonne SMALLINT : 32 767 au maximum
    }
}
