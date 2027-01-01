// Formulaire de contact purement visuel : aucune donnée n'est envoyée au serveur.
export function initContactForm() {
    const form = document.querySelector('[data-demo-form]');
    if (!form) return;

    const status = form.querySelector('[data-form-status]');

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        if (status) {
            status.textContent = 'Ce formulaire n’est pas encore actif. Contactez-nous par téléphone ou par e-mail.';
        }
    });
}
