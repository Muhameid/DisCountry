// Fiche d'un lieu (?route=lieu) : fait avancer le diaporama de photos (même
// HTML/CSS que les pages Villes, vl-diaporama/vl-diapo/vl-fleche/vl-points —
// voir style.css section 14) UNIQUEMENT au clic sur les flèches, jamais tout
// seul : contrairement à ville.js, il faut garder le lien "Signaler cette
// photo" affiché en sync avec la photo actuellement visible, ce qu'un
// défilement automatique en arrière-plan ne permettrait pas de garantir.

const diaporama = document.querySelector('[data-diaporama]');

if (diaporama) {
    const photos = diaporama.querySelectorAll('.vl-diapo');
    const points = diaporama.querySelectorAll('.vl-point');
    const liensSignaler = document.querySelectorAll('[data-signaler-photo]');
    let numeroActuel = 0;

    const afficher = (numero) => {
        photos[numeroActuel]?.classList.remove('vl-diapo-active');
        points[numeroActuel]?.classList.remove('vl-point-actif');
        liensSignaler[numeroActuel]?.setAttribute('hidden', '');

        numeroActuel = (numero + photos.length) % photos.length;

        photos[numeroActuel]?.classList.add('vl-diapo-active');
        points[numeroActuel]?.classList.add('vl-point-actif');
        liensSignaler[numeroActuel]?.removeAttribute('hidden');
    };

    diaporama.querySelectorAll('.vl-fleche').forEach((fleche) => {
        fleche.addEventListener('click', () => {
            const sens = fleche.classList.contains('vl-fleche-gauche') ? -1 : 1;
            afficher(numeroActuel + sens);
        });
    });
}
