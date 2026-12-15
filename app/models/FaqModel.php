<?php
/**
 * MODÈLE de la table `faq` (id_faq, question, reponse, ordre).
 * C'est l'exemple de référence : à copier pour toute nouvelle table.
 *
 * Un modèle = une table. C'est le SEUL endroit du projet où l'on écrit du SQL.
 * Il renvoie des tableaux PHP ; il n'affiche rien et ne lit jamais $_POST.
 *
 * RÈGLE : des requêtes PRÉPARÉES uniquement. On écrit ":id" dans le SQL, puis on donne
 * la valeur à part, dans execute(). PDO l'envoie séparément à la base, qui ne peut donc
 * jamais la confondre avec du SQL (protection contre l'injection SQL).
 *   JAMAIS :  "SELECT … WHERE id_faq = $id"
 */
class FaqModel
{
    /** Toutes les questions, dans l'ordre choisi par l'admin. */
    public function lister(): array
    {
        // Aucune valeur extérieure dans cette requête : query() suffit, pas besoin de prepare().
        return db()->query('SELECT id_faq, question, reponse, ordre FROM faq ORDER BY ordre, id_faq')
                   ->fetchAll();
    }

    /** Une question, ou null si l'id n'existe pas. */
    public function trouver(int $id): ?array
    {
        $requete = db()->prepare('SELECT id_faq, question, reponse, ordre FROM faq WHERE id_faq = :id');
        $requete->execute(['id' => $id]);

        return $requete->fetch() ?: null; // fetch() renvoie false si rien trouvé -> on renvoie null
    }

    /** @param array $faq Les données validées par FaqRequest (question, reponse, ordre). */
    public function ajouter(array $faq): void
    {
        $requete = db()->prepare(
            'INSERT INTO faq (question, reponse, ordre) VALUES (:question, :reponse, :ordre)'
        );
        $requete->execute([
            'question' => $faq['question'],
            'reponse'  => $faq['reponse'],
            'ordre'    => (int) $faq['ordre'],
        ]);
    }

    public function modifier(int $id, array $faq): void
    {
        $requete = db()->prepare(
            'UPDATE faq SET question = :question, reponse = :reponse, ordre = :ordre WHERE id_faq = :id'
        );
        $requete->execute([
            'question' => $faq['question'],
            'reponse'  => $faq['reponse'],
            'ordre'    => (int) $faq['ordre'],
            'id'       => $id,
        ]);
    }

    public function supprimer(int $id): void
    {
        $requete = db()->prepare('DELETE FROM faq WHERE id_faq = :id');
        $requete->execute(['id' => $id]);
    }
}
