<?php
/**
 * CONTRÔLEUR de la FAQ. C'est l'exemple de référence : à copier pour toute nouvelle
 * fonctionnalité.
 *
 * Il montre les 4 cas qu'on rencontre partout :
 *   index()          : page publique qui affiche des données de la base ;
 *   adminListe()     : page réservée (exigerRole) ;
 *   adminAjouter()   : formulaire (Request) qui enregistre puis redirige ;
 *   adminModifier()  : même formulaire, pré-rempli avec ce qui est en base ;
 *   adminSupprimer() : action sans formulaire, protégée par exigerPost().
 *
 * Adresses : voir app/routes.php ('faq', 'admin/faq', 'admin/faq/ajouter'…).
 */
class FaqController extends Controller
{
    // =======================================================================
    //  Partie publique
    // =======================================================================

    public function index(): void
    {
        $questions = (new FaqModel())->lister();

        // theme: 'verre' pour avoir le même pied de page clair que Contact (footer.php
        // s'assombrit en marine plein par défaut, sans ce thème).
        $this->afficher('faq/index', ['questions' => $questions], titre: 'FAQ', theme: 'verre');
    }


    // =======================================================================
    //  Backoffice (réservé aux admins)
    // =======================================================================

    public function adminListe(): void
    {
        $this->exigerRole('admin');

        $questions = (new FaqModel())->lister();

        $this->afficher('faq/admin_liste', ['questions' => $questions], titre: 'FAQ - Backoffice', theme: 'verre');
    }

    public function adminAjouter(): void
    {
        $this->exigerRole('admin');

        $request = new FaqRequest(); // si le formulaire est envoyé : CSRF + règles vérifiés ici

        if ($request->valide()) {
            (new FaqModel())->ajouter($request->donnees());
            $this->rediriger('admin/faq', 'Question ajoutée.');
        }

        // Premier affichage, ou formulaire avec des erreurs : on (ré)affiche le formulaire.
        $this->afficher('faq/admin_formulaire', [
            'titreFormulaire' => 'Ajouter une question',
            'action'          => 'admin/faq/ajouter',
            'request'         => $request,
            'faq'             => ['question' => '', 'reponse' => '', 'ordre' => 0], // valeurs de départ
        ], titre: 'Ajouter une question', theme: 'verre');
    }

    public function adminModifier(): void
    {
        $this->exigerRole('admin');

        $id = (int) ($_GET['id'] ?? 0);
        $modele = new FaqModel();
        $faq = $modele->trouver($id);

        if ($faq === null) {
            afficherErreur(404);
        }

        $request = new FaqRequest();

        if ($request->valide()) {
            $modele->modifier($id, $request->donnees());
            $this->rediriger('admin/faq', 'Question modifiée.');
        }

        $this->afficher('faq/admin_formulaire', [
            'titreFormulaire' => 'Modifier la question',
            'action'          => 'admin/faq/modifier&id=' . $id,
            'request'         => $request,
            'faq'             => $faq, // valeurs de départ = celles en base
        ], titre: 'Modifier une question', theme: 'verre');
    }

    public function adminSupprimer(): void
    {
        $this->exigerRole('admin');
        $this->exigerPost(); // bouton "Supprimer" = formulaire POST avec jeton CSRF

        (new FaqModel())->supprimer((int) ($_POST['id'] ?? 0));

        $this->rediriger('admin/faq', 'Question supprimée.');
    }
}
