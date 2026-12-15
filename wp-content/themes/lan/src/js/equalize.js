/**
 * Equal-height blocks (desktop ≥ 1024 px): inside every [data-lan-eq-group] all elements with the same
 * data-lan-eq="<key>" get the height of the tallest one (min-height), so e.g. in the Products cards every title box
 * has the same height and the texts start on one line. Below 1024 px (single column) nothing is forced.
 */
export const initEqualize = () => {
	const groups = [...document.querySelectorAll('[data-lan-eq-group]')];
	if (!groups.length) return;

	const run = () => {
		const wide = window.matchMedia('(min-width: 1024px)').matches;
		groups.forEach((group) => {
			const keys = new Set([...group.querySelectorAll('[data-lan-eq]')].map((el) => el.dataset.lanEq));
			keys.forEach((key) => {
				const items = [...group.querySelectorAll(`[data-lan-eq="${key}"]`)];
				items.forEach((el) => (el.style.minHeight = ''));
				if (!wide) return;
				const max = Math.max(...items.map((el) => el.offsetHeight));
				items.forEach((el) => (el.style.minHeight = `${max}px`));
			});
		});
	};

	let t;
	const later = () => {
		clearTimeout(t);
		t = setTimeout(run, 100);
	};
	run();
	window.addEventListener('resize', later, { passive: true });
	window.addEventListener('load', run);
	document.fonts?.ready.then(run);
};
