<?php
/**
 * Classe de base pour tous les validateurs.
 * Un validateur vérifie les données d'un formulaire et stocke un message d'erreur
 * par champ en défaut, pour pouvoir le réafficher juste sous le champ concerné.
 */
abstract class Validator
{
    /** @var array<string, string> Clé = nom du champ, valeur = message d'erreur. */
    protected array $erreurs = [];

    /**
     * Enregistre une erreur sur un champ. Si le champ a déjà une erreur, on garde la première
     * (la plus utile) et on ignore les suivantes.
     */
    protected function ajouterErreur(string $champ, string $message): void
    {
        if (!isset($this->erreurs[$champ])) {
            $this->erreurs[$champ] = $message;
        }
    }

    public function estValide(): bool
    {
        return empty($this->erreurs);
    }

    /** @return array<string, string> */
    public function erreurs(): array
    {
        return $this->erreurs;
    }

    public function erreur(string $champ): ?string
    {
        return $this->erreurs[$champ] ?? null;
    }
}
