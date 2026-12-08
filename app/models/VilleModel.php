<?php
// Table ville
class VilleModel
{
    // Les villes publiées, par ordre alphabétique
    public function listerPubliees(): array
    {
        return db()->query('SELECT id_ville, nom, description FROM ville WHERE publiee = TRUE ORDER BY nom')
                   ->fetchAll();
    }
}
