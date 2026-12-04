<?php
/**
 * MODÈLE de la table `utilisateur` (avec son rôle, lu dans la table `role`).
 *
 * Pour l'instant, il ne sert qu'à savoir QUI est connecté (voir utilisateurConnecte()
 * dans app/outils.php). L'inscription et la connexion ajouteront ici leurs méthodes
 * (ajouter, trouverParEmail…).
 */
class UtilisateurModel
{
    /**
     * L'utilisateur, avec le code de son rôle, SEULEMENT s'il a le droit d'utiliser le
     * site en ce moment : compte actif ET pas de suspension en cours. Sinon null.
     *
     * Le mot de passe n'est volontairement PAS sélectionné : cette ligne circule dans
     * tout le site (gabarit, contrôleurs), l'empreinte n'a rien à y faire.
     */
    public function trouverActif(int $id): ?array
    {
        $requete = db()->prepare(
            'SELECT u.id_utilisateur, u.pseudo, u.nom, u.prenom, u.email, r.code AS code_role
               FROM utilisateur u
               JOIN role r ON r.id_role = u.id_role
              WHERE u.id_utilisateur = :id
                AND u.actif = TRUE
                AND (u.fin_suspension IS NULL OR u.fin_suspension <= NOW())'
        );
        $requete->execute(['id' => $id]);

        return $requete->fetch() ?: null;
    }

    /** Le premier compte admin actif (id_utilisateur, pseudo), ou null. Sert à la route de test. */
    public function trouverPremierAdmin(): ?array
    {
        return db()->query(
            "SELECT u.id_utilisateur, u.pseudo
               FROM utilisateur u
               JOIN role r ON r.id_role = u.id_role
              WHERE r.code = 'admin' AND u.actif = TRUE
              ORDER BY u.id_utilisateur
              LIMIT 1"
        )->fetch() ?: null;
    }
}
