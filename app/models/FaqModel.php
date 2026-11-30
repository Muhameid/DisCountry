<?php
/**
 * Exemple de référence : à copier pour toute nouvelle table.
 * Correspond à la table `faq` (id_faq, question, reponse, ordre).
 *
 * RÈGLE D'OR : des requêtes préparées UNIQUEMENT. Jamais une variable collée
 * directement dans une chaîne SQL.
 */
class FaqModel extends Model
{
    /** @return array<int, array{id_faq: int, question: string, reponse: string, ordre: int}> */
    public function lister(): array
    {
        $requete = $this->pdo->query('SELECT id_faq, question, reponse, ordre FROM faq ORDER BY ordre ASC');

        return $requete->fetchAll();
    }

    public function trouverParId(int $id): ?array
    {
        $requete = $this->pdo->prepare('SELECT id_faq, question, reponse, ordre FROM faq WHERE id_faq = :id');
        $requete->execute(['id' => $id]);

        $faq = $requete->fetch();

        return $faq === false ? null : $faq;
    }

    public function ajouter(string $question, string $reponse, int $ordre): void
    {
        $requete = $this->pdo->prepare(
            'INSERT INTO faq (question, reponse, ordre) VALUES (:question, :reponse, :ordre)'
        );
        $requete->execute([
            'question' => $question,
            'reponse'  => $reponse,
            'ordre'    => $ordre,
        ]);
    }

    public function modifier(int $id, string $question, string $reponse, int $ordre): void
    {
        $requete = $this->pdo->prepare(
            'UPDATE faq SET question = :question, reponse = :reponse, ordre = :ordre WHERE id_faq = :id'
        );
        $requete->execute([
            'question' => $question,
            'reponse'  => $reponse,
            'ordre'    => $ordre,
            'id'       => $id,
        ]);
    }

    public function supprimer(int $id): void
    {
        $requete = $this->pdo->prepare('DELETE FROM faq WHERE id_faq = :id');
        $requete->execute(['id' => $id]);
    }
}
