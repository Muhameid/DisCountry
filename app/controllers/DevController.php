<?php
/**
 * ROUTES DE TEST en local uniquement.
 *
 * Elles n'existent que si MODE_DEV vaut true dans app/config.php
 * et que la requete vient de l'ordinateur lui-meme.
 */
class DevController extends Controller
{
    public function connexionAdmin(): void
    {
        $admin = (new UtilisateurModel())->trouverPremierAdmin();

        if ($admin === null) {
            ajouterMessage('erreur', 'Aucun compte admin actif en base.');
            $this->rediriger('accueil');
        }

        connecter($admin['id_utilisateur']);
        $this->rediriger('admin/faq', 'Connecte en tant que ' . $admin['pseudo'] . ' (route de test).');
    }

    public function deconnexion(): void
    {
        deconnecter();
        $this->rediriger('accueil', 'Deconnecte.');
    }
}