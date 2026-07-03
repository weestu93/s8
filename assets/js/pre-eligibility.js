/**
 * Pre-eligibility income threshold highlighter.
 * Pure client-side — no data is stored or transmitted.
 */
(function () {
	'use strict';

	var select = document.getElementById('s8-family-size');
	var table = document.getElementById('s8-eligibility-table');

	if (!select || !table) {
		return;
	}

	var rows = table.querySelectorAll('tbody tr[data-size]');

	/**
	 * Highlight the table row matching the selected household size.
	 *
	 * @param {string} size Selected household size value.
	 */
	function highlightRow(size) {
		rows.forEach(function (row) {
			var isActive = row.getAttribute('data-size') === size;
			row.classList.toggle('is-active', isActive);
			if (isActive) {
				row.setAttribute('aria-current', 'true');
			} else {
				row.removeAttribute('aria-current');
			}
		});
	}

	select.addEventListener('change', function () {
		highlightRow(select.value);
	});

	highlightRow(select.value);
})();
