<?php
/**
 * Règles de validation du formulaire FAQ (ajout et modification).
 * C'est ici la VRAIE vérification : le HTML5 du formulaire n'est qu'un confort,
 * et les contraintes de la table ne sont qu'un filet de sécurité.
 */
class FaqValidator extends Validator
{
    /**
     * @param array{question: string, reponse: string, ordre: string} $donnees
     */
    public function valider(array $donnees): bool
    {
        $question = trim($donnees['question']);
        $reponse = trim($donnees['reponse']);
        $ordre = $donnees['ordre'];

        if ($question === '') {
            $this->ajouterErreur('question', 'La question est obligatoire.');
        } elseif (mb_strlen($question) > 255) {
            $this->ajouterErreur('question', 'La question ne peut pas dépasser 255 caractères.');
        }

        if ($reponse === '') {
            $this->ajouterErreur('reponse', 'La réponse est obligatoire.');
        }

        if (!ctype_digit((string) $ordre) || (int) $ordre < 0) {
            $this->ajouterErreur('ordre', 'L\'ordre doit être un nombre entier positif.');
        }

        return $this->estValide();
    }
}
