<?php
/**
 * CLASSE MÈRE DE TOUTES LES REQUESTS (une Request = un formulaire).
 *
 * Même idée que les "Form Requests" de Laravel : chaque formulaire a sa propre classe,
 * qui DÉCLARE ses règles, une par ligne. Exemple : app/requests/FaqRequest.php.
 *
 * Dès qu'on écrit "new FaqRequest()" dans un contrôleur, cette classe :
 *   1. regarde si le formulaire a été envoyé (requête POST) ;
 *   2. si oui, vérifie le jeton CSRF (automatique : impossible de l'oublier) ;
 *   3. nettoie les champs (espaces en trop au début et à la fin) ;
 *   4. applique les règles de la Request et retient les erreurs, champ par champ.
 *
 * Ensuite :
 *   - le contrôleur demande  : $request->valide()  puis  $request->donnees() ;
 *   - la vue demande          : $request->ancien('question')  et  $request->erreur('question').
 */
abstract class Request
{
    private bool $envoyee;

    /** @var array<string, mixed> Les champs reçus, nettoyés. */
    private array $donnees = [];

    /** @var array<string, string> Un message d'erreur par champ en défaut. */
    private array $erreurs = [];

    public function __construct()
    {
        $this->envoyee = ($_SERVER['REQUEST_METHOD'] === 'POST');

        if (!$this->envoyee) {
            return; // simple affichage du formulaire : rien à vérifier
        }

        verifierCsrf(); // jeton absent ou faux -> page 403, le script s'arrête ici

        foreach ($_POST as $champ => $valeur) {
            if ($champ === 'jeton_csrf') {
                continue; // le jeton a servi, il ne fait pas partie des données
            }
            // trim() retire les espaces au début et à la fin ; les cases à cocher multiples
            // (name="etiquettes[]") arrivent sous forme de tableau et sont gardées telles quelles.
            $this->donnees[$champ] = is_string($valeur) ? trim($valeur) : $valeur;
        }

        $this->regles();
    }

    /**
     * À écrire dans chaque Request : la liste des règles, une par ligne.
     * Exemple :
     *   $this->obligatoire('question', 'La question est obligatoire.');
     *   $this->longueurMax('question', 255);
     */
    abstract protected function regles(): void;


    // -----------------------------------------------------------------------
    //  Pour le CONTRÔLEUR
    // -----------------------------------------------------------------------

    /** Le formulaire a-t-il été envoyé ? (false = on vient juste d'arriver sur la page) */
    public function estEnvoyee(): bool
    {
        return $this->envoyee;
    }

    /** Envoyé ET sans aucune erreur. */
    public function valide(): bool
    {
        return $this->envoyee && $this->erreurs === [];
    }

    /** Tous les champs reçus, nettoyés. À n'utiliser qu'après valide(). */
    public function donnees(): array
    {
        return $this->donnees;
    }

    /** Un seul champ, sous forme de texte ('' s'il est absent). */
    public function get(string $champ): string
    {
        $valeur = $this->donnees[$champ] ?? '';

        return is_string($valeur) ? $valeur : '';
    }


    // -----------------------------------------------------------------------
    //  Pour la VUE
    // -----------------------------------------------------------------------

    /**
     * La valeur à remettre dans un champ du formulaire :
     *   - formulaire déjà envoyé  -> ce que le visiteur a tapé (il ne perd rien en cas d'erreur) ;
     *   - premier affichage       -> la valeur par défaut (vide pour un ajout,
     *                                la valeur en base pour une modification).
     *
     *   value="<?= e($request->ancien('question', $faq['question'])) ?>"
     */
    public function ancien(string $champ, string|int|null $parDefaut = ''): string
    {
        return $this->envoyee ? $this->get($champ) : (string) $parDefaut;
    }

    /** Le message d'erreur d'un champ, ou null s'il est correct. */
    public function erreur(string $champ): ?string
    {
        return $this->erreurs[$champ] ?? null;
    }


    // -----------------------------------------------------------------------
    //  Les RÈGLES disponibles (à utiliser dans regles())
    // -----------------------------------------------------------------------
    //  Fonctionnement commun :
    //   - un champ ne garde que sa PREMIÈRE erreur (la plus utile à l'utilisateur) ;
    //   - sauf obligatoire(), une règle ne dit rien sur un champ vide : un champ
    //     facultatif peut donc rester vide.

    protected function obligatoire(string $champ, string $message = 'Ce champ est obligatoire.'): void
    {
        if ($this->get($champ) === '') {
            $this->ajouterErreur($champ, $message);
        }
    }

    protected function longueurMax(string $champ, int $max, ?string $message = null): void
    {
        if (mb_strlen($this->get($champ)) > $max) {
            $this->ajouterErreur($champ, $message ?? "$max caractères maximum.");
        }
    }

    protected function longueurMin(string $champ, int $min, ?string $message = null): void
    {
        $valeur = $this->get($champ);

        if ($valeur !== '' && mb_strlen($valeur) < $min) {
            $this->ajouterErreur($champ, $message ?? "$min caractères minimum.");
        }
    }

    protected function email(string $champ, string $message = 'Adresse e-mail invalide.'): void
    {
        $valeur = $this->get($champ);

        if ($valeur !== '' && filter_var($valeur, FILTER_VALIDATE_EMAIL) === false) {
            $this->ajouterErreur($champ, $message);
        }
    }

    /** Nombre entier, avec un minimum et/ou un maximum facultatifs. */
    protected function entier(string $champ, ?int $min = null, ?int $max = null, ?string $message = null): void
    {
        $valeur = $this->get($champ);

        if ($valeur === '') {
            return;
        }

        $nombre = filter_var($valeur, FILTER_VALIDATE_INT);

        if ($nombre === false
            || ($min !== null && $nombre < $min)
            || ($max !== null && $nombre > $max)) {
            $bornes = match (true) {
                $min !== null && $max !== null => " entre $min et $max",
                $min !== null                  => " supérieur ou égal à $min",
                $max !== null                  => " inférieur ou égal à $max",
                default                        => '',
            };
            $this->ajouterErreur($champ, $message ?? "Nombre entier attendu$bornes.");
        }
    }

    /** La valeur doit faire partie d'une liste fermée (ex. ['celebre', 'pepite']). */
    protected function dansListe(string $champ, array $valeursAutorisees, string $message = 'Valeur non autorisée.'): void
    {
        $valeur = $this->get($champ);

        if ($valeur !== '' && !in_array($valeur, $valeursAutorisees, true)) {
            $this->ajouterErreur($champ, $message);
        }
    }

    /** Deux champs identiques (ex. mot de passe et confirmation). L'erreur va sur $champ. */
    protected function identique(string $champ, string $autreChamp, string $message = 'Les deux valeurs ne correspondent pas.'): void
    {
        if ($this->get($champ) !== $this->get($autreChamp)) {
            $this->ajouterErreur($champ, $message);
        }
    }

    /**
     * Pour une règle particulière qui n'existe pas ci-dessus, à écrire dans regles() :
     *   if (…ma condition…) { $this->ajouterErreur('champ', 'Message.'); }
     */
    protected function ajouterErreur(string $champ, string $message): void
    {
        if (!isset($this->erreurs[$champ])) {
            $this->erreurs[$champ] = $message;
        }
    }
}
