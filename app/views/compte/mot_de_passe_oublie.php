<?php
/**
 * Page "Mot de passe oublié" : juste l'adresse e-mail. Reçoit (CompteController::motDePasseOublie) :
 *   $request  l'objet DemandeReinitialisationRequest ($request->erreur('email'), $request->ancien('email'))
 *
 * Même structure que compte/connexion.php : .page-compte, .cx-ecran, .cx-verre, classes "cx-".
 */
?>
<div class="page-compte">
<div class="cx-ecran">
    <div class="cx-verre">
        <div class="cx-form">
            <h1>Mot de passe oublié ?</h1>
            <p class="cx-sous-titre">Indiquez votre adresse e-mail : si un compte existe, on vous envoie un lien pour en choisir un nouveau.</p>

            <form method="post" action="?route=mot-de-passe-oublie" novalidate>
                <?= champCsrf() ?>

                <div class="cx-champ">
                    <label for="email">E-mail <span class="cx-requis" aria-hidden="true">*</span></label>
                    <div class="cx-saisie">
                        <input
                            id="email"
                            name="email"
                            type="email"
                            autocomplete="email"
                            maxlength="255"
                            required
                            placeholder="vous@exemple.fr"
                            value="<?= e($request->ancien('email')) ?>"
                            <?php if ($request->erreur('email') !== null): ?>aria-invalid="true" aria-describedby="e-email"<?php endif; ?>
                        >
                    </div>
                    <?php if ($request->erreur('email') !== null): ?>
                        <p class="cx-msg-champ" id="e-email">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                            <?= e($request->erreur('email')) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <button class="cx-bouton" type="submit"><span class="cx-roue" aria-hidden="true"></span><span class="cx-lib">Envoyer le lien</span></button>
            </form>

            <p class="cx-bas"><a href="?route=connexion">Retour à la connexion</a></p>
        </div>
    </div>
</div>
</div>
