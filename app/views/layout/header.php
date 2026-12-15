
<?php
/**
 * GABARIT : haut de toutes les pages. Ne pas modifier pour une seule page.
 *
 * Variables fournies par rendreVue() (app/outils.php).
 * Les valeurs par défaut évitent les avertissements des analyseurs PHP.
 */

if (!isset($titre)) {
    $titre = null;
}

if (!isset($css)) {
    $css = null;
}

if (!isset($theme)) {
    $theme = null;
}

if (!isset($polices)) {
    $polices = null;
}

if (!isset($messages) || !is_array($messages)) {
    $messages = [];
}

if (!isset($utilisateur)) {
    $utilisateur = null;
}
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

    <!-- Polices de la charte. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <?php if ($polices !== null): ?>
        <link rel="stylesheet" href="<?= e($polices) ?>">
    <?php endif; ?>

    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">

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

        <nav class="menu-principal">
            <a href="?route=accueil"<?php if ($routeActuelle === 'accueil'): ?> aria-current="page"<?php endif; ?>>Accueil</a>

            <a href="?route=villes"<?php if ($routeActuelle === 'villes'): ?> aria-current="page"<?php endif; ?>>Villes</a>

            <a href="?route=lieux"<?php if ($routeActuelle === 'lieux'): ?> aria-current="page"<?php endif; ?>>Lieux</a>

            <?php if ($utilisateur !== null && $utilisateur['code_role'] === 'admin'): ?>
                <a href="?route=admin/faq">Backoffice</a>
            <?php endif; ?>

            <?php if ($utilisateur !== null): ?>
                <span><?= e($utilisateur['pseudo']) ?></span>
            <?php else: ?>
                <a href="?route=connexion"<?php if ($routeActuelle === 'connexion'): ?> aria-current="page"<?php endif; ?>>Connexion</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="conteneur">
    <?php foreach ($messages as $message): ?>
        <p class="message-flash message-flash-<?= e($message['type']) ?>"><?= e($message['texte']) ?></p>
    <?php endforeach; ?>
</main>
</body>
</html>
