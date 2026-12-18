<?php
// Table type_lieu : Restos et cafés, Musées et monuments, Balades et activités, Bars et soirées
class TypeLieuModel
{
    public function lister(): array
    {
        return db()->query('SELECT id_type, libelle FROM type_lieu ORDER BY id_type')
                   ->fetchAll();
    }
}
