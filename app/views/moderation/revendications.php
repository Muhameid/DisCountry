
<?php
/**
 * Liste des revendications en attente.
 * Reçoit : $revendications (RevendicationController::liste).
 */
?>

<h1>Modération des revendications</h1>

<p>
    Consultez les demandes des membres et acceptez-les ou refusez-les.
    Un motif est obligatoire en cas de refus.
</p>

<?php if (empty($revendications)): ?>

    <p class="absence-revendications">
        Aucune revendication n'est actuellement en attente.
    </p>

<?php else: ?>

    <div class="liste-revendications">

        <?php foreach ($revendications as $revendication): ?>

            <?php
            // On n'affiche jamais le chemin complet du fichier stocké.
            $nomPreuve = basename(
                str_replace('\\', '/', (string) $revendication['preuve'])
            );
            ?>

            <article class="carte-revendication">

                <div class="revendication-entete">
                    <h2><?= e($revendication['nom_lieu']) ?></h2>
                    <span class="statut-revendication">En attente</span>
                </div>

                <div class="revendication-informations">

                    <section>
                        <h3>Lieu concerné</h3>
                        <p><?= e($revendication['adresse']) ?></p>
                    </section>

                    <section>
                        <h3>Membre demandeur</h3>
                        <p>
                            <strong>Pseudonyme :</strong>
                            <?= e($revendication['pseudo']) ?>
                        </p>
                        <p>
                            <strong>Nom :</strong>
                            <?= e($revendication['prenom']) ?>
                            <?= e($revendication['nom_utilisateur']) ?>
                        </p>
                        <p>
                            <strong>E-mail :</strong>
                            <?= e($revendication['email']) ?>
                        </p>
                    </section>

                    <section>
                        <h3>Demande</h3>
                        <p>
                            <strong>Date :</strong>
                            <?= e($revendication['date_demande']) ?>
                        </p>
                        <p>
                            <strong>Justificatif :</strong>
                            <?= $nomPreuve !== ''
                                ? e($nomPreuve)
                                : 'Aucun fichier renseigné' ?>
                        </p>
                        <?php if ($nomPreuve !== ''): ?>
                            <p>
                                <a href="?route=moderation/revendications/preuve&id_utilisateur=<?= (int) $revendication['id_utilisateur'] ?>&id_lieu=<?= (int) $revendication['id_lieu'] ?>"
                                    target="_blank"
                                    rel="noopener noreferrer">
                                    Voir le justificatif
                                </a>
                            </p>
                        <?php endif; ?>
                    </section>

                </div>

                <div class="actions-revendication">

                    <form
                        method="post"
                        action="?route=moderation/revendications/accepter"
                        onsubmit="return confirm('Confirmer l’acceptation de cette revendication ?');"
                    >
                        <?= champCsrf() ?>

                        <input
                            type="hidden"
                            name="id_utilisateur"
                            value="<?= e($revendication['id_utilisateur']) ?>"
                        >

                        <input
                            type="hidden"
                            name="id_lieu"
                            value="<?= e($revendication['id_lieu']) ?>"
                        >

                        <button type="submit" class="bouton-accepter">
                            Accepter la revendication
                        </button>
                    </form>

                    <form
                        method="post"
                        action="?route=moderation/revendications/refuser"
                        class="formulaire-refus"
                    >
                        <?= champCsrf() ?>

                        <input
                            type="hidden"
                            name="id_utilisateur"
                            value="<?= e($revendication['id_utilisateur']) ?>"
                        >

                        <input
                            type="hidden"
                            name="id_lieu"
                            value="<?= e($revendication['id_lieu']) ?>"
                        >

                        <label for="motif-<?= e($revendication['id_utilisateur']) ?>-<?= e($revendication['id_lieu']) ?>">
                            Motif du refus (obligatoire)
                        </label>

                        <textarea
                            id="motif-<?= e($revendication['id_utilisateur']) ?>-<?= e($revendication['id_lieu']) ?>"
                            name="motif"
                            maxlength="255"
                            required
                            placeholder="Expliquez pourquoi cette demande est refusée."
                        ></textarea>

                        <button type="submit" class="bouton-refuser">
                            Refuser la revendication
                        </button>
                    </form>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

<?php endif; ?>
