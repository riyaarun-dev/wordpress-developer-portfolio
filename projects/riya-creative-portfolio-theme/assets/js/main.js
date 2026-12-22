/**
 * Riya Creative Portfolio interactions.
 *
 * @package RiyaCreative
 */
(function () {
	'use strict';
	const toggle = document.querySelector('.nav-toggle');
	const navigation = document.querySelector('.primary-navigation');

	if (toggle && navigation) {
		toggle.addEventListener('click', function () {
			const expanded = toggle.getAttribute('aria-expanded') === 'true';
			toggle.setAttribute('aria-expanded', String(!expanded));
			navigation.classList.toggle('is-open', !expanded);
			document.body.classList.toggle('menu-is-open', !expanded);
		});
		navigation.addEventListener('click', function (event) {
			if (event.target.closest('a')) {
				toggle.setAttribute('aria-expanded', 'false');
				navigation.classList.remove('is-open');
				document.body.classList.remove('menu-is-open');
			}
		});
		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && navigation.classList.contains('is-open')) {
				toggle.setAttribute('aria-expanded', 'false');
				navigation.classList.remove('is-open');
				document.body.classList.remove('menu-is-open');
				toggle.focus();
			}
		});
	}

	const revealItems = document.querySelectorAll('[data-reveal]');
	const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	if ('IntersectionObserver' in window && !reduceMotion) {
		const observer = new IntersectionObserver(function (entries, currentObserver) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					currentObserver.unobserve(entry.target);
				}
			});
		}, { threshold: 0.12, rootMargin: '0px 0px -35px 0px' });
		revealItems.forEach(function (item) { observer.observe(item); });
	} else {
		revealItems.forEach(function (item) { item.classList.add('is-visible'); });
	}
})();
