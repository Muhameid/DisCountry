<?php /* Lieux dans le backoffice. Reçoit : $lieux (LieuAdminController::adminListe). */ ?>
<div class="page-admin">
<h1>Lieux</h1>

<p><a href="?route=admin/lieux/ajouter" class="bouton">+ Ajouter un lieu célèbre</a></p>

<?php if (empty($lieux)): ?>
    <p>Aucun lieu validé pour l'instant.</p>
<?php else: ?>
    <table class="table-admin">
        <thead>
        <tr>
            <th>Lieu</th>
            <th>Ville</th>
            <th>Statut</th>
            <th>En ligne</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($lieux as $lieu): ?>
            <tr>
                <td><?= e($lieu['nom']) ?></td>
                <td><?= e($lieu['ville']) ?></td>
                <td><?= $lieu['statut'] === 'celebre' ? 'Célèbre' : 'Pépite' ?></td>
                <td><?= $lieu['actif'] ? 'Oui' : 'Non' ?></td>
                <td class="actions-admin">
                    <a href="?route=admin/lieux/modifier&id=<?= e($lieu['id_lieu']) ?>">Modifier</a>

                    <!-- Désactiver ou réactiver = formulaire POST avec jeton, comme Supprimer dans la FAQ -->
                    <form method="post" action="?route=admin/lieux/activer">
                        <?= champCsrf() ?>
                        <input type="hidden" name="id" value="<?= e($lieu['id_lieu']) ?>">
                        <?php if ($lieu['actif']): ?>
                            <button type="submit" class="bouton-danger">Désactiver</button>
                        <?php else: ?>
                            <button type="submit" class="bouton">Réactiver</button>
                        <?php endif; ?>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</div>
