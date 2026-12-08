<?php
// Page « Proposer une pépite » : ?route=proposer
class PropositionController extends Controller
{
    public function ajouter(): void
    {
        // Il faut être connecté pour proposer une pépite
        $this->exigerRole('membre', 'commercant', 'moderateur', 'admin');

        $request = new PropositionRequest();

        if ($request->valide()) {
            $donnees = $request->donnees();
            $modele = new LieuModel();

            // 1. le lieu, 2. ses types (une ligne par case cochée)
            $idLieu = $modele->ajouterPepite($donnees, utilisateurConnecte()['id_utilisateur']);
            foreach ((array) $donnees['types'] as $idType) {
                $modele->ajouterType($idLieu, (int) $idType);
            }

            $this->rediriger('proposer', 'Merci ! Votre pépite sera vérifiée par un modérateur.');
        }

        $this->afficher('proposition/formulaire', [
            'request' => $request,
            'villes'  => (new VilleModel())->listerPubliees(),
            'types'   => (new TypeLieuModel())->lister(),
        ], titre: 'Proposer une pépite', css: 'proposer');
    }
}
