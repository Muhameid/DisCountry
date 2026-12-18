<?php /* Étiquettes dans le backoffice. Reçoit : $etiquettes et $request (EtiquetteController::adminListe). */ ?>
<div class="page-admin">
<h1>Étiquettes</h1>

<form method="post" action="?route=admin/etiquettes" class="formulaire">
    <?= champCsrf() ?>
    <div class="champ">
        <label for="libelle">Nouvelle étiquette</label>
        <input type="text" id="libelle" name="libelle" maxlength="50" required
               value="<?= e($request->ancien('libelle')) ?>">
        <?php if ($request->erreur('libelle')): ?>
            <p class="erreur-champ"><?= e($request->erreur('libelle')) ?></p>
        <?php endif; ?>
    </div>
    <button type="submit" class="bouton">Ajouter</button>
</form>

<?php if (empty($etiquettes)): ?>
    <p>Aucune étiquette pour l'instant.</p>
<?php else: ?>
    <table class="table-admin">
        <thead>
        <tr>
            <th>Étiquette</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($etiquettes as $etiquette): ?>
            <tr>
                <td><?= e($etiquette['libelle']) ?></td>
                <td class="actions-admin">
                    <!-- Supprimer = formulaire POST avec jeton, comme dans la FAQ -->
                    <form method="post" action="?route=admin/etiquettes/supprimer">
                        <?= champCsrf() ?>
                        <input type="hidden" name="id" value="<?= e($etiquette['id_etiquette']) ?>">
                        <button type="submit" class="bouton-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</div>
