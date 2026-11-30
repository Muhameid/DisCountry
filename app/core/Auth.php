<?php
/**
 * Tout ce qui concerne la session utilisateur : connexion, rôle, mots de passe,
 * jeton CSRF. L'inscription et le formulaire de connexion seront ajoutés plus tard :
 * ici, on ne fait que préparer les outils.
 */
class Auth
{
    /**
     * Transforme un mot de passe en clair en une empreinte sûre à stocker en base.
     * Jamais l'inverse : on ne retrouve pas le mot de passe à partir de l'empreinte.
     */
    public static function hacherMotDePasse(string $motDePasseEnClair): string
    {
        return password_hash($motDePasseEnClair, PASSWORD_DEFAULT);
    }

    /**
     * Compare un mot de passe en clair (saisi au formulaire) à l'empreinte stockée en base.
     */
    public static function verifierMotDePasse(string $motDePasseEnClair, string $empreinte): bool
    {
        return password_verify($motDePasseEnClair, $empreinte);
    }

    /**
     * Ouvre la session pour un utilisateur déjà identifié (après vérification du mot de
     * passe par l'appelant). On régénère l'identifiant de session pour empêcher qu'une
     * session volée avant la connexion reste valable après.
     */
    public static function connecter(int $idUtilisateur, string $pseudo, string $codeRole): void
    {
        session_regenerate_id(true);

        $_SESSION['utilisateur'] = [
            'id'        => $idUtilisateur,
            'pseudo'    => $pseudo,
            'code_role' => $codeRole,
        ];
    }

    public static function deconnecter(): void
    {
        unset($_SESSION['utilisateur']);
        // On efface aussi le jeton CSRF : sinon il resterait valable pour le prochain
        // visiteur anonyme de cette même session.
        unset($_SESSION['jeton_csrf']);
        session_regenerate_id(true);
    }

    public static function estConnecte(): bool
    {
        return isset($_SESSION['utilisateur']);
    }

    /** Code du rôle courant ('membre', 'commercant', 'moderateur', 'admin'), ou null si invité. */
    public static function role(): ?string
    {
        return $_SESSION['utilisateur']['code_role'] ?? null;
    }

    public static function utilisateurConnecte(): ?array
    {
        return $_SESSION['utilisateur'] ?? null;
    }

    /**
     * Donne le jeton CSRF de la session en cours, en le créant s'il n'existe pas encore.
     * À placer dans un champ caché de CHAQUE formulaire :
     *   <input type="hidden" name="jeton_csrf" value="<?= e(Auth::jetonCsrf()) ?>">
     */
    public static function jetonCsrf(): string
    {
        if (empty($_SESSION['jeton_csrf'])) {
            $_SESSION['jeton_csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['jeton_csrf'];
    }

    /**
     * Vérifie le jeton reçu d'un formulaire POST contre celui de la session.
     * hash_equals() évite les attaques par mesure du temps de comparaison.
     */
    public static function jetonCsrfValide(?string $jetonRecu): bool
    {
        if (!$jetonRecu || empty($_SESSION['jeton_csrf'])) {
            return false;
        }

        return hash_equals($_SESSION['jeton_csrf'], $jetonRecu);
    }
}
