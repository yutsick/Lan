/**
 * Desktop layout is a 1440 px canvas. Between 1024 and 1439 px the whole page is scaled with CSS `zoom`
 * (--lan-zoom = viewportWidth / 1440) so nothing wraps or overflows; below 1024 px the mobile layout is used.
 * Also reserves nothing server-side: the page is simply unscaled until this script runs.
 */
export const initScale = () => {
	const root = document.documentElement;
	const apply = () => {
		const w = root.clientWidth;
		const z = w >= 1024 && w < 1440 ? w / 1440 : 1;
		root.style.setProperty('--lan-zoom', String(z));
	};
	apply();
	window.addEventListener('resize', apply, { passive: true });
};
