<?php
/**
 * Classe de base pour tous les modèles.
 * Un modèle = une table. C'est le SEUL endroit du projet où on écrit du SQL.
 */
abstract class Model
{
    protected PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connexion();
    }
}
