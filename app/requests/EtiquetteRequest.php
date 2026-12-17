<?php
// Règles du formulaire d'ajout d'une étiquette
class EtiquetteRequest extends Request
{
    protected function regles(): void
    {
        $this->obligatoire('libelle', 'Le nom de l\'étiquette est obligatoire.');
        $this->longueurMax('libelle', 50); // colonne VARCHAR(50)

        if ((new EtiquetteModel())->existe($this->get('libelle'))) {
            $this->ajouterErreur('libelle', 'Cette étiquette existe déjà.');
        }
    }
}
