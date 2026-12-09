/**
 * LRA slider: arrows + autoplay on top of a CSS scroll-snap track.
 * The track already scrolls and swipes without this file; this only adds the extras.
 * Markup: .lra-slider > .lra-slider-track > slides, plus .lra-slider-prev / .lra-slider-next.
 */
(() => {
	const DELAY = 3000;
	const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

	const init = (root) => {
		const track = root.querySelector('.lra-slider-track');
		const prev = root.querySelector('.lra-slider-prev');
		const next = root.querySelector('.lra-slider-next');
		const slides = track ? Array.from(track.children) : [];

		if (slides.length < 2) {
			return;
		}

		root.setAttribute('role', 'region');
		root.setAttribute('aria-roledescription', 'carousel');
		slides.forEach((slide, i) => {
			slide.setAttribute('role', 'group');
			slide.setAttribute('aria-roledescription', 'slide');
			slide.setAttribute('aria-label', `${i + 1} / ${slides.length}`);
		});

		const step = () => slides[1].offsetLeft - slides[0].offsetLeft;

		// Remember where we are, so a click or tick mid-animation never reads a half-way position.
		let index = 0;
		let settle = 0;
		let lastGo = 0;

		track.addEventListener('scroll', () => {
			window.clearTimeout(settle);
			settle = window.setTimeout(() => {
				// Ignore the scroll events of our own animation; only a user swipe re-syncs the index.
				if (Date.now() - lastGo > 1500) {
					index = Math.round(track.scrollLeft / step());
				}
			}, 120);
		}, { passive: true });

		const go = (target) => {
			index = (target + slides.length) % slides.length;
			lastGo = Date.now();
			track.scrollTo({
				left: index * step(),
				behavior: reduceMotion.matches ? 'auto' : 'smooth',
			});
		};

		prev?.addEventListener('click', () => go(index - 1));
		next?.addEventListener('click', () => go(index + 1));

		let timer = 0;
		let hovering = false;
		let visible = false;

		const stop = () => {
			window.clearInterval(timer);
			timer = 0;
			track.setAttribute('aria-live', 'polite');
		};

		const start = () => {
			if (timer || hovering || !visible || document.hidden || reduceMotion.matches) {
				return;
			}
			track.setAttribute('aria-live', 'off');
			timer = window.setInterval(() => go(index + 1), DELAY);
		};

		const sync = () => (hovering || !visible || document.hidden ? stop() : start());

		root.addEventListener('mouseenter', () => { hovering = true; sync(); });
		root.addEventListener('mouseleave', () => { hovering = false; sync(); });
		root.addEventListener('focusin', () => { hovering = true; sync(); });
		root.addEventListener('focusout', () => { hovering = false; sync(); });
		document.addEventListener('visibilitychange', sync);
		reduceMotion.addEventListener('change', () => (reduceMotion.matches ? stop() : sync()));

		new IntersectionObserver((entries) => {
			visible = entries.some((entry) => entry.isIntersecting);
			sync();
		}).observe(root);
	};

	document.querySelectorAll('.lra-slider').forEach(init);
})();
