<?php
// Page « Proposer une pépite » : ?route=proposer
class PropositionController extends Controller
{
    public function ajouter(): void
    {
        // Il faut être connecté pour proposer une pépite
        $this->exigerRole('membre', 'commercant', 'moderateur', 'admin');

        $request = new PropositionRequest();

        // À faire : si $request->valide(), enregistrer la pépite en base

        $this->afficher('proposition/formulaire', [
            'request' => $request,
            'villes'  => (new VilleModel())->listerPubliees(),
            'types'   => (new TypeLieuModel())->lister(),
        ], titre: 'Proposer une pépite', css: 'proposer');
    }
}
