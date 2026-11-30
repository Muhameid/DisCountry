<h1><?= e($titreFormulaire) ?></h1>

<form method="post" action="?route=<?= e($routeFormulaire) ?>" class="formulaire">

    <div class="champ">
        <label for="question">Question</label>
        <input type="text" id="question" name="question" maxlength="255" required
               value="<?= e($faq['question']) ?>">
        <?php if (!empty($erreurs['question'])): ?>
            <p class="erreur-champ"><?= e($erreurs['question']) ?></p>
        <?php endif; ?>
    </div>

    <div class="champ">
        <label for="reponse">Réponse</label>
        <textarea id="reponse" name="reponse" required><?= e($faq['reponse']) ?></textarea>
        <?php if (!empty($erreurs['reponse'])): ?>
            <p class="erreur-champ"><?= e($erreurs['reponse']) ?></p>
        <?php endif; ?>
    </div>

    <div class="champ">
        <label for="ordre">Ordre d'affichage</label>
        <input type="number" id="ordre" name="ordre" min="0" required
               value="<?= e((string) $faq['ordre']) ?>">
        <?php if (!empty($erreurs['ordre'])): ?>
            <p class="erreur-champ"><?= e($erreurs['ordre']) ?></p>
        <?php endif; ?>
    </div>

    <input type="hidden" name="jeton_csrf" value="<?= e(Auth::jetonCsrf()) ?>">

    <button type="submit" class="bouton">Enregistrer</button>
    <a href="?route=faq/admin-liste" class="bouton bouton-secondaire">Annuler</a>
</form>
