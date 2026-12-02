/**
 * Mobile menu overlay (Figma 105:7978): burger opens, close button / link click / Esc closes.
 * Scroll is frozen through body.mw-scroll-lock (Lenis listens to it).
 */
export const initMenu = () => {
	const menu = document.getElementById('lan-menu');
	const openBtn = document.querySelector('[data-lan-menu-open]');
	if (!menu || !openBtn) return;

	const set = (open) => {
		menu.classList.toggle('hidden', !open);
		openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
		document.body.classList.toggle('mw-scroll-lock', open);
		document.documentElement.style.overflow = open ? 'hidden' : '';
		if (open) menu.querySelector('[data-lan-menu-close]')?.focus();
		else openBtn.focus({ preventScroll: true });
	};

	openBtn.addEventListener('click', () => set(true));
	menu.querySelector('[data-lan-menu-close]')?.addEventListener('click', () => set(false));
	menu.addEventListener('click', (e) => {
		if (e.target.closest('a')) set(false);
	});
	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape' && !menu.classList.contains('hidden')) set(false);
	});
	window.matchMedia('(min-width: 1024px)').addEventListener('change', (e) => {
		if (e.matches && !menu.classList.contains('hidden')) set(false);
	});
};
