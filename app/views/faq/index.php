<?php /* FAQ publique. Reçoit : $questions (FaqController::index). */ ?>
<h1>Foire aux questions</h1>

<?php if (empty($questions)): ?>
    <p>Aucune question pour l'instant.</p>
<?php else: ?>
    <?php foreach ($questions as $question): ?>
        <details class="faq-item">
            <summary><?= e($question['question']) ?></summary>
            <p><?= e($question['reponse']) ?></p>
        </details>
    <?php endforeach; ?>
<?php endif; ?>
