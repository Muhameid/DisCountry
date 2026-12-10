<div class="page-contact">
    <header class="intro-contact">
        <p class="surtitre">Une question sur Discountry ?</p>
        <h1>Contact</h1>
        <p>Écrivez-nous à propos du projet, d'une ville ou d'un lieu présenté sur le site.</p>
    </header>

    <div class="contact-contenu">
        <section class="carte-contact">
            <h2>Envoyer un message</h2>
            <p class="note-formulaire" id="note-formulaire">Ce formulaire est une maquette : son envoi n'est pas encore activé et les informations saisies ne sont pas transmises.</p>

            <form class="formulaire formulaire-contact" action="?route=contact" method="post" aria-describedby="note-formulaire">
                <div class="champ">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" autocomplete="name" required>
                </div>

                <div class="champ">
                    <label for="email">Adresse e-mail</label>
                    <input type="email" id="email" name="email" autocomplete="email" required>
                </div>

                <div class="champ">
                    <label for="sujet">Sujet</label>
                    <input type="text" id="sujet" name="sujet" required>
                </div>

                <div class="champ">
                    <label for="message">Votre message</label>
                    <textarea id="message" name="message" rows="6" required></textarea>
                </div>

                <button type="submit" disabled>Envoi bientôt disponible</button>
            </form>
        </section>

        <aside class="carte-contact-info">
            <span class="repere-contact" aria-hidden="true">✦</span>
            <h2>Un projet étudiant</h2>
            <p>Discountry est un projet étudiant de l'ISEP dédié à la découverte de villes et de lieux.</p>
            <p>Le formulaire sera relié à un service de messagerie dans une prochaine étape du projet.</p>
        </aside>
    </div>
</div>
