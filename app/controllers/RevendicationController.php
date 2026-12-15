
<?php
/**
 * CONTROLEUR de traitement des revendications de lieux.
 *
 * Issue #39 : espace de moderation des revendications.
 *
 * Les trois actions sont reservees aux moderateurs et administrateurs.
 */
class RevendicationController extends Controller
{
    /**
     * Affiche les revendications en attente.
     */
    public function liste(): void
    {
        $this->exigerRole('moderateur', 'admin');

        $revendications = (new RevendicationModel())->listerEnAttente();

        $this->afficher(
            'moderation/revendications',
            ['revendications' => $revendications],
            titre: 'Modération des revendications',
            css: 'revendications'
        );
    }

    /**
     * Accepte une revendication.
     */
    public function accepter(): void
    {
        $this->exigerRole('moderateur', 'admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            afficherErreur(403);
        }

        $request = new RevendicationRequest();

        if (!$request->valide()) {
            ajouterMessage('erreur', 'Les données de la revendication sont invalides.');
            $this->rediriger('moderation/revendications');
        }

        $donnees = $request->donnees();

        // Identifiant récupéré depuis la session vérifiée, jamais depuis le formulaire.
        $moderateur = utilisateurConnecte();

        $traitee = (new RevendicationModel())->accepter(
            (int) $donnees['id_utilisateur'],
            (int) $donnees['id_lieu'],
            (int) $moderateur['id_utilisateur']
        );

        if (!$traitee) {
            ajouterMessage('erreur', 'Cette revendication a déjà été traitée ou n’existe plus.');
            $this->rediriger('moderation/revendications');
        }

        $this->rediriger(
            'moderation/revendications',
            'La revendication a été acceptée.'
        );
    }

    /**
     * Refuse une revendication.
     * Le motif est obligatoire et limité à 255 caractères.
     */
    public function refuser(): void
    {
        $this->exigerRole('moderateur', 'admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            afficherErreur(403);
        }

        $request = new RevendicationRequest();

        if (!$request->valide()) {
            ajouterMessage('erreur', 'Les données de la revendication sont invalides.');
            $this->rediriger('moderation/revendications');
        }

        $donnees = $request->donnees();
        $motif = $request->get('motif');

        if ($motif === '') {
            ajouterMessage('erreur', 'Vous devez obligatoirement indiquer un motif de refus.');
            $this->rediriger('moderation/revendications');
        }

        $moderateur = utilisateurConnecte();

        $traitee = (new RevendicationModel())->refuser(
            (int) $donnees['id_utilisateur'],
            (int) $donnees['id_lieu'],
            (int) $moderateur['id_utilisateur'],
            $motif
        );

        if (!$traitee) {
            ajouterMessage('erreur', 'Cette revendication a déjà été traitée ou n’existe plus.');
            $this->rediriger('moderation/revendications');
        }

        $this->rediriger(
            'moderation/revendications',
            'La revendication a été refusée.'
        );
    }
        /**
     * Affiche le justificatif d'une revendication.
     * Acces reserve aux moderateurs et administrateurs.
     */
    public function voirPreuve(): void
    {
        $this->exigerRole('moderateur', 'admin');

        $idUtilisateur = filter_input(INPUT_GET, 'id_utilisateur', FILTER_VALIDATE_INT);
        $idLieu = filter_input(INPUT_GET, 'id_lieu', FILTER_VALIDATE_INT);

        if (
            $idUtilisateur === false || $idUtilisateur === null || $idUtilisateur <= 0 ||
            $idLieu === false || $idLieu === null || $idLieu <= 0
        ) {
            afficherErreur(404);
        }

        $modele = new RevendicationModel();
        $preuve = $modele->trouverPreuve($idUtilisateur, $idLieu);

        if ($preuve === null || $preuve === '') {
            afficherErreur(404);
        }

        // Le justificatif doit etre un nom de fichier simple, sans sous-dossier.
        if (
            str_contains($preuve, '/') ||
            str_contains($preuve, '\\') ||
            str_contains($preuve, "\0") ||
            $preuve === '.' ||
            $preuve === '..'
        ) {
            afficherErreur(404);
        }

        // Le dossier des justificatifs est fixe.
        $dossier = realpath(__DIR__ . '/../../public/uploads/justificatifs');

        if ($dossier === false) {
            afficherErreur(404);
        }

        $chemin = realpath($dossier . DIRECTORY_SEPARATOR . $preuve);

        if (
            $chemin === false ||
            !str_starts_with($chemin, $dossier . DIRECTORY_SEPARATOR) ||
            !is_file($chemin) ||
            !is_readable($chemin)
        ) {
            afficherErreur(404);
        }

        // Verification du type reel du fichier.
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $typeMime = $finfo->file($chemin);

        $typesAutorises = [
            'application/pdf',
            'image/jpeg',
            'image/png',
            'image/webp',
        ];

        if (!in_array($typeMime, $typesAutorises, true)) {
            afficherErreur(403);
        }

        $extension = match ($typeMime) {
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        };

        header('Content-Type: ' . $typeMime);
        header('Content-Length: ' . filesize($chemin));
        header('Content-Disposition: inline; filename="justificatif.' . $extension . '"');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');

        readfile($chemin);
        exit;
    }
}
