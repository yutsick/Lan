/**
 * Cycle diagram, mobile only (< 1024 px): one step at a time, moving forward only (right → left):
 * both arrow buttons and a swipe to the left show the next step; there is no way back (after the last
 * step the loop starts again). On desktop all steps are positioned absolutely and this does nothing
 * (CSS keeps every .lan-step displayed ≥ 1024 px).
 */
export const initCycle = () => {
	document.querySelectorAll('[data-lan-cycle]').forEach((root) => {
		const steps = [...root.querySelectorAll('.lan-step')];
		if (steps.length < 2) return;
		let i = 0;

		const next = () => {
			i = (i + 1) % steps.length;
			steps.forEach((s, k) => s.classList.toggle('is-active', k === i));
		};

		root.querySelectorAll('[data-lan-cycle-next]').forEach((btn) => btn.addEventListener('click', next));

		// Swipe left. touch-action: pan-y (CSS) lets the browser keep vertical scroll and hand us horizontal moves.
		let x0 = null;
		let y0 = null;
		root.addEventListener('pointerdown', (e) => {
			if (e.pointerType === 'mouse') return;
			x0 = e.clientX;
			y0 = e.clientY;
		});
		root.addEventListener('pointerup', (e) => {
			if (x0 === null) return;
			const dx = e.clientX - x0;
			const dy = e.clientY - y0;
			x0 = y0 = null;
			if (dx < -40 && Math.abs(dx) > Math.abs(dy)) next();
		});
		root.addEventListener('pointercancel', () => (x0 = y0 = null));
	});
};
