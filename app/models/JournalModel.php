
<?php
/**
 * MODELE du journal de moderation.
 *
 * Ce modele est volontairement en lecture seule :
 * il ne contient aucune methode de modification des donnees.
 */
class JournalModel
{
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
                cible.pseudo AS utilisateur_cible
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
