<?php
// Table etiquette (id_etiquette, libelle) : terrasse, pas cher, vue...
class EtiquetteModel
{
    public function lister(): array
    {
        return db()->query('SELECT id_etiquette, libelle FROM etiquette ORDER BY libelle')->fetchAll();
    }

    // Pour éviter les doublons : le libellé doit être unique dans la base
    public function existe(string $libelle): bool
    {
        $requete = db()->prepare('SELECT COUNT(*) FROM etiquette WHERE libelle = :libelle');
        $requete->execute(['libelle' => $libelle]);
        return $requete->fetchColumn() > 0;
    }

    public function ajouter(string $libelle): void
    {
        $requete = db()->prepare('INSERT INTO etiquette (libelle) VALUES (:libelle)');
        $requete->execute(['libelle' => $libelle]);
    }

    // Les lignes de "qualifie" partent avec (ON DELETE CASCADE dans la base)
    public function supprimer(int $id): void
    {
        $requete = db()->prepare('DELETE FROM etiquette WHERE id_etiquette = :id');
        $requete->execute(['id' => $id]);
    }
}
