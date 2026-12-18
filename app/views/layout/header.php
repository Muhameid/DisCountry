
<?php
/**
 * GABARIT — haut de toutes les pages. Ne pas modifier pour une seule page.
 *
 * Variables fournies par rendreVue() (app/outils.php) :
 *
 * @var string|null $titre       Texte de l'onglet (ou null).
 * @var string|null $css         Nom du fichier CSS propre à la page (ou null).
 * @var string|null $theme       'verre' pour le thème verre, ou null.
 * @var string|null $polices     URL Google Fonts supplémentaire (ou null).
 * @var array $messages          Messages flash à afficher une fois.
 * @var array|null $utilisateur  Utilisateur connecté, ou null pour un visiteur.
 *
 * Les chemins "css/…", "img/…", "js/…" sont relatifs à public/.
 * Toutes les pages passent par public/index.php.
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Discountry<?= $titre !== null ? ' - ' . e($titre) : '' ?></title>

    <link rel="icon" href="img/logos/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" href="img/logos/favicon-32.png">
    <link rel="apple-touch-icon" href="img/logos/apple-touch-icon.png">

    <!-- Polices de la charte. Sans connexion Internet, les polices de secours de style.css prennent le relais. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <?php if ($polices !== null): ?>
        <link rel="stylesheet" href="<?= e($polices) ?>">
    <?php endif; ?>

    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/menu.css">

    <?php if ($css !== null): ?>
        <link rel="stylesheet" href="css/pages/<?= e($css) ?>.css">
    <?php endif; ?>
</head>

<body<?php if ($theme === 'verre'): ?> class="theme-verre"<?php endif; ?>>

<?php
$routeActuelle = $_GET['route'] ?? '';

/**
 * Avatar rond (photo, ou silhouette générique sur fond marine si pas d'avatar —
 * voir nav_final.html) avec, pour un membre/commerçant, la pastille médaille
 * superposée dans le coin. Utilisé deux fois ci-dessous (bouton déclencheur fermé +
 * en-tête du menu ouvert) : une seule fonction plutôt que dupliquer ce petit bloc.
 *
 * Pas de médaille pour un admin/modérateur, même si calculerBadge() renvoie
 * toujours un palier (Bronze au minimum) : ces 2 rôles affichent leur libellé de
 * rôle à la place (voir nav_final.html, 4e état), jamais un badge de contribution.
 */
$avatarNav = static function (array $utilisateur): string {
    if ($utilisateur['avatar'] !== null) {
        $avatar = '<img class="nav-avatar" src="' . e($utilisateur['avatar']) . '" alt="">';
    } else {
        $avatar = '<span class="nav-avatar nav-avatar-vide" aria-hidden="true">'
            . '<svg class="nav-silhouette" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.9-2.2 4.9-4.9S14.7 2.2 12 2.2 7.1 4.4 7.1 7.1 9.3 12 12 12zm0 2.4c-3.3 0-9.8 1.6-9.8 4.9v2.5h19.6v-2.5c0-3.3-6.5-4.9-9.8-4.9z"/></svg>'
            . '</span>';
    }

    if (!in_array($utilisateur['code_role'], ['membre', 'commercant'], true)) {
        return '<span class="nav-avatar-wrap">' . $avatar . '</span>';
    }

    $medaille = '<span class="nav-medaille-coin" aria-hidden="true">'
        . '<svg viewBox="0 0 48 48" width="19" height="19">'
        . '<circle cx="24" cy="24" r="22" class="medaille-cercle medaille-' . e($utilisateur['badge']['niveau']) . '" stroke="var(--couleur-creme)" stroke-width="3"/>'
        . '<path d="M24 15l3 6.2 6.8 1-4.9 4.8 1.2 6.8-6.1-3.2-6.1 3.2 1.2-6.8-4.9-4.8 6.8-1z" fill="#FFFFFF"/>'
        . '</svg></span>';

    return '<span class="nav-avatar-wrap">' . $avatar . $medaille . '</span>';
};
?>
<header class="entete">
    <div class="entete-contenu">

        <a href="?route=accueil" class="logo" aria-label="Discountry, accueil">
            <img src="img/logos/discountry-logo-nav.png" alt="Discountry">
        </a>

        <!-- Bouton burger : visible seulement sur téléphone (voir css/menu.css et js/app.js) -->
        <button
            class="bouton-menu"
            type="button"
            aria-label="Ouvrir le menu"
            aria-expanded="false"
            aria-controls="menu-principal"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="menu-principal" id="menu-principal">

            <a href="?route=accueil"<?php if ($routeActuelle === 'accueil'): ?> aria-current="page"<?php endif; ?>>Accueil</a>

            <a href="?route=villes"<?php if ($routeActuelle === 'villes'): ?> aria-current="page"<?php endif; ?>>Villes</a>

            <a href="?route=lieux"<?php if ($routeActuelle === 'lieux'): ?> aria-current="page"<?php endif; ?>>Lieux</a>

            <?php if ($utilisateur !== null): ?>
                <a href="?route=proposer"<?php if ($routeActuelle === 'proposer'): ?> aria-current="page"<?php endif; ?>>Proposer une pépite</a>
            <?php endif; ?>

            <?php if ($utilisateur !== null): ?>
                <?php $estModerateurOuAdmin = in_array($utilisateur['code_role'], ['moderateur', 'admin'], true); ?>
                <div class="nav-compte">
                    <button
                        type="button"
                        class="nav-declencheur"
                        id="nav-declencheur"
                        aria-haspopup="true"
                        aria-expanded="false"
                        aria-controls="nav-menu"
                    >
                        <?= $avatarNav($utilisateur) ?>
                        <?= e($utilisateur['pseudo']) ?>
                        <span class="nav-chevron" aria-hidden="true">▾</span>
                    </button>

                    <div class="nav-menu" id="nav-menu" role="menu" aria-label="Menu du compte" hidden>
                        <div class="nav-menu-entete">
                            <?= $avatarNav($utilisateur) ?>
                            <span class="nav-nom-role">
                                <strong><?= e($utilisateur['pseudo']) ?></strong>
                                <span>
                                    <?php if (in_array($utilisateur['code_role'], ['membre', 'commercant'], true)): ?>
                                        Badge <?= e(ucfirst($utilisateur['badge']['niveau'])) ?>
                                    <?php else: ?>
                                        <?= e($utilisateur['libelle_role']) ?>
                                    <?php endif; ?>
                                </span>
                            </span>
                        </div>

                        <a href="?route=profil" role="menuitem"<?php if ($routeActuelle === 'profil'): ?> aria-current="page"<?php endif; ?>>Mon profil</a>
                        <?php // Purement cosmétique : la vraie protection est exigerRole('moderateur', 'admin')
                              // sur les contrôleurs du backoffice eux-mêmes, pas ce if. ?>
                        <?php if ($estModerateurOuAdmin): ?>
                            <a href="?route=admin/faq" role="menuitem">Backoffice</a>
                            <a href="?route=moderation/propositions" role="menuitem"<?php if ($routeActuelle === 'moderation/propositions'): ?> aria-current="page"<?php endif; ?>>Modération</a>
                        <?php endif; ?>
                        <?php // Journal de modération : exigerRole('admin') uniquement sur le contrôleur,
                              // pas 'moderateur' (même règle que Backoffice/Modération : ce if n'est que cosmétique). ?>
                        <?php if ($utilisateur['code_role'] === 'admin'): ?>
                            <a href="?route=admin/journal" role="menuitem"<?php if ($routeActuelle === 'admin/journal'): ?> aria-current="page"<?php endif; ?>>Journal de modération</a>
                        <?php endif; ?>

                        <div class="nav-sep"></div>

                        <!-- Un simple <a> suffirait pour naviguer, mais pas pour SE DÉCONNECTER :
                             un lien GET pourrait être déclenché à l'insu de l'utilisateur par un
                             autre site (<img src="?route=deconnexion">). Un formulaire POST avec
                             jeton CSRF ne peut être envoyé que depuis ce site, volontairement. -->
                        <form method="post" action="?route=deconnexion">
                            <?= champCsrf() ?>
                            <button type="submit" class="nav-deco" role="menuitem">Déconnexion</button>
                        </form>
                    </div>
                </div>
            <?php else: ?>

                <a href="?route=connexion"<?php if ($routeActuelle === 'connexion'): ?> aria-current="page"<?php endif; ?>>Connexion</a>

            <?php endif; ?>

        </nav>
    </div>
</header>

<main class="conteneur">

    <?php if ($messages !== []): ?>
        <div class="messages-flash" role="status" aria-live="polite">
            <?php foreach ($messages as $message): ?>
                <p class="message-flash message-flash-<?= e($message['type']) ?>">
                    <?= e($message['texte']) ?>
                </p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
