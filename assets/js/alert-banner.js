/**
 * Alert banner dismiss — stores preference in sessionStorage only.
 */
(function () {
	'use strict';

	var banner = document.getElementById('s8-alert-banner');
	var dismissBtn = document.getElementById('s8-alert-dismiss');
	var storageKey = 's8_alert_dismissed';

	if (!banner || !dismissBtn) {
		return;
	}

	try {
		if (sessionStorage.getItem(storageKey) === 'true') {
			banner.hidden = true;
			return;
		}
	} catch (error) {
		// sessionStorage unavailable — banner remains visible.
	}

	dismissBtn.addEventListener('click', function () {
		banner.hidden = true;
		try {
			sessionStorage.setItem(storageKey, 'true');
		} catch (error) {
			// No-op.
		}
	});
})();
