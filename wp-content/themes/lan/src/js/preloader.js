/**
 * One-shot preloader. The hero art SVG (filled outlines) is "traced" full-screen: every path is drawn as a
 * pen line (stroke dash) then filled. Paths are split into parallel streams (landscape L/R, hen A, hen B,
 * grass/specks) that draw simultaneously. Then the SAME element flies (FLIP) to its place in the hero.
 *
 * Resolves when the art is in place (page animations start then); backdrop fades out in parallel.
 */

import { gsap } from 'gsap';

const COLOR = '#757134';
const STROKE = 1.2;
const TRACE_TOTAL = 3.2; // seconds of sequential drawing per stream
const FLY = 1.1;

const setCookie = (name, days) => {
	const d = new Date(Date.now() + days * 864e5).toUTCString();
	document.cookie = `${name}=1; expires=${d}; path=/; SameSite=Lax`;
};

// Stream by position in art space (1200×617).
const streamOf = (cx, cy) => {
	if (cx > 840 && cx < 1100 && cy > 190 && cy < 350) return 2; // hen A
	if (cx > 675 && cx < 945 && cy > 300 && cy < 600) return 3; // hen B
	if (cy < 150) return cx < 520 ? 0 : 1; // landscape left / right
	return 4; // grass, specks
};

export const initPreloader = () =>
	new Promise((resolve) => {
		const root = document.documentElement;
		const art = document.querySelector('[data-lan-hero-art]');
		const svg = art && art.querySelector('svg');
		if (!root.classList.contains('lan-pl-run') || !svg) {
			root.classList.remove('lan-pl-run');
			return resolve();
		}

		const cfg = window.lanPreloader || { cookie: 'lan_pl', days: 14 };
		setCookie(cfg.cookie, cfg.days);
		window.scrollTo(0, 0);

		const vw = window.innerWidth;
		const vh = window.innerHeight;
		// Centre the visible drawing (not the empty left part of the art box). On mobile the SVG is CSS-scaled
// (k = rendered width / intrinsic width), so all measurements are converted to screen pixels.
		const bb = svg.getBBox();
		const rect = svg.getBoundingClientRect();
		const k = rect.width / (parseFloat(svg.getAttribute('width')) || rect.width);
		const scale = Math.min((vw * 0.85) / (bb.width * k), (vh * 0.8) / (bb.height * k));

		// FLIP: measure natural place, then put the drawing in the middle of the screen.
		gsap.set(art, { x: 0, y: 0, scale: 1 });
		const r = svg.getBoundingClientRect();
		const from = {
			x: vw / 2 - (bb.x + bb.width / 2) * k * scale - r.left,
			y: vh / 2 - (bb.y + bb.height / 2) * k * scale - r.top,
			scale,
		};
		gsap.set(art, { ...from, transformOrigin: '0 0' });

		const paths = [...svg.querySelectorAll('path')];
		const items = paths.map((p) => {
			const b = p.getBBox();
			return { p, cx: b.x + b.width / 2, cy: b.y + b.height / 2, area: Math.max(b.width * b.height, 0.01) };
		});

		items.forEach(({ p }) => {
			p.setAttribute('pathLength', '1');
			gsap.set(p, { fillOpacity: 0, stroke: COLOR, strokeWidth: STROKE, strokeDasharray: '1 1', strokeDashoffset: 1 });
		});

		root.classList.add('lan-pl-ready');

		const streams = [[], [], [], [], []];
		items.forEach((it) => streams[streamOf(it.cx, it.cy)].push(it));
		streams[0].sort((a, b) => a.cx - b.cx);
		streams[1].sort((a, b) => a.cx - b.cx);
		streams[2].sort((a, b) => b.area - a.area);
		streams[3].sort((a, b) => b.area - a.area);
		streams[4].sort(() => Math.random() - 0.5);

		const tl = gsap.timeline({ onComplete: finish });

		streams.forEach((list) => {
			const raw = list.map((it) => Math.min(1.2, Math.max(0.12, Math.sqrt(it.area) / 90)));
			const seq = raw.reduce((s, d) => s + d * 0.55, 0) || 1;
			const k = Math.min(1, TRACE_TOTAL / seq);
			let t = 0;
			list.forEach((it, i) => {
				const dur = raw[i] * k;
				tl.to(it.p, { strokeDashoffset: 0, duration: dur, ease: 'power1.inOut' }, t);
				tl.to(it.p, { fillOpacity: 1, duration: Math.max(0.2, dur * 0.6), ease: 'power1.out' }, t + dur * 0.6);
				tl.to(it.p, { strokeOpacity: 0, duration: Math.max(0.2, dur * 0.6), ease: 'none' }, t + dur * 0.8);
				t += dur * 0.55;
			});
		});

		// Hold a beat, then shrink into the hero.
		tl.to(art, { x: 0, y: 0, scale: 1, duration: FLY, ease: 'power3.inOut' }, '+=0.3');

		function finish() {
			paths.forEach((p) => {
				p.removeAttribute('style');
				p.removeAttribute('pathLength');
			});
			gsap.set(art, { clearProps: 'transform' });
			const backdrop = document.querySelector('.lan-pl');
			const cleanup = () => {
				root.classList.remove('lan-pl-run', 'lan-pl-ready');
				root.classList.add('lan-pl-skip');
				backdrop?.remove();
			};
			// Backdrop (styled by .lan-pl-run) fades out while page animations start.
			if (backdrop) gsap.to(backdrop, { opacity: 0, duration: 0.5, onComplete: cleanup });
			else cleanup();
			document.dispatchEvent(new CustomEvent('mw:preloader:done'));
			resolve();
		}
	});
