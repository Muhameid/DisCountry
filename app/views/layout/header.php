<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Discountry<?= isset($titrePage) ? ' - ' . e($titrePage) : '' ?></title>
    <!-- Polices de la charte graphique. Si pas de connexion internet, les polices de
         secours définies dans style.css (serif / sans-serif) prennent le relais. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <?php if ($cssPage !== null): ?>
        <!-- CSS propre à cette page, chargé automatiquement (voir Controller::vue()). -->
        <link rel="stylesheet" href="<?= e($cssPage) ?>">
    <?php endif; ?>
</head>
<body>

<header class="entete">
    <div class="conteneur entete-contenu">
        <a href="?route=accueil/index" class="logo">Discountry</a>
        <nav class="menu-principal">
            <a href="?route=accueil/index">Accueil</a>
            <a href="?route=ville/index">Villes</a>
            <a href="?route=lieu/proposer">Proposer une pépite</a>
            <a href="?route=utilisateur/connexion">Connexion</a>
        </nav>
    </div>
</header>

<main class="conteneur">
    <?php foreach ($messagesFlash as $flash): ?>
        <p class="message-flash message-flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
    <?php endforeach; ?>
