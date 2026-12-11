<?php
// Table lieu (et lieu_type pour les types d'un lieu)
class LieuModel
{
    // Ajoute une pépite proposée par un membre. Elle part « en attente » (valeur par défaut de la base).
    // Renvoie l'id du nouveau lieu.
    public function ajouterPepite(array $pepite, int $idProposeur): int
    {
        $requete = db()->prepare(
            "INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, id_ville, id_proposeur)
             VALUES (:nom, 'pepite', :adresse, :description, :conseil, :prix, :horaires, :id_ville, :id_proposeur)"
        );
        $requete->execute([
            'nom'          => $pepite['nom'],
            'adresse'      => $pepite['adresse'],
            'description'  => $pepite['description'] ?: null, // champ vide -> NULL dans la base
            'conseil'      => $pepite['conseil'] ?: null,
            'prix'         => $pepite['prix'] ?: null,
            'horaires'     => $pepite['horaires'] ?: null,
            'id_ville'     => (int) $pepite['id_ville'],
            'id_proposeur' => $idProposeur,
        ]);

        return (int) db()->lastInsertId();
    }

    // Relie un lieu à un type (Manger, Voir, Faire, Sortir)
    public function ajouterType(int $idLieu, int $idType): void
    {
        $requete = db()->prepare('INSERT INTO lieu_type (id_lieu, id_type) VALUES (:id_lieu, :id_type)');
        $requete->execute(['id_lieu' => $idLieu, 'id_type' => $idType]);
    }

    // Ajoute une photo à un lieu (le fichier est déjà copié dans public/uploads)
    public function ajouterPhoto(int $idLieu, string $chemin, int $idUtilisateur): void
    {
        $requete = db()->prepare(
            'INSERT INTO photo_lieu (chemin, id_lieu, id_utilisateur) VALUES (:chemin, :id_lieu, :id_utilisateur)'
        );
        $requete->execute(['chemin' => $chemin, 'id_lieu' => $idLieu, 'id_utilisateur' => $idUtilisateur]);
    }
}
