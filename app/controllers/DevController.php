<?php
/**
 * ===========================================================================
 *  CONTRÔLEUR DE DÉVELOPPEMENT — À SUPPRIMER AVANT LA DÉMO
 * ===========================================================================
 * Permet de tester le backoffice (réservé aux admins) sans avoir encore de
 * page de connexion. Ne touche PAS à la base : on place directement un admin
 * fictif en session, via les fonctions d'Auth.
 *
 * Supprimer ce fichier, et le lien vers lui, avant toute démonstration : il
 * permettrait à n'importe quel visiteur de se faire passer pour un admin.
 * ===========================================================================
 */
class DevController extends Controller
{
    /** Adresses considérées comme "la machine locale" (IPv4 et IPv6). */
    private const ADRESSES_LOCALES = ['127.0.0.1', '::1'];

    public function connexionAdmin(): void
    {
        // Hors de la machine locale, cette route n'existe pas : 404 plutôt que 403,
        // pour ne même pas laisser deviner qu'un tel raccourci existe.
        if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', self::ADRESSES_LOCALES, true)) {
            $this->afficherErreur(404);
            return;
        }

        Auth::connecter(
            idUtilisateur: 0, // 0 = compte fictif, n'existe pas réellement en base
            pseudo: 'admin_dev',
            codeRole: 'admin'
        );

        Flash::ajouter('succes', 'Connecté en tant qu\'admin de test (route de développement).');
        $this->rediriger('faq/admin-liste');
    }
}
