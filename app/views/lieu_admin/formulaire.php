<?php
// Formulaire admin d'un lieu, pour l'ajout ET la modification (comme la FAQ admin).
// Reçoit : $titreFormulaire, $action, $request, $lieu (null pour un ajout), $typesEnBase, $villes, $types

// Valeur de départ d'un champ : celle en base pour une modification, vide pour un ajout
$depart = fn(string $champ) => $lieu[$champ] ?? '';

// Cases à cocher : ce que l'admin vient d'envoyer, sinon les types en base
$typesCoches = $request->estEnvoyee() ? (array) ($request->donnees()['types'] ?? []) : $typesEnBase;
?>
<div class="page-proposer">
<div class="prop-verre prop-panneau">
<h1><?= e($titreFormulaire) ?></h1>

<form method="post" action="?route=<?= e($action) ?>" class="formulaire">
    <?= champCsrf() ?>

    <div class="champ">
        <label for="nom">Nom du lieu</label>
        <input type="text" id="nom" name="nom" maxlength="150" required
               value="<?= e($request->ancien('nom', $depart('nom'))) ?>">
        <?php if ($request->erreur('nom')): ?>
            <p class="erreur-champ"><?= e($request->erreur('nom')) ?></p>
        <?php endif; ?>
    </div>

    <?php if ($lieu !== null): ?>
        <!-- Seulement en modification : donner ou retirer le statut célèbre -->
        <div class="champ">
            <label for="statut">Statut</label>
            <select id="statut" name="statut">
                <option value="celebre" <?= $request->ancien('statut', $lieu['statut']) === 'celebre' ? 'selected' : '' ?>>Célèbre</option>
                <option value="pepite" <?= $request->ancien('statut', $lieu['statut']) === 'pepite' ? 'selected' : '' ?>>Pépite</option>
            </select>
            <?php if ($request->erreur('statut')): ?>
                <p class="erreur-champ"><?= e($request->erreur('statut')) ?></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="champ">
        <label for="adresse">Adresse</label>
        <input type="text" id="adresse" name="adresse" maxlength="255" required
               value="<?= e($request->ancien('adresse', $depart('adresse'))) ?>">
        <?php if ($request->erreur('adresse')): ?>
            <p class="erreur-champ"><?= e($request->erreur('adresse')) ?></p>
        <?php endif; ?>
    </div>

    <div class="champ">
        <label for="id_ville">Ville</label>
        <select id="id_ville" name="id_ville" required>
            <option value="">Choisir une ville</option>
            <?php foreach ($villes as $ville): ?>
                <option value="<?= e($ville['id_ville']) ?>"
                    <?= $request->ancien('id_ville', $depart('id_ville')) == $ville['id_ville'] ? 'selected' : '' ?>>
                    <?= e($ville['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if ($request->erreur('id_ville')): ?>
            <p class="erreur-champ"><?= e($request->erreur('id_ville')) ?></p>
        <?php endif; ?>
    </div>

    <fieldset class="champ">
        <legend>Type</legend>
        <?php foreach ($types as $type): ?>
            <label class="case">
                <input type="checkbox" name="types[]" value="<?= e($type['id_type']) ?>"
                    <?= in_array($type['id_type'], $typesCoches) ? 'checked' : '' ?>>
                <?= e($type['libelle']) ?>
            </label>
        <?php endforeach; ?>
        <?php if ($request->erreur('types')): ?>
            <p class="erreur-champ"><?= e($request->erreur('types')) ?></p>
        <?php endif; ?>
    </fieldset>

    <div class="champ">
        <label for="description">Description</label>
        <textarea id="description" name="description"><?= e($request->ancien('description', $depart('description'))) ?></textarea>
    </div>

    <div class="champ">
        <label for="prix">Prix (facultatif)</label>
        <input type="text" id="prix" name="prix" maxlength="50"
               value="<?= e($request->ancien('prix', $depart('prix'))) ?>">
        <?php if ($request->erreur('prix')): ?>
            <p class="erreur-champ"><?= e($request->erreur('prix')) ?></p>
        <?php endif; ?>
    </div>

    <div class="champ">
        <label for="horaires">Horaires (facultatif)</label>
        <input type="text" id="horaires" name="horaires" maxlength="255"
               value="<?= e($request->ancien('horaires', $depart('horaires'))) ?>">
        <?php if ($request->erreur('horaires')): ?>
            <p class="erreur-champ"><?= e($request->erreur('horaires')) ?></p>
        <?php endif; ?>
    </div>

    <div class="champ">
        <label for="lien_officiel">Site officiel (facultatif)</label>
        <input type="url" id="lien_officiel" name="lien_officiel" maxlength="255"
               value="<?= e($request->ancien('lien_officiel', $depart('lien_officiel'))) ?>">
        <?php if ($request->erreur('lien_officiel')): ?>
            <p class="erreur-champ"><?= e($request->erreur('lien_officiel')) ?></p>
        <?php endif; ?>
    </div>

    <button type="submit" class="bouton">Enregistrer</button>
    <a href="?route=admin/lieux">Annuler</a>
</form>
</div>
</div>
