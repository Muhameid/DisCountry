<?php
/**
 * MODELE du journal de moderation (table journal_moderation : l'historique de
 * toutes les decisions des moderateurs/admins). On n'y fait que des INSERT,
 * jamais de modification ni de suppression — ajouter() ecrit, lister() lit.
 */
class JournalModel
{
    // Ajoute une ligne. $action doit être une des valeurs prévues dans la base
    // (valider_lieu, refuser_lieu, masquer_avis...).
    public function ajouter(string $action, ?string $motif, int $idModerateur, ?int $idLieu): void
    {
        $requete = db()->prepare(
            'INSERT INTO journal_moderation (action, motif, id_moderateur, id_lieu)
             VALUES (:action, :motif, :id_moderateur, :id_lieu)'
        );
        $requete->execute([
            'action'        => $action,
            'motif'         => $motif,
            'id_moderateur' => $idModerateur,
            'id_lieu'       => $idLieu,
        ]);
    }

    /**
     * Liste les actions de moderation, de la plus recente a la plus ancienne.
     *
     * @param string|null $date Date au format YYYY-MM-DD.
     * @return array
     */
    public function lister(?string $date = null): array
    {
        $sql = '
            SELECT
                j.id_journal,
                j.action,
                j.motif,
                j.date_action,
                moderateur.pseudo AS moderateur,
                l.nom AS lieu,
                cible.id_utilisateur AS id_utilisateur_cible,
                cible.prenom AS prenom_cible,
                cible.nom AS nom_cible
            FROM journal_moderation j
            INNER JOIN utilisateur moderateur
                ON moderateur.id_utilisateur = j.id_moderateur
            LEFT JOIN lieu l
                ON l.id_lieu = j.id_lieu
            LEFT JOIN utilisateur cible
                ON cible.id_utilisateur = j.id_utilisateur_cible
        ';

        $parametres = [];

        if ($date !== null) {
            $lendemain = (new DateTimeImmutable($date))
                ->modify('+1 day')
                ->format('Y-m-d');

            $sql .= '
                WHERE j.date_action >= :date_debut
                  AND j.date_action < :date_fin
            ';

            $parametres = [
                'date_debut' => $date,
                'date_fin' => $lendemain,
            ];
        }

        $sql .= '
            ORDER BY j.date_action DESC, j.id_journal DESC
        ';

        $requete = db()->prepare($sql);
        $requete->execute($parametres);

        return $requete->fetchAll();
    }
}
