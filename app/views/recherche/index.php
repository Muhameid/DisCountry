<?php
/**
 * VUE des resultats de recherche.
 *
 * Affiche les lieux correspondant au mot-cle recherche.
 */
?>

<main class="page-recherche">

    <h1>Résultats de recherche</h1>

    <form action="" method="GET" class="formulaire-recherche">
        <input type="hidden" name="route" value="recherche">

        <label for="mot-cle-recherche">
            Rechercher un lieu ou une ville
        </label>

        <div class="champ-recherche">
            <input
                type="search"
                id="mot-cle-recherche"
                name="q"
                value="<?= e($motCle) ?>"
                placeholder="Exemple : Paris, restaurant..."
                required
            >

            <button type="submit">
                Rechercher
            </button>
        </div>
    </form>

    <?php if ($motCle === ''): ?>

        <p>Entre un mot-clé pour rechercher un lieu ou une ville.</p>

    <?php else: ?>

        <h2>
            Résultats pour « <?= e($motCle) ?> »
        </h2>

        <?php if (!empty($resultats)): ?>

            <p>
                <?= count($resultats) ?>
                lieu(x) trouvé(s).
            </p>

            <div class="cartes-lieux">

                <?php foreach ($resultats as $lieu): ?>

                    <article class="carte-lieu">

                        <a href="?route=lieu&id=<?= (int) $lieu['id_lieu'] ?>">

                            <h3><?= e($lieu['nom']) ?></h3>

                        </a>

                        <p>
                            Ville : <?= e($lieu['ville']) ?>
                        </p>

                        <?php if ($lieu['statut'] === 'pepite'): ?>

                            <span class="pastille pastille-pepite">
                                Pépite
                            </span>

                        <?php elseif ($lieu['statut'] === 'celebre'): ?>

                            <span class="pastille pastille-celebre">
                                Célèbre
                            </span>

                        <?php endif; ?>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p>
                Aucun lieu ne correspond à ta recherche.
                Essaie avec un autre nom ou une autre ville.
            </p>

        <?php endif; ?>

    <?php endif; ?>

    <p>
        <a href="?route=accueil">Retour à l'accueil</a>
    </p>

</main>