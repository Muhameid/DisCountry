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
    public function connexionAdmin(): void
    {
        Auth::connecter(
            idUtilisateur: 0, // 0 = compte fictif, n'existe pas réellement en base
            pseudo: 'admin_dev',
            codeRole: 'admin'
        );

        Flash::ajouter('succes', 'Connecté en tant qu\'admin de test (route de développement).');
        $this->rediriger('faq/admin-liste');
    }
}
