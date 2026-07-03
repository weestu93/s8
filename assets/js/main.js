/**
 * Section 8 Airsoft — Core Theme Scripts
 *
 * @package Section8_Airsoft
 */

(function () {
	'use strict';

	/**
	 * Mobile navigation toggle.
	 */
	function initMobileNav() {
		var toggle = document.querySelector('.s8-menu-toggle');
		var mobileNav = document.getElementById('s8-mobile-nav');

		if (!toggle || !mobileNav) {
			return;
		}

		toggle.addEventListener('click', function () {
			var isOpen = mobileNav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
			mobileNav.hidden = !isOpen;

			var icon = toggle.querySelector('i');
			if (icon) {
				icon.className = isOpen ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
			}
		});

		mobileNav.querySelectorAll('a').forEach(function (link) {
			link.addEventListener('click', function () {
				mobileNav.classList.remove('is-open');
				mobileNav.hidden = true;
				toggle.setAttribute('aria-expanded', 'false');
				var icon = toggle.querySelector('i');
				if (icon) {
					icon.className = 'fa-solid fa-bars';
				}
			});
		});
	}

	/**
	 * Real-time countdown to next game day.
	 */
	function initCountdown() {
		var container = document.getElementById('s8-countdown');

		if (!container || typeof s8Theme === 'undefined') {
			return;
		}

		var targetTimestamp = parseInt(s8Theme.nextGameTimestamp, 10) * 1000;
		var units = {
			days: container.querySelector('[data-unit="days"]'),
			hours: container.querySelector('[data-unit="hours"]'),
			minutes: container.querySelector('[data-unit="minutes"]'),
			seconds: container.querySelector('[data-unit="seconds"]'),
		};

		if (!targetTimestamp || isNaN(targetTimestamp)) {
			setCountdownValues(units, '--');
			return;
		}

		function pad(value) {
			return String(value).padStart(2, '0');
		}

		function setCountdownValues(unitElements, days, hours, minutes, seconds) {
			if (unitElements.days) {
				unitElements.days.textContent = days;
			}
			if (unitElements.hours) {
				unitElements.hours.textContent = hours;
			}
			if (unitElements.minutes) {
				unitElements.minutes.textContent = minutes;
			}
			if (unitElements.seconds) {
				unitElements.seconds.textContent = seconds;
			}
		}

		function tick() {
			var now = Date.now();
			var diff = targetTimestamp - now;

			if (diff <= 0) {
				setCountdownValues(units, '00', '00', '00', '00');
				return;
			}

			var days = Math.floor(diff / (1000 * 60 * 60 * 24));
			var hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
			var minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
			var seconds = Math.floor((diff % (1000 * 60)) / 1000);

			setCountdownValues(units, pad(days), pad(hours), pad(minutes), pad(seconds));
		}

		tick();
		setInterval(tick, 1000);
	}

	/**
	 * Header scroll state — subtle border emphasis.
	 */
	function initHeaderScroll() {
		var header = document.querySelector('.s8-header');

		if (!header) {
			return;
		}

		window.addEventListener(
			'scroll',
			function () {
				if (window.scrollY > 40) {
					header.style.borderBottomColor = 'rgba(57, 255, 20, 0.15)';
				} else {
					header.style.borderBottomColor = '';
				}
			},
			{ passive: true }
		);
	}

	document.addEventListener('DOMContentLoaded', function () {
		initMobileNav();
		initCountdown();
		initHeaderScroll();
	});
})();
