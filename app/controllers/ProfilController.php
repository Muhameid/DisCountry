<?php
/**
 * Page "Mon profil" (?route=profil) : réservée à tout utilisateur connecté, quel que
 * soit son rôle. Une seule vue, plusieurs onglets gérés en JS (profil.js) — ce
 * contrôleur ne connaît qu'une page, même si le visiteur vient de valider le
 * formulaire "Infos" ou "Mot de passe".
 */
class ProfilController extends Controller
{
    public function index(): void
    {
        $this->exigerRole('membre', 'commercant', 'moderateur', 'admin');

        $this->rendreProfil(new ModifierInfosRequest(), new ModifierMotDePasseRequest());
    }

    /** Onglet "Infos", bouton Enregistrer. */
    public function modifierInfos(): void
    {
        $this->exigerRole('membre', 'commercant', 'moderateur', 'admin');

        $idUtilisateur = (int) utilisateurConnecte()['id_utilisateur'];
        $request = new ModifierInfosRequest();
        $modele = new UtilisateurModel();

        if ($request->valide()) {
            $email = $request->emailNormalise('email');
            $pseudo = $request->get('pseudo');

            // Les deux vérifications sont faites même si la première échoue déjà,
            // comme CompteController::inscription() : les deux erreurs d'un coup.
            if ($modele->emailExiste($email, $idUtilisateur)) {
                $request->emailDejaUtilise();
            }

            if ($modele->pseudoExiste($pseudo, $idUtilisateur)) {
                $request->pseudoDejaUtilise();
            }
        }

        if ($request->valide()) {
            try {
                $modele->modifierInfos(
                    $idUtilisateur,
                    $request->get('prenom'),
                    $request->get('nom'),
                    $pseudo,
                    $email
                );
            } catch (PDOException $erreur) {
                // 23000 = contrainte UNIQUE violée : deux modifications au même
                // moment avec le même pseudo/e-mail (très rare), même filet de
                // sécurité qu'à l'inscription.
                if ($erreur->getCode() !== '23000') {
                    throw $erreur;
                }

                if ($modele->emailExiste($email, $idUtilisateur)) {
                    $request->emailDejaUtilise();
                }

                if ($modele->pseudoExiste($pseudo, $idUtilisateur)) {
                    $request->pseudoDejaUtilise();
                }
            }

            if ($request->valide()) {
                $this->rediriger('profil', 'Vos informations ont été mises à jour.');
            }
        }

        ajouterMessage('erreur', 'Corrigez les erreurs ci-dessous.');
        $this->rendreProfil($request, new ModifierMotDePasseRequest(), 'infos');
    }

    /** Onglet "Mot de passe", bouton Enregistrer. */
    public function modifierMotDePasse(): void
    {
        $this->exigerRole('membre', 'commercant', 'moderateur', 'admin');

        $utilisateur = utilisateurConnecte();
        $idUtilisateur = (int) $utilisateur['id_utilisateur'];
        $request = new ModifierMotDePasseRequest();
        $modele = new UtilisateurModel();

        if ($request->valide()) {
            $hashActuel = $modele->trouverMotDePasse($idUtilisateur);
            $nouveau = $request->get('nouveau_mot_de_passe');

            if (!password_verify($request->get('ancien_mot_de_passe'), $hashActuel)) {
                $request->ancienIncorrect();
            } elseif (password_verify($nouveau, $hashActuel)) {
                $request->nouveauIdentiqueAncien();
            } elseif (
                mb_strtolower($nouveau) === mb_strtolower($utilisateur['pseudo'])
                || mb_strtolower($nouveau) === mb_strtolower($utilisateur['email'])
            ) {
                $request->nouveauEstIdentifiant();
            }
        }

        if ($request->valide()) {
            $modele->modifierMotDePasse($idUtilisateur, password_hash($request->get('nouveau_mot_de_passe'), PASSWORD_DEFAULT));
            $this->rediriger('profil', 'Votre mot de passe a été modifié.');
        }

        ajouterMessage('erreur', 'Corrigez les erreurs ci-dessous.');
        $this->rendreProfil(new ModifierInfosRequest(), $request, 'mot-de-passe');
    }

    /**
     * Bouton "Retirer" sur une minicarte de l'onglet Favoris. Pas de formulaire à valider.
     * Réservé membre/commerçant : un admin/modérateur n'a pas de favoris (voir
     * rendreProfil(), qui masque aussi l'onglet entier du menu pour ces 2 rôles).
     */
    public function retirerFavori(): void
    {
        $this->exigerRole('membre', 'commercant');
        $this->exigerPost();

        $idLieu = (int) ($_POST['id_lieu'] ?? 0);
        (new FavoriModel())->retirer((int) utilisateurConnecte()['id_utilisateur'], $idLieu);

        $this->rediriger('profil', 'Retiré de vos favoris.');
    }

    /**
     * Rassemble tout ce dont la vue a besoin, pour les 3 chemins qui y mènent
     * (affichage normal, erreur sur "Infos", erreur sur "Mot de passe") : jamais de
     * logique dupliquée pour charger favoris/propositions/avis/etc.
     */
    private function rendreProfil(
        ModifierInfosRequest $requestInfos,
        ModifierMotDePasseRequest $requestMotDePasse,
        string $ongletActif = 'infos'
    ): void {
        $idUtilisateur = (int) utilisateurConnecte()['id_utilisateur'];
        $profil = (new UtilisateurModel())->trouverProfil($idUtilisateur);
        $profil['badge'] = calculerBadge((new LieuModel())->compterPepitesValidees($idUtilisateur));

        // Favoris/Propositions/Avis/Revendications/Signalements n'ont de sens que pour
        // un membre ou un commerçant : un admin/modérateur n'a rien à y voir. On ne se
        // contente pas de les laisser vides, on ne va même pas interroger ces tables, et
        // la vue masque entièrement ces onglets du menu pour ces 2 rôles.
        $estMembreOuCommercant = in_array($profil['code_role'], ['membre', 'commercant'], true);
        $estCommercant = $profil['code_role'] === 'commercant';

        $this->afficher('compte/profil', [
            'profil' => $profil,
            'requestInfos' => $requestInfos,
            'requestMotDePasse' => $requestMotDePasse,
            'ongletActif' => $ongletActif,
            'estMembreOuCommercant' => $estMembreOuCommercant,
            'favoris' => $estMembreOuCommercant ? (new FavoriModel())->listerDeUtilisateur($idUtilisateur) : [],
            'propositions' => $estMembreOuCommercant ? (new LieuModel())->listerProposees($idUtilisateur) : [],
            'avis' => $estMembreOuCommercant ? (new AvisModel())->listerDeUtilisateur($idUtilisateur) : [],
            'signalements' => $estMembreOuCommercant ? (new SignalementModel())->listerDeUtilisateur($idUtilisateur) : [],
            // Onglet réservé aux commerçants : pas la peine d'interroger la table sinon.
            'revendications' => $estCommercant
                ? (new RevendiqueModel())->listerDuCommercant($idUtilisateur)
                : [],
        ], titre: 'Mon profil', css: 'profil', theme: 'verre');
    }
}
