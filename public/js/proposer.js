// Page "Proposer une pépite" : le champ "Type de lieu" s'ouvre/se ferme au
// clic (même principe que le menu déroulant de la nav, voir app.js) et le
// bouton affiche les types déjà cochés à la place du texte par défaut.

const menuTypes = document.querySelector('[data-types-menu]');

if (menuTypes) {
    const declencheur = menuTypes.querySelector('[data-types-declencheur]');
    const panneau = menuTypes.querySelector('[data-types-panneau]');
    const texte = menuTypes.querySelector('[data-types-texte]');
    const cases = menuTypes.querySelectorAll('input[type="checkbox"]');
    const texteParDefaut = texte.textContent;

    const majTexte = () => {
        const libelles = Array.from(cases)
            .filter((uneCase) => uneCase.checked)
            .map((uneCase) => uneCase.dataset.typeLibelle);

        texte.textContent = libelles.length > 0 ? libelles.join(', ') : texteParDefaut;
    };

    const fermerPanneau = () => {
        panneau.hidden = true;
        declencheur.setAttribute('aria-expanded', 'false');
    };

    declencheur.addEventListener('click', () => {
        const dejaOuvert = declencheur.getAttribute('aria-expanded') === 'true';

        if (dejaOuvert) {
            fermerPanneau();
        } else {
            panneau.hidden = false;
            declencheur.setAttribute('aria-expanded', 'true');
        }
    });

    cases.forEach((uneCase) => uneCase.addEventListener('change', majTexte));

    document.addEventListener('click', (evenement) => {
        if (!panneau.hidden && !menuTypes.contains(evenement.target)) {
            fermerPanneau();
        }
    });

    document.addEventListener('keydown', (evenement) => {
        if (evenement.key === 'Escape' && !panneau.hidden) {
            fermerPanneau();
            declencheur.focus();
        }
    });

    // Au chargement : affiche les types déjà cochés (ex. après une erreur de
    // validation qui réaffiche le formulaire avec des cases déjà sélectionnées).
    majTexte();
}
