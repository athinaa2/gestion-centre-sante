// Filtre des médecins par spécialité (boutons aria-pressed + cartes data-specialty).
export function initDoctorsFilter() {
    const root = document.querySelector('[data-doctors-filter]');
    if (!root) return;

    const buttons = root.querySelectorAll('[data-filter]');
    const cards = root.querySelectorAll('[data-specialty]');
    const empty = root.querySelector('[data-empty]');
    const status = root.querySelector('[data-filter-status]');

    function apply(filter) {
        let visible = 0;

        cards.forEach((card) => {
            const show = filter === 'all' || card.dataset.specialty === filter;
            card.hidden = !show;
            if (show) visible += 1;
        });

        buttons.forEach((button) => {
            button.setAttribute('aria-pressed', String(button.dataset.filter === filter));
        });

        if (empty) empty.hidden = visible > 0;
        if (status) {
            status.textContent = visible === 1 ? '1 médecin affiché' : `${visible} médecins affichés`;
        }
    }

    buttons.forEach((button) => {
        button.addEventListener('click', () => apply(button.dataset.filter));
    });
}
