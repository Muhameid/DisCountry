<?php
/**
 * MODÈLE de la table `utilisateur` (avec son rôle, lu dans la table `role`).
 *
 * Connexion, inscription, déconnexion : toutes les requêtes SQL qui touchent un compte
 * utilisateur sont ici, nulle part ailleurs (voir CompteController, qui appelle ces
 * méthodes mais n'écrit lui-même aucun SQL).
 */
class UtilisateurModel
{
    /**
     * L'utilisateur, avec le code de son rôle, SEULEMENT s'il a le droit d'utiliser le
     * site en ce moment : compte actif ET pas de suspension en cours. Sinon null.
     *
     * Le mot de passe n'est volontairement PAS sélectionné : cette ligne circule dans
     * tout le site (gabarit, contrôleurs), l'empreinte n'a rien à y faire.
     *
     * avatar et libelle_role sont inclus (en plus de code_role) depuis la refonte de la
     * nav : le menu déroulant du gabarit (header.php) affiche l'avatar et le libellé du
     * rôle pour TOUT utilisateur connecté, sur toutes les pages — pas seulement sur Mon
     * profil (trouverProfil()). Même ligne déjà lue, juste deux colonnes de plus.
     */
    public function trouverActif(int $id): ?array
    {
        $requete = db()->prepare(
            'SELECT u.id_utilisateur, u.pseudo, u.nom, u.prenom, u.email, u.avatar,
                    r.code AS code_role, r.libelle AS libelle_role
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

    /**
     * Les données nécessaires pour vérifier une connexion, PAR E-MAIL (unique en base).
     * Deux valeurs sont calculées PAR MYSQL plutôt qu'en PHP, pour qu'aucun écart
     * d'horloge entre le serveur web et le serveur de base ne puisse fausser le calcul :
     *   - suspendu         : une suspension est-elle en cours, MAINTENANT ;
     *   - secondes_attente : à partir du 3e échec, 30 secondes de plus par échec
     *                        supplémentaire, décomptées depuis le dernier échec.
     * Le mot de passe, lui, EST sélectionné ici : c'est le seul endroit du site qui en
     * a besoin (password_verify), juste après cet appel.
     */
    public function trouverPourConnexion(string $email): ?array
    {
        $requete = db()->prepare(
            'SELECT id_utilisateur, pseudo, mot_de_passe, actif, fin_suspension,
                    (fin_suspension IS NOT NULL AND fin_suspension > NOW()) AS suspendu,
                    CASE WHEN nb_echecs_connexion >= 3
                         THEN GREATEST(0, 30 * (nb_echecs_connexion - 2)
                                          - TIMESTAMPDIFF(SECOND, dernier_echec_connexion, NOW()))
                         ELSE 0
                    END AS secondes_attente
               FROM utilisateur
              WHERE email = :email'
        );
        $requete->execute(['email' => $email]);

        return $requete->fetch() ?: null;
    }

    /** Un mot de passe faux de plus : incrémente le compteur, note l'heure. */
    public function enregistrerEchec(int $id): void
    {
        $requete = db()->prepare(
            'UPDATE utilisateur
                SET nb_echecs_connexion = nb_echecs_connexion + 1,
                    dernier_echec_connexion = NOW()
              WHERE id_utilisateur = :id'
        );
        $requete->execute(['id' => $id]);
    }

    /**
     * Connexion réussie : remet le compteur d'échecs à 0, efface la date du dernier
     * échec, note la date de connexion. $nouveauHash sert à moderniser au passage
     * l'empreinte du mot de passe (password_needs_rehash) si elle est devenue trop
     * ancienne ; null si rien à changer.
     */
    public function enregistrerConnexion(int $id, ?string $nouveauHash): void
    {
        if ($nouveauHash === null) {
            $requete = db()->prepare(
                'UPDATE utilisateur
                    SET nb_echecs_connexion = 0,
                        dernier_echec_connexion = NULL,
                        derniere_connexion = NOW(),
                        jeton_reinit_hash = NULL,
                        jeton_reinit_expire_le = NULL
                  WHERE id_utilisateur = :id'
            );
            $requete->execute(['id' => $id]);

            return;
        }

        $requete = db()->prepare(
            'UPDATE utilisateur
                SET nb_echecs_connexion = 0,
                    dernier_echec_connexion = NULL,
                    derniere_connexion = NOW(),
                    mot_de_passe = :mot_de_passe,
                    jeton_reinit_hash = NULL,
                    jeton_reinit_expire_le = NULL
              WHERE id_utilisateur = :id'
        );
        $requete->execute(['mot_de_passe' => $nouveauHash, 'id' => $id]);
    }

    /** Le motif de la dernière suspension de ce compte, ou null si on ne l'a pas noté. */
    public function dernierMotifSuspension(int $id): ?string
    {
        $requete = db()->prepare(
            "SELECT motif
               FROM journal_moderation
              WHERE action = 'suspendre_membre' AND id_utilisateur_cible = :id
              ORDER BY date_action DESC
              LIMIT 1"
        );
        $requete->execute(['id' => $id]);

        $ligne = $requete->fetch();

        return $ligne['motif'] ?? null;
    }

    /**
     * $idAExclure : pour la page profil, modifier ses infos SANS changer d'e-mail ne
     * doit pas être rejeté comme "déjà utilisé" (c'est le sien). Absent (null) à
     * l'inscription, où il n'y a encore aucun compte à exclure.
     */
    public function emailExiste(string $email, ?int $idAExclure = null): bool
    {
        $requete = db()->prepare(
            'SELECT 1 FROM utilisateur
              WHERE email = :email AND id_utilisateur != :id_a_exclure'
        );
        $requete->execute(['email' => $email, 'id_a_exclure' => $idAExclure ?? 0]);

        return $requete->fetch() !== false;
    }

    /** Même raison que emailExiste() ci-dessus. */
    public function pseudoExiste(string $pseudo, ?int $idAExclure = null): bool
    {
        $requete = db()->prepare(
            'SELECT 1 FROM utilisateur
              WHERE pseudo = :pseudo AND id_utilisateur != :id_a_exclure'
        );
        $requete->execute(['pseudo' => $pseudo, 'id_a_exclure' => $idAExclure ?? 0]);

        return $requete->fetch() !== false;
    }

    /**
     * Les informations affichées sur l'onglet "Infos" de la page profil : en plus de
     * trouverActif(), l'avatar et la date d'inscription (jamais nécessaires ailleurs,
     * donc pas ajoutées à trouverActif() qui est relu à CHAQUE page).
     */
    public function trouverProfil(int $id): ?array
    {
        $requete = db()->prepare(
            'SELECT u.id_utilisateur, u.pseudo, u.nom, u.prenom, u.email, u.avatar,
                    u.date_inscription, r.code AS code_role, r.libelle AS libelle_role
               FROM utilisateur u
               JOIN role r ON r.id_role = u.id_role
              WHERE u.id_utilisateur = :id'
        );
        $requete->execute(['id' => $id]);

        return $requete->fetch() ?: null;
    }

    /** Mot de passe actuel (empreinte), pour password_verify() avant de le changer. */
    public function trouverMotDePasse(int $id): ?string
    {
        $requete = db()->prepare('SELECT mot_de_passe FROM utilisateur WHERE id_utilisateur = :id');
        $requete->execute(['id' => $id]);

        $ligne = $requete->fetch();

        return $ligne !== false ? $ligne['mot_de_passe'] : null;
    }

    /** Onglet "Infos" : prénom, nom, pseudo, e-mail. Jamais le mot de passe ici. */
    public function modifierInfos(int $id, string $prenom, string $nom, string $pseudo, string $email): void
    {
        $requete = db()->prepare(
            'UPDATE utilisateur
                SET prenom = :prenom, nom = :nom, pseudo = :pseudo, email = :email
              WHERE id_utilisateur = :id'
        );
        $requete->execute([
            'prenom' => $prenom,
            'nom' => $nom,
            'pseudo' => $pseudo,
            'email' => $email,
            'id' => $id,
        ]);
    }

    /** Onglet "Mot de passe". $hash = password_hash() du NOUVEAU mot de passe. */
    public function modifierMotDePasse(int $id, string $hash): void
    {
        $requete = db()->prepare(
            'UPDATE utilisateur
                SET mot_de_passe = :mot_de_passe,
                    jeton_reinit_hash = NULL,
                    jeton_reinit_expire_le = NULL
              WHERE id_utilisateur = :id'
        );
        $requete->execute(['mot_de_passe' => $hash, 'id' => $id]);
    }

    /**
     * Le compte correspondant à cet e-mail (unique en base), ou null.
     * $actif sert à CompteController::motDePasseOublie() : on ne génère jamais de jeton
     * pour un compte désactivé.
     */
    public function trouverParEmail(string $email): ?array
    {
        $requete = db()->prepare('SELECT id_utilisateur, pseudo, actif FROM utilisateur WHERE email = :email');
        $requete->execute(['email' => $email]);

        return $requete->fetch() ?: null;
    }

    /**
     * Génère un jeton de réinitialisation de mot de passe, valable 2 heures, et le
     * range en base (sous forme de hachage SHA-256 : jamais le jeton en clair, comme un
     * mot de passe). Renvoie le jeton EN CLAIR, uniquement pour construire le lien du
     * mail — il n'est jamais stocké nulle part.
     */
    public function genererJetonReinitialisation(int $id): string
    {
        $jetonBrut = bin2hex(random_bytes(32));

        $requete = db()->prepare(
            'UPDATE utilisateur
                SET jeton_reinit_hash = :hash,
                    jeton_reinit_expire_le = DATE_ADD(NOW(), INTERVAL 2 HOUR)
              WHERE id_utilisateur = :id'
        );
        $requete->execute(['hash' => hash('sha256', $jetonBrut), 'id' => $id]);

        return $jetonBrut;
    }

    /**
     * Le compte correspondant à un jeton de réinitialisation ENCORE valide (pas expiré,
     * compte actif), ou null. Le jeton reçu (en clair, dans le lien du mail) est
     * rehaché ici pour être comparé au hachage stocké en base.
     */
    public function trouverParJetonValide(string $jetonBrut): ?array
    {
        $requete = db()->prepare(
            'SELECT id_utilisateur, pseudo
               FROM utilisateur
              WHERE jeton_reinit_hash = :hash
                AND jeton_reinit_expire_le > NOW()
                AND actif = TRUE'
        );
        $requete->execute(['hash' => hash('sha256', $jetonBrut)]);

        return $requete->fetch() ?: null;
    }

    /**
     * Remplace le mot de passe ET efface le jeton de réinitialisation dans la MÊME
     * requête : c'est ce qui rend le jeton inutilisable une seconde fois (point de
     * sécurité central de toute la fonctionnalité "mot de passe oublié").
     */
    public function reinitialiserMotDePasse(int $id, string $hash): void
    {
        $requete = db()->prepare(
            'UPDATE utilisateur
                SET mot_de_passe = :mot_de_passe,
                    jeton_reinit_hash = NULL,
                    jeton_reinit_expire_le = NULL
              WHERE id_utilisateur = :id'
        );
        $requete->execute(['mot_de_passe' => $hash, 'id' => $id]);
    }

    /**
     * Crée un nouveau membre (rôle 'membre' uniquement : impossible de s'inscrire
     * admin ou modérateur) et renvoie son id. derniere_connexion est remplie tout de
     * suite : s'inscrire compte comme une première connexion.
     */
    public function ajouter(string $prenom, string $nom, string $pseudo, string $email, string $hash): int
    {
        $requete = db()->prepare(
            "INSERT INTO utilisateur (prenom, nom, pseudo, email, mot_de_passe, id_role, derniere_connexion)
             VALUES (:prenom, :nom, :pseudo, :email, :mot_de_passe,
                     (SELECT id_role FROM role WHERE code = 'membre'), NOW())"
        );
        $requete->execute([
            'prenom' => $prenom,
            'nom' => $nom,
            'pseudo' => $pseudo,
            'email' => $email,
            'mot_de_passe' => $hash,
        ]);

        return (int) db()->lastInsertId();
    }
}
