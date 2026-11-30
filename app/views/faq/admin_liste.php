<h1>FAQ — Backoffice</h1>

<p><a href="?route=faq/admin-ajouter" class="bouton">+ Ajouter une question</a></p>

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
                <td><?= e((string) $question['ordre']) ?></td>
                <td><?= e($question['question']) ?></td>
                <td class="actions-admin">
                    <a href="?route=faq/admin-modifier&id=<?= (int) $question['id_faq'] ?>">Modifier</a>
                    <form method="post" action="?route=faq/admin-supprimer">
                        <input type="hidden" name="id" value="<?= (int) $question['id_faq'] ?>">
                        <input type="hidden" name="jeton_csrf" value="<?= e(Auth::jetonCsrf()) ?>">
                        <button type="submit" class="bouton-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
