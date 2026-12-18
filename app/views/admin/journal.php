
<?php
/**
 * Journal de modération.
 *
 * Variables transmises par JournalController::adminListe() :
 *
 * @var array $journal
 * @var string $date
 * @var string|null $erreurDate
 */
?>

<div class="page-admin">
<h1>Journal de modération</h1>

<p class="journal-introduction">
    Historique des actions effectuées par les modérateurs et administrateurs.
    Ce journal est consultable uniquement : les entrées ne peuvent pas être modifiées.
</p>

<section class="journal-filtres">
    <form method="get" action="">
        <input type="hidden" name="route" value="admin/journal">

        <label for="date">Filtrer par date :</label>

        <input
            type="date"
            id="date"
            name="date"
            value="<?= e($date) ?>"
        >

        <button type="submit" class="bouton">Filtrer</button>

        <a href="?route=admin/journal" class="journal-reinitialiser">
            Réinitialiser
        </a>
    </form>

    <?php if ($erreurDate !== null): ?>
        <p class="journal-erreur"><?= e($erreurDate) ?></p>
    <?php endif; ?>
</section>

<p class="journal-resultat">
    <?= e(count($journal)) ?>
    action(s) de modération trouvée(s).
</p>

<?php
$libellesActions = [
    'valider_lieu' => 'Validation d’un lieu',
    'refuser_lieu' => 'Refus d’un lieu',
    'desactiver_lieu' => 'Désactivation d’un lieu',
    'reactiver_lieu' => 'Réactivation d’un lieu',
    'garder_statut' => 'Maintien du statut',
    'modifier_lieu' => 'Modification d’un lieu',
    'masquer_avis' => 'Masquage d’un avis',
    'masquer_photo' => 'Masquage d’une photo',
    'laisser_contenu' => 'Maintien d’un contenu',
    'suspendre_membre' => 'Suspension d’un membre',
    'accepter_revendication' => 'Acceptation d’une revendication',
    'refuser_revendication' => 'Refus d’une revendication',
];
?>

<?php if (empty($journal)): ?>
    <p class="journal-vide">
        Aucune action de modération ne correspond à cette recherche.
    </p>
<?php else: ?>
    <div class="journal-table-conteneur">
        <table class="table-admin journal-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Action</th>
                    <th>Modérateur</th>
                    <th>Lieu</th>
                    <th>Utilisateur concerné</th>
                    <th>Motif</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($journal as $ligne): ?>
                    <tr>
                        <td>
                            <?= e(date('d/m/Y H:i', strtotime($ligne['date_action']))) ?>
                        </td>

                        <td>
                            <?= e($libellesActions[$ligne['action']] ?? $ligne['action']) ?>
                        </td>

                        <td>
                            <?= e($ligne['moderateur']) ?>
                        </td>

                        <td>
                            <?= $ligne['lieu'] !== null
                                ? e($ligne['lieu'])
                                : '—' ?>
                        </td>

                        <td>
                            <?= $ligne['id_utilisateur_cible'] !== null
                                ? '#' . (int) $ligne['id_utilisateur_cible'] . ' ' . e($ligne['prenom_cible'] . ' ' . $ligne['nom_cible'])
                                : '—' ?>
                        </td>

                        <td>
                            <?= $ligne['motif'] !== null && $ligne['motif'] !== ''
                                ? e($ligne['motif'])
                                : '—' ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
</div>
