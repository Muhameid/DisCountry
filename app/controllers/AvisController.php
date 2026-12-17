
<?php
/**
 * Controleur de l'ajout d'un avis sur un lieu.
 */
class AvisController extends Controller
{
    private const TAILLE_MAX_PHOTO = 5 * 1024 * 1024;
    private const NOMBRE_MAX_PHOTOS = 3;

    public function ajouter(): void
    {
        $this->exigerRole('membre', 'commercant');
        $utilisateur = utilisateurConnecte();

        $idLieu = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($idLieu === false || $idLieu === null || $idLieu <= 0) {
            afficherErreur(404);
        }

        $lieu = (new LieuModel())->trouverVisible($idLieu);

        if ($lieu === null) {
            afficherErreur(404);
        }

        $avisModel = new AvisModel();
        $idUtilisateur = (int) $utilisateur['id_utilisateur'];

        if (
            $utilisateur['code_role'] === 'commercant'
            && $avisModel->estProprietaire($idUtilisateur, $idLieu)
        ) {
            ajouterMessage(
                'erreur',
                'Vous ne pouvez pas noter votre propre etablissement.'
            );
            $this->rediriger('lieu&id=' . $idLieu);
        }

        if ($avisModel->avisExiste($idUtilisateur, $idLieu)) {
            ajouterMessage(
                'erreur',
                'Vous avez deja depose un avis pour ce lieu.'
            );
            $this->rediriger('lieu&id=' . $idLieu);
        }

        $request = new AvisRequest();
        $erreurPhotos = null;

        if ($request->valide()) {
            $photosDeplacees = [];
            $photosRelatives = [];

            try {
                [$photosRelatives, $photosDeplacees, $erreurPhotos]
                    = $this->traiterPhotos($idLieu);

                if ($erreurPhotos === null) {
                    $avisModel->ajouterAvecPhotos(
                        $idUtilisateur,
                        $idLieu,
                        $request->donnees(),
                        $photosRelatives
                    );

                    $this->rediriger(
                        'lieu&id=' . $idLieu,
                        'Votre avis a bien ete publie.'
                    );
                }
            } catch (PDOException $exception) {
                foreach ($photosDeplacees as $fichier) {
                    if (is_file($fichier)) {
                        unlink($fichier);
                    }
                }

                // MySQL 1062 : violation d'une cle unique.
                if (
                    isset($exception->errorInfo[1])
                    && (int) $exception->errorInfo[1] === 1062
                ) {
                    ajouterMessage(
                        'erreur',
                        'Vous avez deja depose un avis pour ce lieu.'
                    );
                    $this->rediriger('lieu&id=' . $idLieu);
                }

                throw $exception;
            } catch (Throwable $exception) {
                foreach ($photosDeplacees as $fichier) {
                    if (is_file($fichier)) {
                        unlink($fichier);
                    }
                }

                throw $exception;
            }
        }

        $this->afficher('lieu/avis', [
            'lieu' => $lieu,
            'request' => $request,
            'erreurPhotos' => $erreurPhotos,
        ], titre: 'Donner votre avis', css: 'avis');
    }

    /**
     * Valide et deplace les photos envoyees.
     *
     * Retourne :
     * [chemins relatifs, chemins absolus deplaces, message erreur]
     */
    private function traiterPhotos(int $idLieu): array
    {
        $cheminsRelatifs = [];
        $fichiersDeplaces = [];

        if (!isset($_FILES['photos'])) {
            return [[], [], null];
        }

        $upload = $_FILES['photos'];

        if (
            !isset($upload['name'], $upload['tmp_name'], $upload['error'], $upload['size'])
            || !is_array($upload['name'])
            || !is_array($upload['tmp_name'])
            || !is_array($upload['error'])
            || !is_array($upload['size'])
        ) {
            return [[], [], 'Les fichiers envoyes sont invalides.'];
        }

        $fichiers = [];

        foreach ($upload['error'] as $index => $erreur) {
            if ($erreur === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            if ($erreur !== UPLOAD_ERR_OK) {
                return [[], [], 'Une erreur est survenue pendant l\'envoi d\'une photo.'];
            }

            if (
                !isset($upload['tmp_name'][$index], $upload['size'][$index])
                || !is_string($upload['tmp_name'][$index])
                || !is_numeric($upload['size'][$index])
            ) {
                return [[], [], 'Les fichiers envoyes sont invalides.'];
            }

            $fichiers[] = [
                'temporaire' => $upload['tmp_name'][$index],
                'taille' => (int) $upload['size'][$index],
            ];
        }

        if (count($fichiers) > self::NOMBRE_MAX_PHOTOS) {
            return [[], [], 'Vous ne pouvez envoyer que 3 photos maximum.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        // Valider tous les fichiers avant de les déplacer.
        foreach ($fichiers as &$fichier) {
            if ($fichier['taille'] <= 0 || $fichier['taille'] > self::TAILLE_MAX_PHOTO) {
                return [[], [], 'Chaque photo doit peser au maximum 5 Mo.'];
            }

            if (!is_uploaded_file($fichier['temporaire'])) {
                return [[], [], 'Un fichier envoye est invalide.'];
            }

            $mime = $finfo->file($fichier['temporaire']);

            if (!isset($extensions[$mime])) {
                return [[], [], 'Format refuse. Utilisez JPEG, PNG ou WebP.'];
            }

            $fichier['extension'] = $extensions[$mime];
        }
        unset($fichier);

        if ($fichiers === []) {
            return [[], [], null];
        }

        $dossier = dirname(__DIR__, 2)
            . '/public/uploads/lieux/' . $idLieu;

        if (
            !is_dir($dossier)
            && !mkdir($dossier, 0755, true)
            && !is_dir($dossier)
        ) {
            return [[], [], 'Impossible de creer le dossier des photos.'];
        }

        foreach ($fichiers as $fichier) {
            $nom = bin2hex(random_bytes(16))
                . '.' . $fichier['extension'];

            $destination = $dossier . '/' . $nom;

            if (!move_uploaded_file($fichier['temporaire'], $destination)) {
                foreach ($fichiersDeplaces as $chemin) {
                    if (is_file($chemin)) {
                        unlink($chemin);
                    }
                }

                return [[], [], 'Impossible d\'enregistrer une photo.'];
            }

            $fichiersDeplaces[] = $destination;
            $cheminsRelatifs[] = 'uploads/lieux/' . $idLieu . '/' . $nom;
        }

        return [$cheminsRelatifs, $fichiersDeplaces, null];
    }
}
