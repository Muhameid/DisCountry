<?php
/**
 * Exemple de référence : à copier pour toute nouvelle fonctionnalité.
 * Montre les 4 couches : Model (SQL), Validator (règles), Controller (ici),
 * View (affichage).
 */
class FaqController extends Controller
{
    // ------------------------------------------------------------------
    //  Partie publique
    // ------------------------------------------------------------------

    /** Page publique : affiche toutes les questions, dans l'ordre choisi par l'admin. */
    public function index(): void
    {
        $modele = new FaqModel();
        $questions = $modele->lister();

        $this->vue('faq/index', ['questions' => $questions]);
    }

    // ------------------------------------------------------------------
    //  Partie backoffice (réservée aux admins)
    // ------------------------------------------------------------------

    public function adminListe(): void
    {
        $this->exigerRole('admin');

        $modele = new FaqModel();
        $questions = $modele->lister();

        $this->vue('faq/admin_liste', ['questions' => $questions]);
    }

    public function adminAjouter(): void
    {
        $this->exigerRole('admin');

        // Les valeurs par défaut sont vides : c'est un formulaire d'ajout.
        $saisie = ['question' => '', 'reponse' => '', 'ordre' => '0'];
        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Auth::jetonCsrfValide($_POST['jeton_csrf'] ?? null)) {
                $this->afficherErreur(403);
                return;
            }

            // On garde la saisie telle quelle : si la validation échoue, le formulaire
            // réaffiche ce que l'utilisateur a tapé, rien n'est perdu.
            $saisie = [
                'question' => $_POST['question'] ?? '',
                'reponse'  => $_POST['reponse'] ?? '',
                'ordre'    => $_POST['ordre'] ?? '0',
            ];

            $validateur = new FaqValidator();
            if ($validateur->valider($saisie)) {
                $modele = new FaqModel();
                $modele->ajouter($saisie['question'], $saisie['reponse'], (int) $saisie['ordre']);

                Flash::ajouter('succes', 'Question ajoutée.');
                $this->rediriger('faq/admin-liste');
                return;
            }

            $erreurs = $validateur->erreurs();
        }

        $this->vue('faq/admin_form', [
            'titreFormulaire' => 'Ajouter une question',
            'routeFormulaire' => 'faq/admin-ajouter',
            'faq'             => $saisie,
            'erreurs'         => $erreurs,
        ]);
    }

    public function adminModifier(): void
    {
        $this->exigerRole('admin');

        $id = (int) ($_GET['id'] ?? 0);
        $modele = new FaqModel();
        $faqExistante = $modele->trouverParId($id);

        if ($faqExistante === null) {
            $this->afficherErreur(404);
            return;
        }

        $saisie = $faqExistante;
        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Auth::jetonCsrfValide($_POST['jeton_csrf'] ?? null)) {
                $this->afficherErreur(403);
                return;
            }

            $saisie = [
                'question' => $_POST['question'] ?? '',
                'reponse'  => $_POST['reponse'] ?? '',
                'ordre'    => $_POST['ordre'] ?? '0',
            ];

            $validateur = new FaqValidator();
            if ($validateur->valider($saisie)) {
                $modele->modifier($id, $saisie['question'], $saisie['reponse'], (int) $saisie['ordre']);

                Flash::ajouter('succes', 'Question modifiée.');
                $this->rediriger('faq/admin-liste');
                return;
            }

            $erreurs = $validateur->erreurs();
        }

        $this->vue('faq/admin_form', [
            'titreFormulaire' => 'Modifier la question',
            'routeFormulaire' => 'faq/admin-modifier&id=' . $id,
            'faq'             => $saisie,
            'erreurs'         => $erreurs,
        ]);
    }

    public function adminSupprimer(): void
    {
        $this->exigerRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::jetonCsrfValide($_POST['jeton_csrf'] ?? null)) {
            $this->afficherErreur(403);
            return;
        }

        $id = (int) ($_POST['id'] ?? 0);
        (new FaqModel())->supprimer($id);

        Flash::ajouter('succes', 'Question supprimée.');
        $this->rediriger('faq/admin-liste');
    }
}
