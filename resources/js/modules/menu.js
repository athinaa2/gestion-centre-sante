// Menu burger (mobile) : ouverture, fermeture, Échap, clic extérieur.
export function initMenu() {
    const toggle = document.querySelector('[data-menu-toggle]');
    if (!toggle) return;

    const menu = document.getElementById(toggle.getAttribute('aria-controls'));
    if (!menu) return;

    const desktop = window.matchMedia('(min-width: 1024px)');

    function setOpen(open) {
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
        toggle.classList.toggle('is-open', open);
        menu.classList.toggle('is-open', open);
    }

    toggle.addEventListener('click', () => {
        setOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            toggle.focus();
        }
    });

    document.addEventListener('click', (event) => {
        if (toggle.getAttribute('aria-expanded') !== 'true') return;
        if (!menu.contains(event.target) && !toggle.contains(event.target)) {
            setOpen(false);
        }
    });

    desktop.addEventListener('change', (event) => {
        if (event.matches) setOpen(false);
    });
}
