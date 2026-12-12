/**
 * MediCare Hospital interactions.
 *
 * @package MediCareHospital
 */
(function () {
	'use strict';

	const toggle = document.querySelector('.menu-toggle');
	const navigation = document.querySelector('.primary-navigation');

	if (toggle && navigation) {
		toggle.addEventListener('click', function () {
			const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
			toggle.setAttribute('aria-expanded', String(!isExpanded));
			navigation.classList.toggle('is-open', !isExpanded);
		});

		navigation.addEventListener('click', function (event) {
			if (event.target.closest('a')) {
				toggle.setAttribute('aria-expanded', 'false');
				navigation.classList.remove('is-open');
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && navigation.classList.contains('is-open')) {
				toggle.setAttribute('aria-expanded', 'false');
				navigation.classList.remove('is-open');
				toggle.focus();
			}
		});
	}

	const dateInput = document.querySelector('#appointment-date');
	if (dateInput) {
		const today = new Date();
		const localDate = new Date(today.getTime() - today.getTimezoneOffset() * 60000)
			.toISOString()
			.slice(0, 10);
		dateInput.min = localDate;
	}
})();
