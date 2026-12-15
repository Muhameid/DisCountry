<?php
/**
 * VUE de la page d'accueil.
 *
 * Affiche les lieux visibles, regroupes par categorie.
 */
?>

<div class="page-accueil">
    <section class="accueil-entete">
        <div class="accueil-intro">
            <h1>Bienvenue sur DisCountry !</h1>

            <p>
                Decouvre les meilleures adresses et activites pres de chez toi.
                Que tu souhaites manger, visiter, faire une activite ou sortir,
                trouve le lieu qui te correspond !
            </p>
        </div>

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
                    placeholder="Exemple : Paris, restaurant..."
                    required
                >

                <button type="submit">
                    Rechercher
                </button>
            </div>
        </form>
    </section>

    <div class="accueil-lieux">

        <?php foreach ($lieuxParType as $type => $lieux): ?>

            <section class="section-type-lieux">

                <h2><?= e($type) ?></h2>

                <?php if (!empty($lieux)): ?>

                    <div class="cartes-lieux">

                        <?php foreach ($lieux as $lieu): ?>

                            <article class="carte-lieu">

                                <a href="?route=lieu&id=<?= (int) $lieu['id_lieu'] ?>">

                                    <div class="carte-lieu-media">
                                        <?php if (!empty($lieu['chemin'])): ?>

                                            <img
                                                class="photo-carte-lieu"
                                                src="<?= e($lieu['chemin']) ?>"
                                                alt="<?= e($lieu['nom']) ?>"
                                                loading="lazy"
                                            >

                                        <?php else: ?>

                                            <div class="photo-carte-lieu photo-absente">
                                                Aucune photo disponible
                                            </div>

                                        <?php endif; ?>

                                        <?php if ((int) $lieu['nombre_photos'] > 0): ?>
                                            <span class="compteur-photos">
                                                <?= (int) $lieu['nombre_photos'] ?>
                                                photos
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <h3>
                                        <?= e($lieu['nom']) ?>
                                    </h3>

                                </a>

                                <p class="carte-lieu-type">
                                    <?= e($lieu['type']) ?>
                                </p>

                                <?php if ($lieu['moyenne'] !== null): ?>

                                    <p class="carte-lieu-avis">
                                        ⭐ <?= number_format((float) $lieu['moyenne'], 1, ',', ' ') ?>/5
                                    </p>

                                <?php else: ?>

                                    <p class="carte-lieu-avis">Pas encore d'avis</p>

                                <?php endif; ?>

                                <p class="carte-lieu-avis">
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

                    <p class="accueil-vide">
                        Aucun lieu disponible dans cette catégorie pour le moment.
                    </p>

                <?php endif; ?>

            </section>

        <?php endforeach; ?>

    </div>
</div>
