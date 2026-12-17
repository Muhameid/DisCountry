<?php
/**
 * RÈGLES du formulaire de réinitialisation du mot de passe (lien reçu par e-mail).
 *
 * Mêmes règles que nouveau_mot_de_passe/confirmation de ModifierMotDePasseRequest, sans
 * ancien_mot_de_passe : l'utilisateur ne s'en souvient justement plus, c'est tout
 * l'intérêt de la fonctionnalité. Pas de vérification "différent de l'ancien" ni
 * "différent du pseudo/e-mail" non plus : une Request ne touche jamais la base, et on ne
 * sait pas encore quel compte c'est au moment de regles() (le jeton est vérifié par
 * CompteController::reinitialiserMotDePasse(), pas par cette classe).
 */
class ReinitialiserMotDePasseRequest extends Request
{
    /** Mêmes messages que ModifierMotDePasseRequest/InscriptionRequest. */
    public const MOT_DE_PASSE_COURT = '12 caractères minimum.';
    public const MOT_DE_PASSE_FAIBLE = 'Ajoutez une majuscule, une minuscule, un chiffre et un caractère spécial.';

    // Un mot de passe ne doit jamais être modifié : un espace tapé en fait partie.
    protected array $champsBruts = ['nouveau_mot_de_passe', 'confirmation'];

    protected function regles(): void
    {
        $this->obligatoire('nouveau_mot_de_passe', 'Choisissez un nouveau mot de passe.');
        $this->longueurMin('nouveau_mot_de_passe', 12, self::MOT_DE_PASSE_COURT);
        $this->octetsMax('nouveau_mot_de_passe', 72, '72 caractères maximum.');
        $this->motif(
            'nouveau_mot_de_passe',
            '/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).+$/',
            self::MOT_DE_PASSE_FAIBLE
        );

        $this->obligatoire('confirmation', 'Confirmez votre nouveau mot de passe.');
        $this->identique('confirmation', 'nouveau_mot_de_passe', 'Les deux mots de passe ne correspondent pas.');
    }
}
