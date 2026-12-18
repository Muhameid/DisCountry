<?php
/**
 * Formulaire FAQ (ajout ET modification). Reçoit de FaqController :
 *   $titreFormulaire  le titre affiché
 *   $action           la route où envoyer le formulaire
 *   $request          la FaqRequest : ancien() pour les valeurs, erreur() pour les messages
 *   $faq              les valeurs de départ (vides pour un ajout, celles en base pour une modification)
 */
?>
<div class="page-admin">
<h1><?= e($titreFormulaire) ?></h1>

<form method="post" action="?route=<?= e($action) ?>" class="formulaire">
    <?= champCsrf() ?>

    <div class="champ">
        <label for="question">Question</label>
        <input type="text" id="question" name="question" maxlength="255" required
               value="<?= e($request->ancien('question', $faq['question'])) ?>">
        <?php if ($request->erreur('question')): ?>
            <p class="erreur-champ"><?= e($request->erreur('question')) ?></p>
        <?php endif; ?>
    </div>

    <div class="champ">
        <label for="reponse">Réponse</label>
        <textarea id="reponse" name="reponse" required><?= e($request->ancien('reponse', $faq['reponse'])) ?></textarea>
        <?php if ($request->erreur('reponse')): ?>
            <p class="erreur-champ"><?= e($request->erreur('reponse')) ?></p>
        <?php endif; ?>
    </div>

    <div class="champ">
        <label for="ordre">Ordre d'affichage</label>
        <input type="number" id="ordre" name="ordre" min="0" max="32767" required
               value="<?= e($request->ancien('ordre', $faq['ordre'])) ?>">
        <?php if ($request->erreur('ordre')): ?>
            <p class="erreur-champ"><?= e($request->erreur('ordre')) ?></p>
        <?php endif; ?>
    </div>

    <button type="submit" class="bouton">Enregistrer</button>
    <a href="?route=admin/faq" class="bouton bouton-secondaire">Annuler</a>
</form>
</div>
