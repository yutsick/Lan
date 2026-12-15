import { initSmoothScroll } from './smooth-scroll.js';
import { initAnimations } from './animations.js';
import { initPreloader } from './preloader.js';
import { initForms } from './form.js';
import { initMenu } from './menu.js';
import { initScale } from './scale.js';
import { initCycle } from './cycle.js';
import { initEqualize } from './equalize.js';

const boot = () => {
	initScale();
	initMenu();
	initCycle();
	initEqualize();
	initForms();
	const lenis = initSmoothScroll();
	initPreloader().then(() => initAnimations(lenis));
};

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
else boot();
