<?php
// Backoffice : les lieux célèbres (?route=admin/lieux). Même principe que la FAQ admin.
class LieuAdminController extends Controller
{
    public function adminListe(): void
    {
        $this->exigerRole('admin');
        $lieux = (new LieuModel())->listerPourAdmin();
        $this->afficher('lieu_admin/liste', ['lieux' => $lieux], titre: 'Lieux - Backoffice');
    }

    public function adminAjouter(): void
    {
        $this->exigerRole('admin');
        $request = new LieuAdminRequest();

        if ($request->valide()) {
            $donnees = $request->donnees();
            $modele = new LieuModel();
            $idLieu = $modele->ajouterCelebre($donnees, utilisateurConnecte()['id_utilisateur']);
            foreach ((array) $donnees['types'] as $idType) {
                $modele->ajouterType($idLieu, (int) $idType);
            }
            $this->rediriger('admin/lieux', 'Lieu célèbre ajouté.');
        }

        $this->afficher('lieu_admin/formulaire', [
            'titreFormulaire' => 'Ajouter un lieu célèbre',
            'action'          => 'admin/lieux/ajouter',
            'request'         => $request,
            'lieu'            => null, // ajout : pas de valeurs de départ
            'typesEnBase'     => [],
            'villes'          => $this->toutesLesVilles(),
            'types'           => (new TypeLieuModel())->lister(),
        ], titre: 'Ajouter un lieu célèbre', css: 'proposer');
    }

    public function adminModifier(): void
    {
        $this->exigerRole('admin');
        $id = (int) ($_GET['id'] ?? 0);
        $modele = new LieuModel();
        $lieu = $modele->trouver($id);

        if ($lieu === null) {
            afficherErreur(404);
        }

        $request = new LieuAdminRequest();

        if ($request->valide()) {
            $donnees = $request->donnees();
            $modele->modifier($id, $donnees);
            // Types : on enlève les anciens et on remet ceux qui sont cochés
            $modele->supprimerTypes($id);
            foreach ((array) $donnees['types'] as $idType) {
                $modele->ajouterType($id, (int) $idType);
            }
            (new JournalModel())->ajouter('modifier_lieu', null, utilisateurConnecte()['id_utilisateur'], $id);
            $this->rediriger('admin/lieux', 'Lieu modifié.');
        }

        $this->afficher('lieu_admin/formulaire', [
            'titreFormulaire' => 'Modifier un lieu',
            'action'          => 'admin/lieux/modifier&id=' . $id,
            'request'         => $request,
            'lieu'            => $lieu, // valeurs de départ = celles en base
            'typesEnBase'     => $modele->listerIdTypes($id),
            'villes'          => $this->toutesLesVilles(),
            'types'           => (new TypeLieuModel())->lister(),
        ], titre: 'Modifier un lieu', css: 'proposer');
    }

    // Toutes les villes publiées pour la liste du formulaire.
    // listerPubliees() est paginée pour la page "Les villes" (Timothy) : on lui
    // demande donc toutes les villes d'un coup, comme dans Proposer une pépite.
    private function toutesLesVilles(): array
    {
        $villeModele = new VilleModel();
        return $villeModele->listerPubliees($villeModele->compterPubliees(), 0);
    }

    // Désactiver un lieu actif, ou réactiver un lieu désactivé
    public function adminActiver(): void
    {
        $this->exigerRole('admin');
        $this->exigerPost();

        $id = (int) ($_POST['id'] ?? 0);
        $modele = new LieuModel();
        $lieu = $modele->trouver($id);

        if ($lieu === null) {
            afficherErreur(404);
        }

        $nouvelEtat = !$lieu['actif'];
        $modele->changerActif($id, $nouvelEtat);
        $action = $nouvelEtat ? 'reactiver_lieu' : 'desactiver_lieu';
        (new JournalModel())->ajouter($action, null, utilisateurConnecte()['id_utilisateur'], $id);

        $this->rediriger('admin/lieux', $nouvelEtat ? 'Lieu réactivé.' : 'Lieu désactivé.');
    }
}
