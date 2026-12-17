<?php
/**
 * RÈGLES du formulaire "Mot de passe oublié" : juste l'adresse e-mail.
 *
 * Le compte est cherché par CompteController::motDePasseOublie(), jamais ici : une
 * Request ne touche jamais la base.
 */
class DemandeReinitialisationRequest extends Request
{
    protected function regles(): void
    {
        $this->obligatoire('email', 'Indiquez votre adresse e-mail.');
        $this->email('email', 'Adresse e-mail invalide.');
    }
}
