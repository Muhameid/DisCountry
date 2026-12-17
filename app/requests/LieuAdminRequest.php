<?php
// Règles du formulaire admin d'un lieu (ajouter un célèbre ou modifier un lieu)
class LieuAdminRequest extends Request
{
    protected function regles(): void
    {
        $this->obligatoire('nom', 'Donnez le nom du lieu.');
        $this->longueurMax('nom', 150);

        $this->obligatoire('adresse', "Indiquez l'adresse.");
        $this->longueurMax('adresse', 255);

        $this->obligatoire('id_ville', 'Choisissez une ville.');
        $this->entier('id_ville', min: 1);

        if (empty($_POST['types'])) {
            $this->ajouterErreur('types', 'Choisissez au moins un type.');
        }

        $this->longueurMax('prix', 50);
        $this->longueurMax('horaires', 255);
        $this->longueurMax('lien_officiel', 255);

        // Le choix célèbre / pépite n'existe que dans le formulaire de modification
        if ($this->get('statut') !== '') {
            $this->dansListe('statut', ['celebre', 'pepite']);
        }
    }
}
