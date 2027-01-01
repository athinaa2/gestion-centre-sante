// Interrupteurs en mode « checkbox » : met à jour le texte (Ouvert/Fermé, Actif/Désactivé).
export function initToggle() {
    document.querySelectorAll('input[data-toggle]').forEach((input) => {
        const text = input.closest('.toggle')?.querySelector('[data-toggle-text]');
        if (!text) return;

        input.addEventListener('change', () => {
            text.textContent = input.checked ? text.dataset.on : text.dataset.off;
        });
    });
}
