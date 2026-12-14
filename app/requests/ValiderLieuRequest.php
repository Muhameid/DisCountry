
<?php
/**
 * Validation du formulaire de validation d'une proposition.
 */
class ValiderLieuRequest extends Request
{
    protected function regles(): void
    {
        $this->obligatoire('id_lieu');
        $this->entier('id_lieu', min: 1);
    }
}
