/**
 * Cycle diagram, mobile only (< 1024 px): one step at a time, arrow buttons + swipe.
 * On desktop all steps are positioned absolutely and this script does nothing visible
 * (CSS keeps every .lan-step displayed ≥ 1024 px).
 */
export const initCycle = () => {
	document.querySelectorAll('[data-lan-cycle]').forEach((root) => {
		const steps = [...root.querySelectorAll('.lan-step')];
		if (steps.length < 2) return;
		let i = 0;

		const show = (n) => {
			i = (n + steps.length) % steps.length;
			steps.forEach((s, k) => s.classList.toggle('is-active', k === i));
		};

		root.querySelector('[data-lan-cycle-next]')?.addEventListener('click', () => show(i + 1));
		root.querySelector('[data-lan-cycle-prev]')?.addEventListener('click', () => show(i - 1));

		let x0 = null;
		root.addEventListener('pointerdown', (e) => {
			if (e.pointerType === 'mouse') return;
			x0 = e.clientX;
		});
		root.addEventListener('pointerup', (e) => {
			if (x0 === null) return;
			const dx = e.clientX - x0;
			x0 = null;
			if (Math.abs(dx) > 40) show(i + (dx < 0 ? 1 : -1));
		});
		root.addEventListener('pointercancel', () => (x0 = null));
	});
};
