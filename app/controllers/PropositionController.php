<?php
// Page « Proposer une pépite » : ?route=proposer
class PropositionController extends Controller
{
    // Mêmes polices que les pages Contact et Inscription (thème verre)
    private const POLICES = 'https://fonts.googleapis.com/css2?family=Rubik:wght@500&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap';

    public function ajouter(): void
    {
        // Il faut être connecté pour proposer une pépite
        $this->exigerRole('membre', 'commercant', 'moderateur', 'admin');

        $request = new PropositionRequest();

        if ($request->valide()) {
            // Champ par champ, jamais donnees() pour un INSERT : un visiteur ne doit
            // jamais pouvoir glisser une colonne en plus (ex. id_proposeur, statut).
            $pepite = [
                'nom'         => $request->get('nom'),
                'adresse'     => $request->get('adresse'),
                'description' => $request->get('description'),
                'conseil'     => $request->get('conseil'),
                'prix'        => $request->get('prix'),
                'horaires'    => $request->get('horaires'),
                'id_ville'    => $request->get('id_ville'),
            ];
            $modele = new LieuModel();

            // 1. le lieu, 2. ses types (une ligne par case cochée)
            $idUtilisateur = utilisateurConnecte()['id_utilisateur'];
            $idLieu = $modele->ajouterPepite($pepite, $idUtilisateur);
            foreach ((array) ($_POST['types'] ?? []) as $idType) {
                $modele->ajouterType($idLieu, (int) $idType);
            }

            // 3. la photo s'il y en a une : rangée dans public/uploads/lieux/<id du lieu>/
            if (!empty($_FILES['photo']['name'])) {
                $type = mime_content_type($_FILES['photo']['tmp_name']);
                $nomFichier = bin2hex(random_bytes(8)) . '.' . PropositionRequest::TYPES_PHOTO[$type];
                $dossier = 'uploads/lieux/' . $idLieu;
                $public = __DIR__ . '/../../public/';

                if (!is_dir($public . $dossier)) {
                    mkdir($public . $dossier, 0755, true);
                }
                move_uploaded_file($_FILES['photo']['tmp_name'], $public . $dossier . '/' . $nomFichier);
                $modele->ajouterPhoto($idLieu, $dossier . '/' . $nomFichier, $idUtilisateur);
            }

            $this->rediriger('proposer', 'Merci ! Votre pépite sera vérifiée par un modérateur.');
        }

        // Le formulaire propose TOUTES les villes publiées (pas une page) :
        // listerPubliees() est paginée pour la page "Les villes" (Timothy), donc
        // on lui demande explicitement la totalité plutôt que sa page par défaut.
        $villeModele = new VilleModel();

        $this->afficher('proposition/formulaire', [
            'request' => $request,
            'villes'  => $villeModele->listerPubliees($villeModele->compterPubliees(), 0),
            'types'   => (new TypeLieuModel())->lister(),
        ], titre: 'Proposer une pépite', css: 'proposer', theme: 'verre', polices: self::POLICES);
    }
}
