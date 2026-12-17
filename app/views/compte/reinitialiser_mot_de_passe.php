<?php
/**
 * Page de réinitialisation du mot de passe (lien reçu par e-mail). Reçoit
 * (CompteController::reinitialiserMotDePasse) :
 *   $jetonValide  bool : le jeton est-il valide (pas expiré, pas déjà utilisé, compte actif) ?
 *   $jeton        le jeton tel que reçu (GET ou POST), à reporter en champ caché
 *   $request      l'objet ReinitialiserMotDePasseRequest si $jetonValide, sinon null
 *
 * Même structure que compte/connexion.php : .page-compte, .cx-ecran, .cx-verre, classes "cx-".
 */
?>
<div class="page-compte">
<div class="cx-ecran">
    <div class="cx-verre">
        <div class="cx-form">
            <?php if (!$jetonValide): ?>
                <h1>Lien invalide</h1>
                <p class="cx-sous-titre">Ce lien de réinitialisation est invalide ou a expiré.</p>
                <p class="cx-bas"><a href="?route=mot-de-passe-oublie">Recommencer</a></p>
            <?php else: ?>
                <h1>Nouveau mot de passe</h1>
                <p class="cx-sous-titre">Choisissez un nouveau mot de passe pour votre compte.</p>

                <form method="post" action="?route=mot-de-passe-oublie/reinitialiser" novalidate>
                    <?= champCsrf() ?>
                    <input type="hidden" name="jeton" value="<?= e($jeton) ?>">

                    <div class="cx-champ">
                        <label for="mdp">Nouveau mot de passe <span class="cx-requis" aria-hidden="true">*</span></label>
                        <div class="cx-saisie">
                            <input
                                id="mdp"
                                name="nouveau_mot_de_passe"
                                type="password"
                                autocomplete="new-password"
                                minlength="12"
                                maxlength="72"
                                pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{12,}"
                                required
                                aria-describedby="a-mdp e-mdp"
                                <?php if ($request->erreur('nouveau_mot_de_passe') !== null): ?>aria-invalid="true"<?php endif; ?>
                            >
                            <button class="cx-oeil" type="button" aria-label="Afficher le mot de passe" aria-pressed="false" aria-controls="mdp">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="cx-barre" d="M4 4l16 16"/></svg>
                            </button>
                        </div>
                        <p class="cx-aide" id="a-mdp">12 caractères minimum, avec majuscule, minuscule, chiffre et caractère spécial.</p>
                        <?php if ($request->erreur('nouveau_mot_de_passe') !== null): ?>
                            <p class="cx-msg-champ" id="e-mdp">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                                <?= e($request->erreur('nouveau_mot_de_passe')) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="cx-champ">
                        <label for="confirmation">Confirmation <span class="cx-requis" aria-hidden="true">*</span></label>
                        <div class="cx-saisie">
                            <input
                                id="confirmation"
                                name="confirmation"
                                type="password"
                                autocomplete="new-password"
                                maxlength="72"
                                required
                                aria-describedby="e-confirmation"
                                <?php if ($request->erreur('confirmation') !== null): ?>aria-invalid="true"<?php endif; ?>
                            >
                            <button class="cx-oeil" type="button" aria-label="Afficher le mot de passe" aria-pressed="false" aria-controls="confirmation">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="cx-barre" d="M4 4l16 16"/></svg>
                            </button>
                        </div>
                        <?php if ($request->erreur('confirmation') !== null): ?>
                            <p class="cx-msg-champ" id="e-confirmation">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                                <?= e($request->erreur('confirmation')) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <button class="cx-bouton" type="submit"><span class="cx-roue" aria-hidden="true"></span><span class="cx-lib">Réinitialiser le mot de passe</span></button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>

<script src="js/compte.js" defer></script>
