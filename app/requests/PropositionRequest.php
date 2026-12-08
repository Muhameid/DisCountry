<?php
// Règles du formulaire « Proposer une pépite »
class PropositionRequest extends Request
{
    protected function regles(): void
    {
        $this->obligatoire('nom', 'Donnez le nom du lieu.');
        $this->longueurMax('nom', 150);

        $this->obligatoire('adresse', "Indiquez l'adresse.");
        $this->longueurMax('adresse', 255);

        $this->obligatoire('id_ville', 'Choisissez une ville.');
        $this->entier('id_ville', min: 1);

        // Au moins une case « type » cochée
        if (empty($_POST['types'])) {
            $this->ajouterErreur('types', 'Choisissez au moins un type.');
        }

        $this->longueurMax('prix', 50);
        $this->longueurMax('horaires', 255);
    }
}
