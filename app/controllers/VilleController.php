<?php
/**
 * CONTROLEUR des pages Villes (Timothy).
 *
 * Adresses : ?route=villes          -> liste des villes publiees (page 1)
 *            ?route=villes&page=2   -> page 2 de la liste (16 villes par page)
 *            ?route=ville&id=1      -> page d'une ville
 */
class VilleController extends Controller
{
    /** Memes polices que les pages de compte (Mouhammed), pour garder le meme style. */
    private const POLICES = 'https://fonts.googleapis.com/css2?family=Rubik:wght@500&family=IBM+Plex+Sans:wght@400;500&display=swap';

    /** Nombre de villes par page sur "Les villes" (4 rangees de 4 sur ordinateur). */
    private const VILLES_PAR_PAGE = 16;

    /** Nombre de lieux de chaque statut en apercu sur la fiche ville (2 rangees de 4). */
    private const LIEUX_EN_APERCU = 8;

    /**
     * Page "Les villes" : les villes publiees, en cartes, 16 par page.
     */
    public function index(): void
    {
        $modele = new VilleModel();

        // Numero de page dans l'adresse (?page=2). Absent ou invalide -> page 1.
        $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
        if ($page === false || $page === null || $page < 1) {
            $page = 1;
        }

        $total = $modele->compterPubliees();
        $nombrePages = max(1, (int) ceil($total / self::VILLES_PAR_PAGE));

        // Page qui n'existe pas (ex. ?page=99 alors qu'il y a 2 pages) : 404.
        if ($page > $nombrePages) {
            afficherErreur(404);
        }

        $villes = $modele->listerPubliees(self::VILLES_PAR_PAGE, ($page - 1) * self::VILLES_PAR_PAGE);

        // Photos des villes de CETTE page seulement, rangees par ville :
        // $photosParVille[3] = ['img/a.jpg', 'img/b.jpg', ...]
        $photosParVille = [];

        foreach ($modele->listerPhotosVilles(array_column($villes, 'id_ville')) as $photo) {
            $photosParVille[$photo['id_ville']][] = $photo['chemin'];
        }

        // Chaque ville recoit la liste de ses photos (vide si elle n'en a pas).
        foreach ($villes as $index => $ville) {
            $villes[$index]['photos'] = $photosParVille[$ville['id_ville']] ?? [];
        }

        $this->afficher('ville/index', [
            'villes'      => $villes,
            'page'        => $page,
            'nombrePages' => $nombrePages,
        ], titre: 'Les villes', css: 'ville', theme: 'verre', polices: self::POLICES);
    }

    /**
     * Page d'une ville : photos, quartiers, puis un apercu de 8 lieux celebres
     * et de 8 pepites, chacun avec un bouton "Voir tout" vers la page Lieux.
     */
    public function voir(): void
    {
        // L'id vient de l'adresse : on verifie que c'est bien un entier positif.
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id <= 0) {
            afficherErreur(404);
        }

        $modele = new VilleModel();
        $ville = $modele->trouverPubliee($id);

        // Ville inconnue ou pas encore publiee par l'admin : page 404.
        if ($ville === null) {
            afficherErreur(404);
        }

        // Photos et types de tous les lieux de la ville, ranges par lieu :
        // $photosParLieu[12] = ['img/a.jpg', ...]  et  $typesParLieu[12] = ['Manger', 'Voir']
        $photosParLieu = [];
        foreach ($modele->listerPhotosLieux($id) as $photo) {
            $photosParLieu[$photo['id_lieu']][] = $photo['chemin'];
        }

        $typesParLieu = [];
        foreach ($modele->listerTypesLieux($id) as $type) {
            $typesParLieu[$type['id_lieu']][] = $type['libelle'];
        }

        // Apercu : 8 lieux de chaque statut, chacun avec ses photos et ses types.
        $apercus = [];
        foreach (['celebre', 'pepite'] as $statut) {
            $lieux = $modele->listerLieux($id, $statut, self::LIEUX_EN_APERCU);

            foreach ($lieux as $index => $lieu) {
                $lieux[$index]['photos'] = $photosParLieu[$lieu['id_lieu']] ?? [];
                $lieux[$index]['types'] = $typesParLieu[$lieu['id_lieu']] ?? [];
            }

            $apercus[$statut] = $lieux;
        }

        // Quartiers en ordre "naturel" : 1er, 2e, ... 10e (et pas 10e, 11e, 1er, 2e).
        $quartiers = $modele->listerQuartiers($id);
        usort($quartiers, fn ($a, $b) => strnatcasecmp($a['nom'], $b['nom']));

        $this->afficher('ville/voir', [
            'ville'        => $ville,
            'photos'       => $modele->listerPhotos($id),
            'quartiers'    => $quartiers,
            'celebres'     => $apercus['celebre'],
            'pepites'      => $apercus['pepite'],
            'totaux'       => $modele->compterLieuxParStatut($id),
            // Lien vers la page Lieux d'Olivier, filtree sur cette ville.
            'lienVoirTout' => '?route=lieux&ville=' . urlencode($ville['nom']),
        ], titre: $ville['nom'], css: 'ville', theme: 'verre', polices: self::POLICES);
    }
}
