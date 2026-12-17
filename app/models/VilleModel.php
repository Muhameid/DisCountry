<?php
/**
 * MODELE des villes (Timothy).
 *
 * Toutes les requetes SQL sur les villes sont ici, en requetes preparees.
 * Une ville n'est visible sur le site que si son statut vaut 'publiee'.
 * Un lieu n'est visible que s'il est valide ET actif, comme partout sur le site.
 */
class VilleModel
{
    /**
     * Nombre total de villes publiees (pour calculer le nombre de pages).
     */
    public function compterPubliees(): int
    {
        $requete = db()->prepare('SELECT COUNT(*) FROM ville WHERE statut = \'publiee\'');
        $requete->execute();

        return (int) $requete->fetchColumn();
    }

    /**
     * Une page de villes publiees, pour la page "Les villes".
     *
     * $limite   : nombre de villes par page (16)
     * $decalage : nombre de villes a sauter (0 pour la page 1, 16 pour la page 2...)
     *
     * Pour chaque ville : sa region et le nombre de lieux visibles.
     */
    public function listerPubliees(int $limite, int $decalage): array
    {
        $requete = db()->prepare(
            'SELECT
                v.id_ville,
                v.nom,
                v.description,
                r.nom AS region,
                (
                    SELECT COUNT(*)
                    FROM lieu l
                    WHERE l.id_ville = v.id_ville
                      AND l.decision = \'valide\'
                      AND l.actif = TRUE
                ) AS nombre_lieux
             FROM ville v
             INNER JOIN region r
                ON r.id_region = v.id_region
             WHERE v.statut = \'publiee\'
             ORDER BY v.nom
             LIMIT :limite OFFSET :decalage'
        );

        // LIMIT et OFFSET doivent etre des entiers : on le precise a PDO.
        $requete->bindValue('limite', $limite, PDO::PARAM_INT);
        $requete->bindValue('decalage', $decalage, PDO::PARAM_INT);
        $requete->execute();

        return $requete->fetchAll();
    }

    /**
     * Les photos des villes demandees (seulement celles de la page affichee),
     * pour le diaporama au survol des cartes.
     *
     * $idsVilles : liste d'identifiants, par exemple [3, 7, 12]
     */
    public function listerPhotosVilles(array $idsVilles): array
    {
        if (empty($idsVilles)) {
            return [];
        }

        // Autant de "?" que d'identifiants : IN (?, ?, ?)
        $marques = implode(', ', array_fill(0, count($idsVilles), '?'));

        $requete = db()->prepare(
            "SELECT id_ville, chemin
             FROM photo_ville
             WHERE id_ville IN ($marques)
             ORDER BY id_ville, ordre, id_photo"
        );

        $requete->execute(array_values($idsVilles));

        return $requete->fetchAll();
    }

    /**
     * Une ville publiee, avec le nom de sa region, ou null si elle n'existe pas
     * ou n'est pas publiee (le visiteur aura alors une page 404).
     */
    public function trouverPubliee(int $id): ?array
    {
        $requete = db()->prepare(
            'SELECT
                v.id_ville,
                v.nom,
                v.description,
                v.latitude,
                v.longitude,
                r.nom AS region
             FROM ville v
             INNER JOIN region r
                ON r.id_region = v.id_region
             WHERE v.id_ville = :id
               AND v.statut = \'publiee\''
        );

        $requete->execute(['id' => $id]);

        return $requete->fetch() ?: null;
    }

    /**
     * Les photos de la ville, dans l'ordre du diaporama.
     */
    public function listerPhotos(int $id): array
    {
        $requete = db()->prepare(
            'SELECT id_photo, chemin, legende
             FROM photo_ville
             WHERE id_ville = :id
             ORDER BY ordre, id_photo'
        );

        $requete->execute(['id' => $id]);

        return $requete->fetchAll();
    }

    /**
     * Les quartiers de la ville, par ordre alphabetique.
     */
    public function listerQuartiers(int $id): array
    {
        $requete = db()->prepare(
            'SELECT id_quartier, nom
             FROM quartier
             WHERE id_ville = :id
             ORDER BY nom'
        );

        $requete->execute(['id' => $id]);

        return $requete->fetchAll();
    }

    /**
     * Nombre de lieux visibles de la ville, par statut.
     * Renvoie par exemple ['celebre' => 12, 'pepite' => 5].
     */
    public function compterLieuxParStatut(int $id): array
    {
        $requete = db()->prepare(
            'SELECT statut, COUNT(*) AS nombre
             FROM lieu
             WHERE id_ville = :id
               AND decision = \'valide\'
               AND actif = TRUE
             GROUP BY statut'
        );

        $requete->execute(['id' => $id]);

        $compte = ['celebre' => 0, 'pepite' => 0];

        foreach ($requete->fetchAll() as $ligne) {
            $compte[$ligne['statut']] = (int) $ligne['nombre'];
        }

        return $compte;
    }

    /**
     * Apercu des lieux visibles de la ville pour UN statut ('celebre' ou 'pepite').
     *
     * $limite : nombre maximum de lieux (8 sur la fiche ville = 2 rangees de 4).
     * Pour chaque lieu : son quartier, sa note moyenne et son nombre d'avis visibles.
     * Les types et les photos sont lus a part (listerTypesLieux, listerPhotosLieux).
     * Les mieux notes d'abord ; les lieux sans avis a la fin.
     */
    public function listerLieux(int $id, string $statut, int $limite): array
    {
        $requete = db()->prepare(
            'SELECT
                l.id_lieu,
                l.nom,
                l.statut,
                q.nom AS quartier,
                (
                    SELECT AVG(e.note)
                    FROM evalue e
                    WHERE e.id_lieu = l.id_lieu
                      AND e.visible = TRUE
                ) AS moyenne,
                (
                    SELECT COUNT(*)
                    FROM evalue e
                    WHERE e.id_lieu = l.id_lieu
                      AND e.visible = TRUE
                ) AS nombre_avis
             FROM lieu l
             LEFT JOIN quartier q
                ON q.id_quartier = l.id_quartier
             WHERE l.id_ville = :id
               AND l.statut = :statut
               AND l.decision = \'valide\'
               AND l.actif = TRUE
             ORDER BY moyenne IS NULL, moyenne DESC, nombre_avis DESC, l.nom
             LIMIT :limite'
        );

        $requete->bindValue('id', $id, PDO::PARAM_INT);
        $requete->bindValue('statut', $statut);
        $requete->bindValue('limite', $limite, PDO::PARAM_INT);
        $requete->execute();

        return $requete->fetchAll();
    }

    /**
     * Les types (Manger, Voir, Faire, Sortir) des lieux visibles de la ville,
     * une ligne par couple lieu / type, pour afficher chaque type en badge.
     * Le controleur les range ensuite par lieu.
     */
    public function listerTypesLieux(int $idVille): array
    {
        $requete = db()->prepare(
            'SELECT lt.id_lieu, t.libelle
             FROM lieu_type lt
             INNER JOIN type_lieu t
                ON t.id_type = lt.id_type
             INNER JOIN lieu l
                ON l.id_lieu = lt.id_lieu
             WHERE l.id_ville = :id
               AND l.decision = \'valide\'
               AND l.actif = TRUE
             ORDER BY lt.id_lieu, t.libelle'
        );

        $requete->execute(['id' => $idVille]);

        return $requete->fetchAll();
    }

    /**
     * TOUTES les photos visibles des lieux visibles de la ville, en une seule requete.
     *
     * Le controleur les range ensuite par lieu : une requete pour toute la page,
     * au lieu d'une requete par lieu.
     */
    public function listerPhotosLieux(int $idVille): array
    {
        $requete = db()->prepare(
            'SELECT p.id_lieu, p.chemin
             FROM photo_lieu p
             INNER JOIN lieu l
                ON l.id_lieu = p.id_lieu
             WHERE l.id_ville = :id
               AND l.decision = \'valide\'
               AND l.actif = TRUE
               AND p.visible = TRUE
             ORDER BY p.id_lieu, p.ordre, p.id_photo'
        );

        $requete->execute(['id' => $idVille]);

        return $requete->fetchAll();
    }
}
