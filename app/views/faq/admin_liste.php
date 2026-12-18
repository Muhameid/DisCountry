<?php /* Liste de la FAQ dans le backoffice. Reçoit : $questions (FaqController::adminListe). */ ?>
<div class="page-admin">
<h1>FAQ — Backoffice</h1>

<p>
    <a href="?route=admin/journal">
        Consulter le journal de modération
    </a>
</p>

<p><a href="?route=admin/faq/ajouter" class="bouton">+ Ajouter une question</a></p>

<?php if (empty($questions)): ?>
    <p>Aucune question pour l'instant.</p>
<?php else: ?>
    <table class="table-admin">
        <thead>
        <tr>
            <th>Ordre</th>
            <th>Question</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($questions as $question): ?>
            <tr>
                <td><?= e($question['ordre']) ?></td>
                <td><?= e($question['question']) ?></td>
                <td class="actions-admin">
                    <a href="?route=admin/faq/modifier&id=<?= e($question['id_faq']) ?>">Modifier</a>

                    <!-- Supprimer = un formulaire POST avec jeton, jamais un simple lien (voir Controller::exigerPost) -->
                    <form method="post" action="?route=admin/faq/supprimer">
                        <?= champCsrf() ?>
                        <input type="hidden" name="id" value="<?= e($question['id_faq']) ?>">
                        <button type="submit" class="bouton-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</div>
