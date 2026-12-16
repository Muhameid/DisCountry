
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

<?php $routeActuelle = $_GET['route'] ?? ''; ?>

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

            <?php if ($utilisateur !== null && $utilisateur['code_role'] === 'admin'): ?>
                <a href="?route=admin/faq">Backoffice</a>
            <?php endif; ?>

            <?php if ($utilisateur !== null): ?>

                <span><?= e($utilisateur['pseudo']) ?></span>

                <!-- Déconnexion par POST avec jeton CSRF. -->
                <form method="post" action="?route=deconnexion">
                    <?= champCsrf() ?>
                    <button type="submit" class="bouton-deconnexion">Déconnexion</button>
                </form>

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
