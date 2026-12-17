<?php
/**
 * Compte utilisateur : connexion, inscription, déconnexion (Mouhammed).
 */
class CompteController extends Controller
{
    private const POLICES = 'https://fonts.googleapis.com/css2?family=Rubik:wght@500&family=IBM+Plex+Sans:wght@400;500&display=swap';

    public function connexion(): void
    {
        if (utilisateurConnecte() !== null) {
            $this->rediriger('accueil');
        }

        // Lu en GET (lien "?route=connexion&retour=...") ou en POST (champ caché du
        // formulaire, qui le reporte d'un essai à l'autre) : toujours la même valeur.
        $retourBrut = $_POST['retour'] ?? $_GET['retour'] ?? null;
        $retour = $this->retourValide(is_string($retourBrut) ? $retourBrut : null);

        $request = new ConnexionRequest();

        if ($request->valide()) {
            $email = $request->emailNormalise('email');
            $modele = new UtilisateurModel();
            $utilisateur = $modele->trouverPourConnexion($email);

            if ($utilisateur === null) {
                $request->identifiantsInconnus();
            } elseif ((int) $utilisateur['secondes_attente'] > 0) {
                // Trop de tentatives : on ne vérifie même pas le mot de passe, et on ne
                // touche pas au compteur (sinon l'attente recommencerait à chaque essai).
                $request->tropDeTentatives((int) $utilisateur['secondes_attente']);
            } elseif (!password_verify($request->get('mot_de_passe'), $utilisateur['mot_de_passe'])) {
                $modele->enregistrerEchec((int) $utilisateur['id_utilisateur']);
                $request->identifiantsInconnus();
            } elseif (!$utilisateur['actif']) {
                $request->compteDesactive();
            } elseif ($utilisateur['suspendu']) {
                $motif = $modele->dernierMotifSuspension((int) $utilisateur['id_utilisateur']);
                $request->compteSuspendu($utilisateur['fin_suspension'], $motif);
            } else {
                // Succès. password_needs_rehash() : si l'empreinte a été créée avec un
                // réglage de bcrypt plus ancien (moins solide), on la renouvelle au
                // passage — on a justement le mot de passe en clair sous la main.
                $nouveauHash = password_needs_rehash($utilisateur['mot_de_passe'], PASSWORD_DEFAULT)
                    ? password_hash($request->get('mot_de_passe'), PASSWORD_DEFAULT)
                    : null;

                $modele->enregistrerConnexion((int) $utilisateur['id_utilisateur'], $nouveauHash);
                connecter((int) $utilisateur['id_utilisateur']);

                $this->rediriger($retour ?? 'accueil', sprintf(ConnexionRequest::CONNECTE, $utilisateur['pseudo']));
            }
        }

        $this->afficher('compte/connexion', [
            'request' => $request,
            'alerte' => $request->alerte(),
            'retour' => $retour,
            'lienMotDePasseOublie' => true,
        ], titre: 'Connexion', css: 'compte', theme: 'verre', polices: self::POLICES);
    }

    public function inscription(): void
    {
        if (utilisateurConnecte() !== null) {
            $this->rediriger('accueil');
        }

        $request = new InscriptionRequest();
        $modele = new UtilisateurModel();

        if ($request->valide()) {
            $email = $request->emailNormalise('email');
            $pseudo = $request->get('pseudo');

            // Les deux vérifications sont faites, même si la première échoue déjà :
            // le visiteur voit les deux erreurs d'un coup, pas l'une après l'autre.
            if ($modele->emailExiste($email)) {
                $request->emailDejaUtilise();
            }

            if ($modele->pseudoExiste($pseudo)) {
                $request->pseudoDejaUtilise();
            }
        }

        if ($request->valide()) {
            $hash = password_hash($request->get('mot_de_passe'), PASSWORD_DEFAULT);
            $nouvelId = null;

            try {
                $nouvelId = $modele->ajouter(
                    $request->get('prenom'),
                    $request->get('nom'),
                    $pseudo,
                    $email,
                    $hash
                );
            } catch (PDOException $erreur) {
                // 23000 = contrainte UNIQUE violée : deux inscriptions avec le même
                // pseudo ou e-mail à la même seconde (très rare, mais possible). On
                // refait les deux vérifications pour afficher un message clair, plutôt
                // qu'une erreur SQL illisible. Toute autre erreur est anormale : on la
                // laisse remonter (elle finira dans le journal du serveur).
                if ($erreur->getCode() !== '23000') {
                    throw $erreur;
                }

                if ($modele->emailExiste($email)) {
                    $request->emailDejaUtilise();
                }

                if ($modele->pseudoExiste($pseudo)) {
                    $request->pseudoDejaUtilise();
                }
            }

            if ($nouvelId !== null) {
                connecter($nouvelId);
                $this->rediriger('accueil', sprintf(InscriptionRequest::BIENVENUE, $pseudo));
            }
        }

        $this->afficher('compte/inscription', [
            'request' => $request,
        ], titre: 'Créer un compte', css: 'compte', theme: 'verre', polices: self::POLICES);
    }

    /**
     * GET  : affiche le formulaire (juste l'e-mail).
     * POST : envoie le lien de réinitialisation si le compte existe et est actif.
     */
    public function motDePasseOublie(): void
    {
        if (utilisateurConnecte() !== null) {
            $this->rediriger('accueil');
        }

        $request = new DemandeReinitialisationRequest();

        if ($request->valide()) {
            $email = $request->emailNormalise('email');
            $modele = new UtilisateurModel();
            $utilisateur = $modele->trouverParEmail($email);

            if ($utilisateur !== null && $utilisateur['actif']) {
                $jetonBrut = $modele->genererJetonReinitialisation((int) $utilisateur['id_utilisateur']);
                $lien = $this->urlAbsolue('mot-de-passe-oublie/reinitialiser') . '&jeton=' . urlencode($jetonBrut);

                Mailer::envoyerReinitialisation($email, $utilisateur['pseudo'], $lien);
            }

            // Le message est TOUJOURS le même, que le compte existe ou non, qu'il soit
            // actif ou non, que l'envoi du mail ait réussi ou échoué : révéler une
            // différence permettrait à n'importe qui de deviner quelles adresses sont
            // inscrites sur le site (énumération de comptes), juste en regardant la
            // réponse du formulaire.
            $this->rediriger(
                'connexion',
                'Si un compte existe avec cette adresse, un lien de réinitialisation vient de vous être envoyé.'
            );
        }

        $this->afficher('compte/mot_de_passe_oublie', [
            'request' => $request,
        ], titre: 'Mot de passe oublié', css: 'compte', theme: 'verre', polices: self::POLICES);
    }

    /**
     * Page atteinte depuis le lien du mail (?route=mot-de-passe-oublie/reinitialiser&jeton=...).
     * Le jeton est lu en GET (lien du mail) ou en POST (champ caché du formulaire, reporté
     * d'un essai à l'autre) : même pattern que 'retour' sur connexion().
     */
    public function reinitialiserMotDePasse(): void
    {
        $jetonBrut = $_GET['jeton'] ?? $_POST['jeton'] ?? '';
        $jetonBrut = is_string($jetonBrut) ? $jetonBrut : '';

        $modele = new UtilisateurModel();
        $utilisateur = $jetonBrut !== '' ? $modele->trouverParJetonValide($jetonBrut) : null;

        if ($utilisateur === null) {
            $this->afficher('compte/reinitialiser_mot_de_passe', [
                'jetonValide' => false,
                'jeton' => $jetonBrut,
                'request' => null,
            ], titre: 'Lien invalide', css: 'compte', theme: 'verre', polices: self::POLICES);

            return;
        }

        $request = new ReinitialiserMotDePasseRequest();

        if ($request->valide()) {
            $hash = password_hash($request->get('nouveau_mot_de_passe'), PASSWORD_DEFAULT);
            $modele->reinitialiserMotDePasse((int) $utilisateur['id_utilisateur'], $hash);

            $this->rediriger('connexion', 'Mot de passe réinitialisé, vous pouvez vous connecter.');
        }

        $this->afficher('compte/reinitialiser_mot_de_passe', [
            'jetonValide' => true,
            'jeton' => $jetonBrut,
            'request' => $request,
        ], titre: 'Nouveau mot de passe', css: 'compte', theme: 'verre', polices: self::POLICES);
    }

    /**
     * URL ABSOLUE (avec le schéma et le nom d'hôte) vers une route : nécessaire pour le
     * lien envoyé par e-mail, lu en dehors du navigateur (contrairement à un lien
     * "?route=..." classique, qui ne marche que parce qu'on est déjà sur le site).
     */
    private function urlAbsolue(string $route): string
    {
        $schema = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $dossier = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

        return $schema . '://' . $_SERVER['HTTP_HOST'] . $dossier . '/?route=' . $route;
    }

    public function deconnexion(): void
    {
        $this->exigerPost();
        deconnecter();
        $this->rediriger('accueil', ConnexionRequest::DECONNEXION);
    }

    /**
     * Valide la destination d'un retour après connexion : un simple nom de route, avec
     * un éventuel "&id=123", qui existe réellement dans app/routes.php et n'est ni la
     * connexion, ni l'inscription, ni la déconnexion. Sinon, null (-> l'accueil).
     *
     * Jamais une URL complète ni "//..." : la regex n'autorise que des lettres
     * minuscules, chiffres, "/" et "-", donc ni ":" (http:), ni "." (exemple.com).
     */
    private function retourValide(?string $retour): ?string
    {
        if ($retour === null || preg_match('#^[a-z0-9/-]+(&id=[0-9]+)?$#', $retour) !== 1) {
            return null;
        }

        $route = explode('&', $retour, 2)[0];

        if (!routeExiste($route) || in_array($route, ['connexion', 'inscription', 'deconnexion'], true)) {
            return null;
        }

        return $retour;
    }
}
