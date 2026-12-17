<?php
/**
 * MODELE de la fiche individuelle d'un lieu.
 *
 * Toutes les requetes SQL relatives a la fiche sont centralisees ici.
 * Les donnees sont recuperees uniquement avec des requetes preparees.
 */
class LieuModel
{
    /**
     * Recupere les lieux visibles d'un type, tries par note.
     */
    public function listerParType(string $type): array
    {
        $requete = db()->prepare(
            'SELECT
                l.id_lieu,
                l.nom,
                l.statut,
                t.libelle AS type,
                COALESCE(photos.nombre_photos, 0) AS nombre_photos,
                photo.chemin,
                COALESCE(avis.nombre_avis, 0) AS nombre_avis,
                avis.moyenne
             FROM lieu l
             INNER JOIN lieu_type lt
                ON lt.id_lieu = l.id_lieu
             INNER JOIN type_lieu t
                ON t.id_type = lt.id_type
             LEFT JOIN (
                SELECT id_lieu, COUNT(*) AS nombre_photos
                FROM photo_lieu
                WHERE visible = TRUE
                GROUP BY id_lieu
             ) photos
                ON photos.id_lieu = l.id_lieu
             LEFT JOIN (
                SELECT
                    id_lieu,
                    COUNT(*) AS nombre_avis,
                    AVG(note) AS moyenne
                FROM evalue
                WHERE visible = TRUE
                GROUP BY id_lieu
             ) avis
                ON avis.id_lieu = l.id_lieu
             LEFT JOIN photo_lieu photo
                ON photo.id_photo = (
                    SELECT p.id_photo
                    FROM photo_lieu p
                    WHERE p.id_lieu = l.id_lieu
                      AND p.visible = TRUE
                    ORDER BY p.ordre, p.id_photo
                    LIMIT 1
                )
             WHERE t.libelle = :type
               AND l.decision = \'valide\'
               AND l.actif = TRUE
             ORDER BY
                avis.moyenne IS NULL,
                avis.moyenne DESC,
                avis.nombre_avis DESC,
                l.nom ASC'
        );

        $requete->execute(['type' => $type]);

        return $requete->fetchAll();
    }

    /**
     * Recherche les lieux visibles par nom ou par ville.
     */
    public function rechercher(string $motCle): array
    {
        $motCle = trim($motCle);

        if ($motCle === '') {
            return [];
        }

        $requete = db()->prepare(
            'SELECT
                l.id_lieu,
                l.nom,
                l.statut,
                v.nom AS ville
             FROM lieu l
             INNER JOIN ville v
                ON v.id_ville = l.id_ville
             WHERE (
                l.nom LIKE :recherche_nom
                OR v.nom LIKE :recherche_ville
             )
               AND l.decision = \'valide\'
               AND l.actif = TRUE
             ORDER BY l.nom ASC'
        );

        $recherche = '%' . $motCle . '%';

        $requete->execute([
            'recherche_nom' => $recherche,
            'recherche_ville' => $recherche,
        ]);

        return $requete->fetchAll();
    }

    /**
     * Recupere un lieu publiable, ou null s'il n'existe pas.
     *
     * Un lieu est publiable uniquement s'il est valide et actif.
     */
    public function trouverVisible(int $id): ?array
    {
        $requete = db()->prepare(
            'SELECT
                l.id_lieu,
                l.nom,
                l.statut,
                l.adresse,
                l.description,
                l.conseil,
                l.prix,
                l.horaires,
                l.lien_officiel,
                v.nom AS ville,
                u.pseudo AS pseudo_proposeur
            FROM lieu l
            INNER JOIN ville v
                ON v.id_ville = l.id_ville
            LEFT JOIN utilisateur u
                ON u.id_utilisateur = l.id_proposeur
            WHERE l.id_lieu = :id
              AND l.decision = \'valide\'
              AND l.actif = TRUE'
        );

        $requete->execute(['id' => $id]);

        return $requete->fetch() ?: null;
    }

    /**
     * Recupere les types associes au lieu.
     */
    public function listerTypes(int $id): array
    {
        $requete = db()->prepare(
            'SELECT t.libelle
             FROM lieu_type lt
             INNER JOIN type_lieu t ON t.id_type = lt.id_type
             WHERE lt.id_lieu = :id
             ORDER BY t.libelle'
        );

        $requete->execute(['id' => $id]);

        return $requete->fetchAll();
    }

    /**
     * Recupere uniquement les photos visibles, dans leur ordre d'affichage.
     */
    public function listerPhotos(int $id): array
    {
        $requete = db()->prepare(
            'SELECT id_photo, chemin, ordre
             FROM photo_lieu
             WHERE id_lieu = :id
               AND visible = TRUE
             ORDER BY ordre, id_photo'
        );

        $requete->execute(['id' => $id]);

        return $requete->fetchAll();
    }

    /**
     * Recupere les avis visibles et le pseudo de leur auteur.
     * La reponse du commercant est incluse.
     */
    public function listerAvis(int $id): array
    {
        $requete = db()->prepare(
            'SELECT
                e.id_utilisateur,
                e.note,
                e.commentaire,
                e.date_visite,
                e.date_avis,
                e.reponse,
                u.pseudo
             FROM evalue e
             INNER JOIN utilisateur u
                ON u.id_utilisateur = e.id_utilisateur
             WHERE e.id_lieu = :id
               AND e.visible = TRUE
             ORDER BY e.date_avis DESC'
        );

        $requete->execute(['id' => $id]);

        return $requete->fetchAll();
    }

    /**
     * Calcule la moyenne et le nombre d'avis visibles.
     */
    public function statistiquesAvis(int $id): array
    {
        $requete = db()->prepare(
            'SELECT
                COUNT(*) AS nombre_avis,
                AVG(note) AS moyenne
             FROM evalue
             WHERE id_lieu = :id
               AND visible = TRUE'
        );

        $requete->execute(['id' => $id]);

        $statistiques = $requete->fetch();

        return [
            'nombre_avis' => (int) $statistiques['nombre_avis'],
            'moyenne' => $statistiques['moyenne'] !== null
                ? (float) $statistiques['moyenne']
                : null,
        ];
    }

    // --- Proposer une pépite (Cédric) ---

    // Ajoute une pépite proposée par un membre. Elle part « en attente » (valeur par défaut de la base).
    // Renvoie l'id du nouveau lieu.
    public function ajouterPepite(array $pepite, int $idProposeur): int
    {
        $requete = db()->prepare(
            "INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, id_ville, id_proposeur)
             VALUES (:nom, 'pepite', :adresse, :description, :conseil, :prix, :horaires, :id_ville, :id_proposeur)"
        );
        $requete->execute([
            'nom'          => $pepite['nom'],
            'adresse'      => $pepite['adresse'],
            'description'  => $pepite['description'] ?: null, // champ vide -> NULL dans la base
            'conseil'      => $pepite['conseil'] ?: null,
            'prix'         => $pepite['prix'] ?: null,
            'horaires'     => $pepite['horaires'] ?: null,
            'id_ville'     => (int) $pepite['id_ville'],
            'id_proposeur' => $idProposeur,
        ]);

        return (int) db()->lastInsertId();
    }

    // Relie un lieu à un type (Manger, Voir, Faire, Sortir)
    public function ajouterType(int $idLieu, int $idType): void
    {
        $requete = db()->prepare('INSERT INTO lieu_type (id_lieu, id_type) VALUES (:id_lieu, :id_type)');
        $requete->execute(['id_lieu' => $idLieu, 'id_type' => $idType]);
    }

    // Ajoute une photo à un lieu (le fichier est déjà copié dans public/uploads)
    public function ajouterPhoto(int $idLieu, string $chemin, int $idUtilisateur): void
    {
        $requete = db()->prepare(
            'INSERT INTO photo_lieu (chemin, id_lieu, id_utilisateur) VALUES (:chemin, :id_lieu, :id_utilisateur)'
        );
        $requete->execute(['chemin' => $chemin, 'id_lieu' => $idLieu, 'id_utilisateur' => $idUtilisateur]);
    }

    /**
     * Onglet "Propositions" de la page profil : les lieux proposés par un membre,
     * quelle que soit la décision (en_attente/valide/refuse).
     *
     * NOTE : la table `lieu` n'a pas de colonne "date de proposition" — seulement
     * date_decision (NULL tant qu'en attente). Pas de date affichable pour une
     * proposition encore en attente avec le schéma actuel.
     */
    public function listerProposees(int $idProposeur): array
    {
        $requete = db()->prepare(
            'SELECT
                l.id_lieu,
                l.nom,
                l.decision,
                l.motif,
                l.date_decision,
                v.nom AS ville,
                (
                    SELECT p.chemin
                    FROM photo_lieu p
                    WHERE p.id_lieu = l.id_lieu AND p.visible = TRUE
                    ORDER BY p.ordre
                    LIMIT 1
                ) AS photo
             FROM lieu l
             INNER JOIN ville v ON v.id_ville = l.id_ville
             WHERE l.id_proposeur = :id_proposeur
             ORDER BY COALESCE(l.date_decision, \'9999-12-31\') DESC'
        );
        $requete->execute(['id_proposeur' => $idProposeur]);

        return $requete->fetchAll();
    }

    /**
     * Nombre de pépites VALIDÉES proposées par ce membre (statut = pépite ET décision
     * d'un modérateur = validée) : la base du calcul du badge de contribution (voir
     * calculerBadge() dans outils.php). Une proposition en attente, refusée, ou un lieu
     * célèbre ajouté par l'équipe, ne compte jamais.
     */
    public function compterPepitesValidees(int $idUtilisateur): int
    {
        $requete = db()->prepare(
            "SELECT COUNT(*) AS nombre
               FROM lieu
              WHERE id_proposeur = :id_proposeur
                AND statut = 'pepite'
                AND decision = 'valide'"
        );
        $requete->execute(['id_proposeur' => $idUtilisateur]);

        return (int) $requete->fetch()['nombre'];
    }

    // --- Backoffice : lieux célèbres (Cédric) ---

    // Tous les lieux validés (célèbres et pépites), actifs ou non, pour la page admin
    public function listerPourAdmin(): array
    {
        return db()->query(
            "SELECT l.id_lieu, l.nom, l.statut, l.actif, v.nom AS ville
             FROM lieu l
             INNER JOIN ville v ON v.id_ville = l.id_ville
             WHERE l.decision = 'valide'
             ORDER BY l.statut, l.nom"
        )->fetchAll();
    }

    // Un lieu validé, même désactivé (trouverVisible d'Olivier ne renvoie que les lieux actifs)
    public function trouver(int $id): ?array
    {
        $requete = db()->prepare("SELECT * FROM lieu WHERE id_lieu = :id AND decision = 'valide'");
        $requete->execute(['id' => $id]);
        return $requete->fetch() ?: null;
    }

    // Les id des types d'un lieu, pour recocher les cases dans le formulaire
    public function listerIdTypes(int $id): array
    {
        $requete = db()->prepare('SELECT id_type FROM lieu_type WHERE id_lieu = :id');
        $requete->execute(['id' => $id]);
        return $requete->fetchAll(PDO::FETCH_COLUMN);
    }

    // Un lieu célèbre est choisi par l'équipe : il est validé tout de suite, par l'admin
    public function ajouterCelebre(array $lieu, int $idAdmin): int
    {
        $requete = db()->prepare(
            "INSERT INTO lieu (nom, statut, adresse, description, prix, horaires, lien_officiel, id_ville,
                               decision, date_decision, id_moderateur)
             VALUES (:nom, 'celebre', :adresse, :description, :prix, :horaires, :lien_officiel, :id_ville,
                     'valide', NOW(), :id_admin)"
        );
        $requete->execute([
            'nom'           => $lieu['nom'],
            'adresse'       => $lieu['adresse'],
            'description'   => $lieu['description'] ?: null,
            'prix'          => $lieu['prix'] ?: null,
            'horaires'      => $lieu['horaires'] ?: null,
            'lien_officiel' => $lieu['lien_officiel'] ?: null,
            'id_ville'      => (int) $lieu['id_ville'],
            'id_admin'      => $idAdmin,
        ]);

        return (int) db()->lastInsertId();
    }

    // Modifier un lieu, et lui donner ou lui retirer le statut célèbre
    public function modifier(int $id, array $lieu): void
    {
        $requete = db()->prepare(
            'UPDATE lieu SET nom = :nom, statut = :statut, adresse = :adresse, description = :description,
                             prix = :prix, horaires = :horaires, lien_officiel = :lien_officiel, id_ville = :id_ville
             WHERE id_lieu = :id'
        );
        $requete->execute([
            'nom'           => $lieu['nom'],
            'statut'        => $lieu['statut'],
            'adresse'       => $lieu['adresse'],
            'description'   => $lieu['description'] ?: null,
            'prix'          => $lieu['prix'] ?: null,
            'horaires'      => $lieu['horaires'] ?: null,
            'lien_officiel' => $lieu['lien_officiel'] ?: null,
            'id_ville'      => (int) $lieu['id_ville'],
            'id'            => $id,
        ]);
    }

    // On enlève tous les types d'un lieu avant de remettre ceux qui sont cochés
    public function supprimerTypes(int $id): void
    {
        $requete = db()->prepare('DELETE FROM lieu_type WHERE id_lieu = :id');
        $requete->execute(['id' => $id]);
    }

    // Désactiver = masquer le lieu du site sans le supprimer (ses avis restent)
    public function changerActif(int $id, bool $actif): void
    {
        $requete = db()->prepare('UPDATE lieu SET actif = :actif WHERE id_lieu = :id');
        $requete->execute(['actif' => $actif ? 1 : 0, 'id' => $id]);
    }
}
