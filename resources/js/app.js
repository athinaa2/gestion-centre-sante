import { initMenu } from './modules/menu.js';
import { initDoctorsFilter } from './modules/doctors-filter.js';
import { initPasswordToggle } from './modules/password-toggle.js';
import { initContactForm } from './modules/contact-form.js';
// Ajouter ces 3 imports avec les autres imports…
import { initChipFilter } from './modules/chip-filter.js';
import { initToggle } from './modules/toggle.js';
import { initRailTooltips } from './modules/rail-tooltips.js';

// Indique au CSS que JavaScript fonctionne (le menu mobile reste visible sans JS).
document.documentElement.classList.add('js');

initMenu();
initDoctorsFilter();
initPasswordToggle();
initContactForm();
//Ajouter 3 appels à la suite des autres init…() :
initChipFilter();
initToggle();
initRailTooltips();




