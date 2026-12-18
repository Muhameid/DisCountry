<?php
/**
 * Liste des propositions en attente de moderation.
 *
 * Variables disponibles :
 * - $propositions : liste des lieux a moderer.
 */
?>

<div class="page-admin">
<h1>Modération des propositions</h1>

<p>
    Consulte les propositions des membres avant de les publier sur le site.
</p>

<?php if (empty($propositions)): ?>

    <p class="moderation-vide">
        Aucune proposition n'est actuellement en attente de modération.
    </p>

<?php else: ?>

    <?php foreach ($propositions as $proposition): ?>

        <article class="moderation-carte">

            <header class="moderation-entete">
                <h2><?= e($proposition['nom']) ?></h2>

                <span class="pastille pastille-<?= e($proposition['statut']) ?>">
                    <?= e(ucfirst($proposition['statut'])) ?>
                </span>
            </header>

            <p>
                <strong>Adresse :</strong>
                <?= e($proposition['adresse']) ?>,
                <?= e($proposition['ville']) ?>
            </p>

            <p>
                <strong>Proposé par :</strong>
                <?= e($proposition['pseudo_proposeur'] ?? 'Utilisateur inconnu') ?>
            </p>

            <?php if (!empty($proposition['types'])): ?>
                <p>
                    <strong>Types :</strong>
                    <?php
                    $libelles = array_column($proposition['types'], 'libelle');
                    echo e(implode(', ', $libelles));
                    ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($proposition['description'])): ?>
                <p>
                    <strong>Description :</strong>
                    <?= nl2br(e($proposition['description'])) ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($proposition['conseil'])): ?>
                <p>
                    <strong>Conseil :</strong>
                    <?= nl2br(e($proposition['conseil'])) ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($proposition['prix'])): ?>
                <p>
                    <strong>Prix :</strong>
                    <?= e($proposition['prix']) ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($proposition['horaires'])): ?>
                <p>
                    <strong>Horaires :</strong>
                    <?= e($proposition['horaires']) ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($proposition['lien_officiel'])): ?>
                <p>
                    <strong>Site officiel :</strong>
                    <?php
                    $schema = parse_url(
                        $proposition['lien_officiel'],
                        PHP_URL_SCHEME
                    );
                    ?>

                    <?php if (in_array($schema, ['http', 'https'], true)): ?>
                        <a
                            href="<?= e($proposition['lien_officiel']) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Consulter le site officiel
                        </a>
                    <?php else: ?>
                        <?= e($proposition['lien_officiel']) ?>
                    <?php endif; ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($proposition['photos'])): ?>
                <div class="moderation-photos">
                    <h3>Photos proposées</h3>

                    <div class="moderation-photos-grille">
                        <?php foreach ($proposition['photos'] as $photo): ?>
                            <img
                                src="<?= e($photo['chemin']) ?>"
                                alt="Photo proposée pour <?= e($proposition['nom']) ?>"
                                loading="lazy"
                            >
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <p>Aucune photo proposée.</p>
            <?php endif; ?>

            <div class="moderation-actions">

                <form
                    method="POST"
                    action="?route=moderation/propositions/valider"
                >
                    <?= champCsrf() ?>

                    <input
                        type="hidden"
                        name="id_lieu"
                        value="<?= e($proposition['id_lieu']) ?>"
                    >

                    <button type="submit" class="bouton">
                        Valider la proposition
                    </button>
                </form>

                <form
                    method="POST"
                    action="?route=moderation/propositions/refuser"
                >
                    <?= champCsrf() ?>

                    <input
                        type="hidden"
                        name="id_lieu"
                        value="<?= e($proposition['id_lieu']) ?>"
                    >

                    <div class="champ">
                        <label for="motif-<?= e($proposition['id_lieu']) ?>">
                            Motif du refus
                        </label>

                        <select
                            id="motif-<?= e($proposition['id_lieu']) ?>"
                            name="motif"
                            required
                        >
                            <option value="">Choisir un motif</option>
                            <option value="doublon">Doublon</option>
                            <option value="lieu inexistant">Lieu inexistant</option>
                            <option value="publicité">Publicité</option>
                            <option value="hors règle">Hors règle</option>
                            <option value="photos inadaptées">Photos inadaptées</option>
                        </select>
                    </div>

                    <button type="submit" class="bouton bouton-danger">
                        Refuser la proposition
                    </button>
                </form>

            </div>

        </article>

    <?php endforeach; ?>

<?php endif; ?>
</div>
