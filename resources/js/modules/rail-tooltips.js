// Colonne d'icônes : la touche Échap masque les bulles (WCAG 1.4.13, contenu au survol ou au focus).
// Elles réapparaissent dès qu'on survole ou qu'on focalise un autre lien.
export function initRailTooltips() {
    const rail = document.querySelector('.app-rail');
    if (!rail) return;

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') rail.classList.add('tooltips-off');
    });

    rail.addEventListener('mouseover', () => rail.classList.remove('tooltips-off'));
    rail.addEventListener('focusin', () => rail.classList.remove('tooltips-off'));
}
