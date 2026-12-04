<?php
/**
 * ROUTES DE TEST — en local uniquement.
 *
 * Elles n'existent que si MODE_DEV vaut true dans app/config.php ET que la requête vient
 * de l'ordinateur lui-même (voir la fin de app/routes.php). Elles servent à tester le
 * backoffice tant que la vraie page de connexion n'existe pas.
 *
 * Prérequis : au moins un compte avec le rôle "admin" dans la table utilisateur.
 */
class DevController extends Controller
{
    public function connexionAdmin(): void
    {
        $admin = (new UtilisateurModel())->trouverPremierAdmin();

        if ($admin === null) {
            ajouterMessage('erreur', 'Aucun compte admin actif en base : créez-en un dans la table utilisateur.');
            $this->rediriger('accueil');
        }

        connecter($admin['id_utilisateur']);
        $this->rediriger('admin/faq', 'Connecté en tant que ' . $admin['pseudo'] . ' (route de test).');
    }

    public function deconnexion(): void
    {
        deconnecter();
        $this->rediriger('accueil', 'Déconnecté.');
    }
}
