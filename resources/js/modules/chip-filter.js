// Pastilles de filtre en mode « button » : masque les éléments [data-status] du conteneur cible.
// Markup : <div data-chip-filter="#liste"> … <button data-filter-value="confirme" aria-pressed="false"> …
export function initChipFilter() {
    document.querySelectorAll('[data-chip-filter]').forEach((root) => {
        const target = document.querySelector(root.dataset.chipFilter);
        if (!target) return;

        const buttons = root.querySelectorAll('[data-filter-value]');
        const status = root.querySelector('[data-chip-status]');

        function apply(value) {
            let visible = 0;

            target.querySelectorAll('[data-status]').forEach((item) => {
                const show = value === 'all' || item.dataset.status === value;
                item.hidden = !show;
                if (show) visible += 1;
            });

            buttons.forEach((button) => {
                button.setAttribute('aria-pressed', String(button.dataset.filterValue === value));
            });

            if (status) {
                status.textContent = visible === 1 ? '1 résultat affiché' : `${visible} résultats affichés`;
            }
        }

        buttons.forEach((button) => {
            button.addEventListener('click', () => apply(button.dataset.filterValue));
        });
    });
}
