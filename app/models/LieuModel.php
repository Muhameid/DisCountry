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
}
