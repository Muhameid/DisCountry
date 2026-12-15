
<?php
/**
 * REGLES des formulaires de traitement des revendications.
 *
 * Les identifiants sont obligatoires et doivent etre des entiers positifs.
 * Le motif est obligatoire uniquement lors d'un refus.
 */
class RevendicationRequest extends Request
{
    protected function regles(): void
    {
        $this->obligatoire('id_utilisateur', "L'identifiant du membre est obligatoire.");
        $this->entier('id_utilisateur', min: 1);

        $this->obligatoire('id_lieu', "L'identifiant du lieu est obligatoire.");
        $this->entier('id_lieu', min: 1);

        // Le motif est facultatif dans les données reçues :
        // le contrôleur vérifiera sa présence pour une demande de refus.
        $this->longueurMax('motif', 255);
    }
}
