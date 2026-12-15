
<?php
/**
 * MODELE des revendications de lieux.
 *
 * Une revendication est identifiee par deux cles :
 * id_utilisateur et id_lieu.
 *
 * Les decisions et leur journalisation sont executees dans
 * une seule transaction afin de garantir leur coherence.
 */
class RevendicationModel
{
    /**
     * Liste les revendications en attente.
     * Retourne les informations du demandeur et du lieu.
     */
    public function listerEnAttente(): array
    {
        $requete = db()->prepare(
            'SELECT
                r.id_utilisateur,
                r.id_lieu,
                r.preuve,
                r.date_demande,
                u.pseudo,
                u.nom AS nom_utilisateur,
                u.prenom,
                u.email,
                l.nom AS nom_lieu,
                l.adresse
             FROM revendique r
             INNER JOIN utilisateur u
                ON u.id_utilisateur = r.id_utilisateur
             INNER JOIN lieu l
                ON l.id_lieu = r.id_lieu
             WHERE r.statut = :statut
             ORDER BY r.date_demande ASC'
        );

        $requete->execute(['statut' => 'en_attente']);

        return $requete->fetchAll();
    }
        /**
     * Retrouve le chemin du justificatif d'une revendication.
     *
     * La revendication est identifiee par ses deux cles.
     */
    public function trouverPreuve(int $idUtilisateur, int $idLieu): ?string
    {
        $requete = db()->prepare(
            'SELECT preuve
             FROM revendique
             WHERE id_utilisateur = :utilisateur
               AND id_lieu = :lieu'
        );

        $requete->execute([
            'utilisateur' => $idUtilisateur,
            'lieu' => $idLieu,
        ]);

        $preuve = $requete->fetchColumn();

        return $preuve !== false ? (string) $preuve : null;
    }
    /**
     * Accepte une revendication et inscrit la decision dans le journal.
     *
     * @return bool true si la revendication a ete traitee.
     */
    public function accepter(int $idUtilisateur, int $idLieu, int $idModerateur): bool
    {
        $pdo = db();
        $pdo->beginTransaction();

        try {
            $requete = $pdo->prepare(
                'UPDATE revendique
                 SET statut = :statut,
                     id_moderateur = :moderateur,
                     date_decision = NOW(),
                     motif = NULL
                 WHERE id_utilisateur = :utilisateur
                   AND id_lieu = :lieu
                   AND statut = :attente'
            );

            $requete->execute([
                'statut'       => 'acceptee',
                'moderateur'   => $idModerateur,
                'utilisateur'  => $idUtilisateur,
                'lieu'         => $idLieu,
                'attente'      => 'en_attente',
            ]);

            if ($requete->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }

            $this->journaliser(
                $pdo,
                'accepter_revendication',
                null,
                $idModerateur,
                $idLieu,
                $idUtilisateur
            );

            $pdo->commit();

            return true;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $exception;
        }
    }

    /**
     * Refuse une revendication et inscrit la decision dans le journal.
     *
     * @return bool true si la revendication a ete traitee.
     */
    public function refuser(
        int $idUtilisateur,
        int $idLieu,
        int $idModerateur,
        string $motif
    ): bool {
        $pdo = db();
        $pdo->beginTransaction();

        try {
            $requete = $pdo->prepare(
                'UPDATE revendique
                 SET statut = :statut,
                     id_moderateur = :moderateur,
                     date_decision = NOW(),
                     motif = :motif
                 WHERE id_utilisateur = :utilisateur
                   AND id_lieu = :lieu
                   AND statut = :attente'
            );

            $requete->execute([
                'statut'       => 'refusee',
                'moderateur'   => $idModerateur,
                'motif'        => $motif,
                'utilisateur'  => $idUtilisateur,
                'lieu'         => $idLieu,
                'attente'      => 'en_attente',
            ]);

            if ($requete->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }

            $this->journaliser(
                $pdo,
                'refuser_revendication',
                $motif,
                $idModerateur,
                $idLieu,
                $idUtilisateur
            );

            $pdo->commit();

            return true;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $exception;
        }
    }

    /**
     * Ajoute une decision au journal de moderation.
     *
     * Cette methode est privee et utilise la transaction en cours.
     */
    private function journaliser(
        PDO $pdo,
        string $action,
        ?string $motif,
        int $idModerateur,
        int $idLieu,
        int $idUtilisateurCible
    ): void {
        $requete = $pdo->prepare(
            'INSERT INTO journal_moderation
                (action, motif, id_moderateur, id_lieu, id_utilisateur_cible)
             VALUES
                (:action, :motif, :moderateur, :lieu, :utilisateur)'
        );

        $requete->execute([
            'action'       => $action,
            'motif'        => $motif,
            'moderateur'   => $idModerateur,
            'lieu'         => $idLieu,
            'utilisateur'  => $idUtilisateurCible,
        ]);
    }
}
