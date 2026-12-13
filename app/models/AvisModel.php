
<?php
/**
 * MODELE des avis sur les lieux.
 *
 * Toutes les requetes SQL relatives aux avis sont centralisees ici.
 */
class AvisModel
{
    public function avisExiste(int $idUtilisateur, int $idLieu): bool
    {
        $requete = db()->prepare(
            'SELECT COUNT(*)
             FROM evalue
             WHERE id_utilisateur = :id_utilisateur
               AND id_lieu = :id_lieu'
        );

        $requete->execute([
            'id_utilisateur' => $idUtilisateur,
            'id_lieu' => $idLieu,
        ]);

        return (int) $requete->fetchColumn() > 0;
    }

    public function estProprietaire(int $idUtilisateur, int $idLieu): bool
    {
        $requete = db()->prepare(
            'SELECT COUNT(*)
             FROM revendique
             WHERE id_utilisateur = :id_utilisateur
               AND id_lieu = :id_lieu
               AND statut = \'acceptee\''
        );

        $requete->execute([
            'id_utilisateur' => $idUtilisateur,
            'id_lieu' => $idLieu,
        ]);

        return (int) $requete->fetchColumn() > 0;
    }

    /**
     * Enregistre l'avis et ses photos dans une transaction.
     *
     * @param array $photos Chemins relatifs des photos deja deplacees.
     */
    public function ajouterAvecPhotos(
        int $idUtilisateur,
        int $idLieu,
        array $avis,
        array $photos
    ): void {
        $pdo = db();
        $pdo->beginTransaction();

        try {
            $requete = $pdo->prepare(
                'INSERT INTO evalue (
                    id_utilisateur,
                    id_lieu,
                    note,
                    commentaire,
                    date_visite
                ) VALUES (
                    :id_utilisateur,
                    :id_lieu,
                    :note,
                    :commentaire,
                    :date_visite
                )'
            );

            $requete->execute([
                'id_utilisateur' => $idUtilisateur,
                'id_lieu' => $idLieu,
                'note' => (int) $avis['note'],
                'commentaire' => $avis['commentaire'] !== ''
                    ? $avis['commentaire']
                    : null,
                'date_visite' => $avis['date_visite'] !== ''
                    ? $avis['date_visite']
                    : null,
            ]);

            $requetePhoto = $pdo->prepare(
                'INSERT INTO photo_lieu (
                    chemin,
                    ordre,
                    visible,
                    id_lieu,
                    id_utilisateur
                ) VALUES (
                    :chemin,
                    :ordre,
                    TRUE,
                    :id_lieu,
                    :id_utilisateur
                )'
            );

            foreach ($photos as $ordre => $chemin) {
                $requetePhoto->execute([
                    'chemin' => $chemin,
                    'ordre' => $ordre,
                    'id_lieu' => $idLieu,
                    'id_utilisateur' => $idUtilisateur,
                ]);
            }

            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $exception;
        }
    }
}
