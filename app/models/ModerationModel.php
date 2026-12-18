<?php
/**
 * MODELE de la moderation des propositions de lieux.
 *
 * Toutes les requetes SQL de moderation sont centralisees ici.
 */
class ModerationModel
{
    /**
     * Recupere toutes les propositions en attente.
     *
     * Chaque proposition contient egalement ses photos et ses types.
     */
    public function listerPropositions(): array
    {
        $requete = db()->prepare(
            'SELECT
                l.id_lieu,
                l.nom,
                l.statut,
                l.adresse,
                l.description,
                l.conseil,
                l.prix,
                l.horaires,
                l.lien_officiel,
                l.decision,
                l.date_decision,
                l.motif,
                v.nom AS ville,
                u.pseudo AS pseudo_proposeur
             FROM lieu l
             INNER JOIN ville v
                ON v.id_ville = l.id_ville
             LEFT JOIN utilisateur u
                ON u.id_utilisateur = l.id_proposeur
             WHERE l.decision = \'en_attente\'
             ORDER BY l.id_lieu ASC'
        );

        $requete->execute();
        $propositions = $requete->fetchAll();

        if ($propositions === []) {
            return [];
        }

        // Initialisation des photos et des types de chaque proposition.
        $index = [];

        foreach ($propositions as $i => $proposition) {
            $propositions[$i]['photos'] = [];
            $propositions[$i]['types'] = [];
            $index[$proposition['id_lieu']] = $i;
        }

        // Recuperation de toutes les photos des propositions en attente.
        $requetePhotos = db()->prepare(
            'SELECT
                p.id_lieu,
                p.chemin,
                p.ordre
             FROM photo_lieu p
             INNER JOIN lieu l ON l.id_lieu = p.id_lieu
             WHERE l.decision = \'en_attente\'
               AND p.visible = TRUE
             ORDER BY p.ordre, p.id_photo'
        );

        $requetePhotos->execute();

        foreach ($requetePhotos->fetchAll() as $photo) {
            $idLieu = $photo['id_lieu'];

            if (isset($index[$idLieu])) {
                $propositions[$index[$idLieu]]['photos'][] = $photo;
            }
        }

        // Recuperation de tous les types des propositions en attente.
        $requeteTypes = db()->prepare(
            'SELECT
                lt.id_lieu,
                t.libelle
             FROM lieu_type lt
             INNER JOIN type_lieu t ON t.id_type = lt.id_type
             INNER JOIN lieu l ON l.id_lieu = lt.id_lieu
             WHERE l.decision = \'en_attente\'
             ORDER BY t.libelle'
        );

        $requeteTypes->execute();

        foreach ($requeteTypes->fetchAll() as $type) {
            $idLieu = $type['id_lieu'];

            if (isset($index[$idLieu])) {
                $propositions[$index[$idLieu]]['types'][] = [
                    'libelle' => $type['libelle'],
                ];
            }
        }

        return $propositions;
    }

    /**
     * Valide une proposition et inscrit l'action dans le journal.
     *
     * Retourne false si le lieu n'est plus en attente.
     */
    public function valider(int $idLieu, int $idModerateur): bool
    {
        $pdo = db();
        $pdo->beginTransaction();

        try {
            $requete = $pdo->prepare(
                'UPDATE lieu
                 SET decision = \'valide\',
                     id_moderateur = :id_moderateur,
                     date_decision = NOW(),
                     motif = NULL
                 WHERE id_lieu = :id_lieu
                   AND decision = \'en_attente\''
            );

            $requete->execute([
                'id_moderateur' => $idModerateur,
                'id_lieu' => $idLieu,
            ]);

            if ($requete->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }

            // id_utilisateur_cible : le proposeur de ce lieu (NULL pour un lieu ajouté
            // par l'équipe sans proposeur), pour que le journal de modération puisse
            // relier cette décision à la personne qu'elle concerne.
            $idProposeur = $pdo->prepare('SELECT id_proposeur FROM lieu WHERE id_lieu = :id_lieu');
            $idProposeur->execute(['id_lieu' => $idLieu]);
            $idProposeur = $idProposeur->fetchColumn();
            $idProposeur = $idProposeur !== null ? (int) $idProposeur : null;

            $journal = $pdo->prepare(
                'INSERT INTO journal_moderation
                    (action, id_moderateur, id_lieu, id_utilisateur_cible)
                 VALUES
                    (\'valider_lieu\', :id_moderateur, :id_lieu, :id_utilisateur_cible)'
            );

            $journal->execute([
                'id_moderateur' => $idModerateur,
                'id_lieu' => $idLieu,
                'id_utilisateur_cible' => $idProposeur,
            ]);

            $pdo->commit();

            return true;
        } catch (Throwable $erreur) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $erreur;
        }
    }

    /**
     * Refuse une proposition et inscrit l'action dans le journal.
     *
     * Retourne false si le lieu n'est plus en attente.
     */
    public function refuser(
        int $idLieu,
        int $idModerateur,
        string $motif
    ): bool {
        $motif = trim($motif);

        if ($motif === '' || strlen($motif) > 255) {
            throw new InvalidArgumentException('Le motif est invalide.');
        }

        $pdo = db();
        $pdo->beginTransaction();

        try {
            $requete = $pdo->prepare(
                'UPDATE lieu
                 SET decision = \'refuse\',
                     id_moderateur = :id_moderateur,
                     date_decision = NOW(),
                     motif = :motif
                 WHERE id_lieu = :id_lieu
                   AND decision = \'en_attente\''
            );

            $requete->execute([
                'id_moderateur' => $idModerateur,
                'motif' => $motif,
                'id_lieu' => $idLieu,
            ]);

            if ($requete->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }

            // Même raison que dans valider() : relier la décision à son proposeur.
            $idProposeur = $pdo->prepare('SELECT id_proposeur FROM lieu WHERE id_lieu = :id_lieu');
            $idProposeur->execute(['id_lieu' => $idLieu]);
            $idProposeur = $idProposeur->fetchColumn();
            $idProposeur = $idProposeur !== null ? (int) $idProposeur : null;

            $journal = $pdo->prepare(
                'INSERT INTO journal_moderation
                    (action, motif, id_moderateur, id_lieu, id_utilisateur_cible)
                 VALUES
                    (\'refuser_lieu\', :motif, :id_moderateur, :id_lieu, :id_utilisateur_cible)'
            );

            $journal->execute([
                'motif' => $motif,
                'id_moderateur' => $idModerateur,
                'id_lieu' => $idLieu,
                'id_utilisateur_cible' => $idProposeur,
            ]);

            $pdo->commit();

            return true;
        } catch (Throwable $erreur) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $erreur;
        }
    }
}
