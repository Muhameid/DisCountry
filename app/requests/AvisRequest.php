
<?php
/**
 * REGLES de validation du formulaire d'ajout d'un avis.
 */
class AvisRequest extends Request
{
    protected function regles(): void
    {
        // Note obligatoire : entier entre 1 et 5.
        $this->obligatoire('note', 'La note est obligatoire.');
        $this->entier('note', min: 1, max: 5);

        // Commentaire facultatif.
        $this->longueurMax(
            'commentaire',
            5000,
            'Le commentaire ne doit pas depasser 5000 caracteres.'
        );

        // Date de visite facultative.
        $date = $this->get('date_visite');

        if ($date !== '') {
            $dateValide = DateTime::createFromFormat('!Y-m-d', $date);

            if (
                $dateValide === false
                || $dateValide->format('Y-m-d') !== $date
            ) {
                $this->ajouterErreur(
                    'date_visite',
                    'La date de visite est invalide.'
                );
            } elseif ($date > date('Y-m-d')) {
                $this->ajouterErreur(
                    'date_visite',
                    'La date de visite ne peut pas etre dans le futur.'
                );
            }
        }
    }
}
