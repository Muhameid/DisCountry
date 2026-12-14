<?php
/**
 * GABARIT — haut de toutes les pages. Ne pas modifier pour une seule page.
 *
 * Variables fournies par rendreVue() (app/outils.php) :
 *
 * @var string|null $titre
 * @var string|null $css
 * @var array $messages
 * @var array|null $utilisateur
 *
 * $titre       Texte de l'onglet.
 * $css         Nom du fichier CSS propre à la page.
 * $messages    Messages flash à afficher une fois.
 * $utilisateur Utilisateur connecté, ou null pour un visiteur.
 *
 * Les chemins "css/…", "img/…", "js/…" sont relatifs à public/.
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Discountry<?= $titre !== null ? ' - ' . e($titre) : '' ?></title>
    <!-- Polices de la charte. Sans connexion Internet, les polices de secours de style.css prennent le relais. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <?php if ($css !== null): ?>
        <link rel="stylesheet" href="css/pages/<?= e($css) ?>.css">
    <?php endif; ?>
</head>
<body>

<header class="entete">
    <div class="conteneur entete-contenu">
        <a href="?route=accueil" class="logo">Discountry</a>
        <nav class="menu-principal">
            <a href="?route=accueil">Accueil</a>
            <a href="?route=villes">Villes</a>
            <a href="?route=lieux">Lieux</a>
            <?php if ($utilisateur !== null && $utilisateur['code_role'] === 'admin'): ?>
                <a href="?route=admin/faq">Backoffice</a>
            <?php endif; ?>
            <?php if (
                $utilisateur !== null
                && in_array($utilisateur['code_role'], ['moderateur', 'admin'], true)
            ): ?>
                <a href="?route=moderation/propositions">Modération</a>
            <?php endif; ?>
            <?php if ($utilisateur !== null): ?>
                <span><?= e($utilisateur['pseudo']) ?></span>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="conteneur">
    <?php foreach ($messages as $message): ?>
        <p class="message-flash message-flash-<?= e($message['type']) ?>"><?= e($message['texte']) ?></p>
    <?php endforeach; ?>
