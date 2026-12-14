
<?php
/**
 * VUE de la page d'accueil.
 *
 * Affiche les lieux visibles, regroupes par categorie.
 */
?>

<section class="accueil-entete">
    <h1>Bienvenue sur DisCountry !</h1>

    <p>
        Decouvre les meilleures adresses et activites pres de chez toi.
        Que tu souhaites manger, visiter, faire une activite ou sortir,
        trouve le lieu qui te correspond !
    </p>
</section>

<main class="accueil-lieux">

    <?php foreach ($lieuxParType as $type => $lieux): ?>

        <section class="section-type-lieux">

            <h2><?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?></h2>

            <?php if (!empty($lieux)): ?>

                <div class="cartes-lieux">

                    <?php foreach ($lieux as $lieu): ?>

                        <article class="carte-lieu">

                            <a href="?route=lieu&id=<?= (int) $lieu['id_lieu'] ?>">

                                <?php if (!empty($lieu['chemin'])): ?>

                                    <img
                                        class="photo-carte-lieu"
                                        src="<?= htmlspecialchars($lieu['chemin'], ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars($lieu['nom'], ENT_QUOTES, 'UTF-8') ?>"
                                        loading="lazy"
                                    >

                                <?php else: ?>

                                    <div class="photo-carte-lieu photo-absente">
                                        Aucune photo disponible
                                    </div>

                                <?php endif; ?>

                                <h3>
                                    <?= htmlspecialchars($lieu['nom'], ENT_QUOTES, 'UTF-8') ?>
                                </h3>

                            </a>

                            <p>
                                <?= htmlspecialchars($lieu['type'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <?php if ($lieu['moyenne'] !== null): ?>

                                <p>
                                    ⭐ <?= number_format((float) $lieu['moyenne'], 1, ',', ' ') ?>/5
                                </p>

                            <?php else: ?>

                                <p>Aucun avis pour le moment</p>

                            <?php endif; ?>

                            <p>
                                <?= (int) $lieu['nombre_avis'] ?>
                                avis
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

                <p>Aucun lieu disponible dans cette catégorie pour le moment.</p>

            <?php endif; ?>

        </section>

    <?php endforeach; ?>

</main>
