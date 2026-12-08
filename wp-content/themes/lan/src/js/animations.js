/**
 * Scroll animations (GSAP + ScrollTrigger).
 *
 *  - [data-anim]          reveal on enter (see tailwind/custom/components/animations.css)
 *  - [data-anim-stagger]  children appear one after another
 *  - [data-parallax]      media moves slower than the page (comments #6, #12)
 *  - [data-marquee]       continuous right → left strip (comment #4)
 *
 * prefers-reduced-motion: everything is shown immediately, no parallax / marquee motion.
 */

import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const OFFSETS = {
	'fade-up': { y: 40 },
	fade: {},
	'slide-up': { y: 80 },
	'slide-left': { x: -80 },
	'slide-right': { x: 80 },
};

const DURATION = 0.9;
const EASE = 'power3.out';
const STAGGER = 0.15;

const reduced = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const reveal = (el, delay = 0) => {
	const from = OFFSETS[el.dataset.anim] || {};
	const extra = parseFloat(el.dataset.animDelay || '0') || 0;
	gsap.fromTo(
		el,
		{ opacity: 0, ...from },
		{
			opacity: 1,
			x: 0,
			y: 0,
			duration: DURATION,
			delay: delay + extra,
			ease: EASE,
			clearProps: 'transform',
			onStart: () => el.classList.add('is-in'),
		}
	);
};

const initReveals = () => {
	const all = [...document.querySelectorAll('[data-anim]')];
	if (reduced()) {
		all.forEach((el) => el.classList.add('is-in'));
		return;
	}

	// Staggered groups: children revealed together, one after another.
	const grouped = new Set();
	document.querySelectorAll('[data-anim-stagger]').forEach((group) => {
		const items = [...group.querySelectorAll(':scope > [data-anim], :scope > * > [data-anim]')].filter(
			(el) => el.closest('[data-anim-stagger]') === group
		);
		items.forEach((el) => grouped.add(el));
		ScrollTrigger.batch(items, {
			start: 'top 88%',
			once: true,
			onEnter: (batch) => batch.forEach((el, i) => reveal(el, i * STAGGER)),
		});
	});

	// Siblings inside the same section enter in DOM order (title → text → button).
	all
		.filter((el) => !grouped.has(el))
		.forEach((el) => {
			ScrollTrigger.create({
				trigger: el,
				start: 'top 90%',
				once: true,
				onEnter: () => {
					const siblings = [...el.parentElement.children].filter((c) => c.hasAttribute('data-anim') && !grouped.has(c));
					reveal(el, Math.max(0, siblings.indexOf(el)) * 0.12);
				},
			});
		});
};

const initParallax = () => {
	if (reduced()) return;
	document.querySelectorAll('[data-parallax]').forEach((media) => {
		const section = media.parentElement;
		gsap.fromTo(
			media,
			{ yPercent: -8 },
			{
				yPercent: 8,
				ease: 'none',
				scrollTrigger: { trigger: section, start: 'top bottom', end: 'bottom top', scrub: true },
			}
		);
	});
};

const initMarquee = () => {
	document.querySelectorAll('[data-marquee]').forEach((wrap) => {
		const track = wrap.querySelector('.mw-marquee__track');
		if (!track || track.dataset.ready) return;
		track.dataset.ready = '1';

		// Duplicate the items once so the loop is seamless.
		[...track.children].forEach((item) => {
			const clone = item.cloneNode(true);
			clone.setAttribute('aria-hidden', 'true');
			track.appendChild(clone);
		});

		if (reduced()) return;

		const speed = parseFloat(wrap.dataset.marqueeSpeed || '60');
		let tween;
		const build = () => {
			tween?.kill();
			gsap.set(track, { x: 0 });
			const distance = track.scrollWidth / 2;
			tween = gsap.to(track, { x: -distance, duration: distance / speed, ease: 'none', repeat: -1 });
		};
		build();
		window.addEventListener('resize', () => build(), { passive: true });

		// Pause when off-screen (saves CPU).
		ScrollTrigger.create({
			trigger: wrap,
			start: 'top bottom',
			end: 'bottom top',
			onToggle: (self) => (self.isActive ? tween.play() : tween.pause()),
		});
	});
};

/**
 * Technologies panels (comment #16, ref. go180.nl): the photo emerges from a
 * black screen while zooming out — scrubbed with the scroll, from the moment
 * the panel enters the viewport until it is fully visible:
 * opacity 0 → 1, scale 1.5 → 1.
 */
const initTechPanels = () => {
	if (reduced()) return;
	document.querySelectorAll('[data-mw-tech] .mw-tech__panel').forEach((panel) => {
		const media = panel.querySelector('.mw-tech__media');
		if (!media) return;
		gsap.fromTo(
			media,
			{ opacity: 0, scale: 1.5 },
			{
				opacity: 1,
				scale: 1,
				ease: 'none',
				scrollTrigger: {
					trigger: panel,
					start: 'top bottom',
					// Fully visible: bottom on the viewport bottom (or top on top when taller than the screen).
					end: () => (panel.offsetHeight > window.innerHeight ? 'top top' : 'bottom bottom'),
					scrub: true,
					invalidateOnRefresh: true,
				},
			}
		);
	});
};

/**
 * Cycle diagram (desktop ≥ 1024 px): circles pop in one by one clockwise (scale + slight turn, back-ease),
 * each label rises right after its circle, the arrow ring is revealed by a clockwise conic mask in sync,
 * decor pops in last. Mobile keeps the generic fade (one step at a time).
 */
const initCycleReveal = () => {
	const desktop = window.matchMedia('(min-width: 1024px)').matches;
	document.querySelectorAll('[data-lan-cycle]').forEach((root) => {
		const items = [...root.querySelectorAll('[data-cycle]')];
		if (!items.length) return;
		if (reduced()) {
			items.forEach((el) => el.classList.add('is-in'));
			return;
		}
		if (!desktop) return;

		items.forEach((el) => el.removeAttribute('data-anim')); // opt out of the generic fade

		const circles = [...root.querySelectorAll('[data-cycle="circle"]')];
		const labels = [...root.querySelectorAll('[data-cycle="label"]')];
		const decor = [...root.querySelectorAll('[data-cycle="decor"]')];
		const arrows = root.querySelector('[data-cycle="arrows"]');
		const STEP = 0.75;
		const tl = gsap.timeline({ paused: true });

		circles.forEach((circle, i) => {
			const t = i * STEP;
			tl.fromTo(
				circle,
				{ opacity: 0, scale: 0.3, rotation: -30 },
				{ opacity: 1, scale: 1, rotation: 0, duration: 1, ease: 'back.out(1.7)', clearProps: 'transform' },
				t
			);
			if (labels[i]) {
				tl.fromTo(labels[i], { opacity: 0, y: 32 }, { opacity: 1, y: 0, duration: 0.8, ease: 'power3.out', clearProps: 'transform' }, t + 0.4);
			}
		});

		const total = circles.length * STEP;
		if (arrows) {
			const state = { a: 0 };
			const paint = () => {
				const m = `conic-gradient(from 0deg at 50% 50%, #000 ${state.a}deg, transparent ${state.a + 0.5}deg)`;
				arrows.style.webkitMaskImage = m;
				arrows.style.maskImage = m;
			};
			paint();
			tl.to(state, { a: 360, duration: total, ease: 'none', onUpdate: paint, onComplete: () => {
				arrows.style.webkitMaskImage = arrows.style.maskImage = 'none';
			} }, 0.3);
		}
		if (decor.length) {
			tl.fromTo(decor, { opacity: 0, scale: 0.4 }, { opacity: 1, scale: 1, duration: 0.8, ease: 'back.out(2)', stagger: 0.12, clearProps: 'transform' }, total - 0.2);
		}

		// Inline styles from the timeline now hold the hidden state; unlock the CSS guard.
		items.forEach((el) => el.classList.add('is-in'));
		ScrollTrigger.create({ trigger: root, start: 'top 55%', once: true, onEnter: () => tl.play() });
	});
};

/**
 * Timeline (About): the yellow line grows with the scroll and the dots fill (opacity 0.3 → 1) as the line
 * reaches them. Works for both the desktop centre line and the mobile left line.
 */
const initTimeline = () => {
	document.querySelectorAll('[data-lan-timeline]').forEach((root) => {
		const track = [...root.querySelectorAll('[data-tl-track]')].find((t) => t.offsetParent !== null);
		const dots = [...root.querySelectorAll('[data-tl-dot]')];
		if (!track) return;
		const fill = track.querySelector('[data-tl-fill]');

		if (reduced()) {
			fill.style.scale = '1 1';
			dots.forEach((d) => d.classList.add('is-filled'));
			return;
		}

		const update = () => {
			const tr = track.getBoundingClientRect();
			if (!tr.height) return;
			const p = Math.min(1, Math.max(0, (window.innerHeight * 0.6 - tr.top) / tr.height));
			fill.style.scale = `1 ${p}`; // Tailwind v4 scale-y-* uses the `scale` property, not `transform`
			const reached = tr.top + tr.height * p;
			dots.forEach((d) => {
				const r = d.getBoundingClientRect();
				d.classList.toggle('is-filled', r.top + r.height / 2 <= reached + 1);
			});
		};
		ScrollTrigger.create({ trigger: root, start: 'top bottom', end: 'bottom top', onUpdate: update, onRefresh: update });
		update();
	});
};

export const initAnimations = (lenis) => {
	if (lenis) {
		lenis.on('scroll', ScrollTrigger.update);
	}
	initMarquee();
	initCycleReveal();
	initTimeline();
	initReveals();
	initParallax();
	initTechPanels();
	window.addEventListener('load', () => ScrollTrigger.refresh());
};
