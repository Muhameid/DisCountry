
<?php
/**
 * Validation du formulaire de refus d'une proposition.
 */
class RefuserLieuRequest extends Request
{
    protected function regles(): void
    {
        $this->obligatoire('id_lieu');
        $this->entier('id_lieu', min: 1);

        $this->obligatoire('motif');
        $this->longueurMax('motif', 255);

        $this->dansListe('motif', [
            'doublon',
            'lieu inexistant',
            'publicité',
            'hors règle',
            'photos inadaptées',
        ]);
    }
}
