/**
 * Lenis smooth scrolling (desktop pointer devices only, off for reduced
 * motion). Returns the instance or null. Anchor links scroll with the
 * header offset so the target H2 stays visible (Mediweb rule).
 */

import Lenis from 'lenis';
import { gsap } from 'gsap';

export const initSmoothScroll = () => {
	const fine = window.matchMedia('(pointer: fine)').matches;
	const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	if (!fine || reduced) return null;

	const lenis = new Lenis({ duration: 1.1, smoothWheel: true });
	gsap.ticker.add((time) => lenis.raf(time * 1000));
	gsap.ticker.lagSmoothing(0);

	// Freeze while a modal / the mobile menu locks the page.
	new MutationObserver(() => {
		if (document.body.classList.contains('mw-scroll-lock')) lenis.stop();
		else lenis.start();
	}).observe(document.body, { attributes: true, attributeFilter: ['class'] });

	document.addEventListener('click', (e) => {
		const link = e.target.closest('a[href*="#"]');
		if (!link || link.origin !== location.origin || link.pathname !== location.pathname) return;
		const id = decodeURIComponent(link.hash.slice(1));
		const target = id && document.getElementById(id);
		if (!target) return;
		e.preventDefault();
		const header = document.querySelector('.mw-header');
		lenis.scrollTo(target, { offset: -(header?.offsetHeight || 0) });
		history.pushState(null, '', link.hash);
	});

	window.mwLenis = lenis;
	return lenis;
};
