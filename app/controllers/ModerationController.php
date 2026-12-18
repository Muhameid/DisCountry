<?php
/**
 * Controleur de l'espace de moderation des propositions de lieux.
 */
class ModerationController extends Controller
{
    /**
     * Affiche toutes les propositions en attente.
     */
    public function propositions(): void
    {
        $this->exigerRole('moderateur', 'admin');

        $modele = new ModerationModel();
        $propositions = $modele->listerPropositions();

        $this->afficher('moderation/propositions', [
            'propositions' => $propositions,
        ], titre: 'Modération des propositions', css: 'moderation', theme: 'verre');
    }

    /**
     * Valide une proposition.
     * Route : moderation/propositions/valider
     */
    public function valider(): void
    {
        $this->exigerRole('moderateur', 'admin');

        $request = new ValiderLieuRequest();

        if (!$request->valide()) {
            $this->rediriger('moderation/propositions');
        }

        $utilisateur = utilisateurConnecte();
        $modele = new ModerationModel();

        $succes = $modele->valider(
            (int) $request->get('id_lieu'),
            (int) $utilisateur['id_utilisateur']
        );

        if ($succes) {
            $this->rediriger(
                'moderation/propositions',
                'La proposition a été validée.'
            );
        }

        ajouterMessage(
            'erreur',
            'Cette proposition n’existe plus ou a déjà été modérée.'
        );
        $this->rediriger('moderation/propositions');
    }

    /**
     * Refuse une proposition.
     * Route : moderation/propositions/refuser
     */
    public function refuser(): void
    {
        $this->exigerRole('moderateur', 'admin');

        $request = new RefuserLieuRequest();

        if (!$request->valide()) {
            $this->rediriger('moderation/propositions');
        }

        $utilisateur = utilisateurConnecte();
        $modele = new ModerationModel();

        $succes = $modele->refuser(
            (int) $request->get('id_lieu'),
            (int) $utilisateur['id_utilisateur'],
            $request->get('motif')
        );

        if ($succes) {
            $this->rediriger(
                'moderation/propositions',
                'La proposition a été refusée.'
            );
        }

        ajouterMessage(
            'erreur',
            'Cette proposition n’existe plus ou a déjà été modérée.'
        );
        $this->rediriger('moderation/propositions');
    }
}
