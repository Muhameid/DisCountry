
<?php
/**
 * Formulaire de dépôt d'un avis sur un lieu.
 *
 * Variables transmises par AvisController::ajouter().
 *
 * @var array $lieu
 * @var AvisRequest $request
 */
?>

<a class="retour-lieux" href="?route=lieu&id=<?= e($lieu['id_lieu']) ?>">
    &larr; Retour à la fiche du lieu
</a>

<section class="formulaire-avis">
    <h1>Donner votre avis</h1>

    <p class="avis-nom-lieu">
        Votre avis concerne :
        <strong><?= e($lieu['nom']) ?></strong>
    </p>

    <p>
        Partagez votre expérience pour aider les autres visiteurs.
    </p>

    <form
        action="?route=lieu/avis&id=<?= e($lieu['id_lieu']) ?>"
        method="POST"
        enctype="multipart/form-data"
        class="form-avis"
    >
        <?= champCsrf() ?>

        <div class="champ-avis">
            <label for="note">Votre note (obligatoire)</label>

            <select
                id="note"
                name="note"
                required
                <?= $request->erreur('note') !== null ? 'aria-invalid="true"' : '' ?>
            >
                <option value="">Choisir une note</option>

                <?php for ($note = 1; $note <= 5; $note++): ?>
                    <option
                        value="<?= $note ?>"
                        <?= $request->ancien('note') === (string) $note ? 'selected' : '' ?>
                    >
                        <?= $note ?>/5
                    </option>
                <?php endfor; ?>
            </select>

            <?php if ($request->erreur('note') !== null): ?>
                <p class="erreur-champ">
                    <?= e($request->erreur('note')) ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="champ-avis">
            <label for="commentaire">Votre commentaire (facultatif)</label>

            <textarea
                id="commentaire"
                name="commentaire"
                rows="6"
                maxlength="5000"
                placeholder="Décrivez votre expérience..."
                <?= $request->erreur('commentaire') !== null ? 'aria-invalid="true"' : '' ?>
            ><?= e($request->ancien('commentaire')) ?></textarea>

            <?php if ($request->erreur('commentaire') !== null): ?>
                <p class="erreur-champ">
                    <?= e($request->erreur('commentaire')) ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="champ-avis">
            <label for="date_visite">Date de votre visite (facultative)</label>

            <input
                type="date"
                id="date_visite"
                name="date_visite"
                value="<?= e($request->ancien('date_visite')) ?>"
                max="<?= e(date('Y-m-d')) ?>"
                <?= $request->erreur('date_visite') !== null ? 'aria-invalid="true"' : '' ?>
            >

            <?php if ($request->erreur('date_visite') !== null): ?>
                <p class="erreur-champ">
                    <?= e($request->erreur('date_visite')) ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="champ-avis">
            <label for="photos">Photos de votre visite (facultatif)</label>

            <input
                type="file"
                id="photos"
                name="photos[]"
                accept="image/jpeg,image/png,image/webp"
                multiple
            >

            <small>3 photos maximum, 5 Mo par photo. Formats acceptes : JPEG, PNG et WebP.</small>

            <?php if (!empty($erreurPhotos)): ?>
                <p class="erreur-champ" role="alert">
                    <?= e($erreurPhotos) ?>
                </p>
            <?php endif; ?>
        </div>


        <div class="actions-formulaire-avis">
            <button type="submit" class="bouton-avis">
                Publier mon avis
            </button>

            <a
                class="annuler-avis"
                href="?route=lieu&id=<?= e($lieu['id_lieu']) ?>"
            >
                Annuler
            </a>
        </div>
    </form>
</section>
