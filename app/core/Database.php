<?php
/**
 * Fournit une connexion PDO unique à la base de données.
 * Toute la base de code partage la même connexion (patron "singleton").
 */
class Database
{
    private static ?PDO $connexion = null;

    public static function connexion(): PDO
    {
        if (self::$connexion === null) {
            $parametres = require __DIR__ . '/../../config/database.php';

            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                $parametres['hote'],
                $parametres['nom_base'],
                $parametres['jeu_caracteres']
            );

            self::$connexion = new PDO(
                $dsn,
                $parametres['utilisateur'],
                $parametres['mot_de_passe'],
                [
                    // Les erreurs SQL lèvent une exception au lieu d'échouer silencieusement.
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    // Chaque ligne lue est un tableau associatif (clé = nom de colonne).
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        }

        return self::$connexion;
    }
}
