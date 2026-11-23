(function () {
	'use strict';

	var FROM = 'Pubblicità e Informazione';
	var TO = 'Collegamenti utili';

	function replaceText(root) {
		var nodes = (root || document).querySelectorAll(
			'.carousel-notice, section.bg-gray-light p.text-center'
		);

		nodes.forEach(function (el) {
			var section = el.closest('section') || el.parentElement;
			if (!section) {
				return;
			}

			section.querySelectorAll('p.text-center').forEach(function (p) {
				if (p.textContent && p.textContent.trim() === FROM) {
					p.textContent = TO;
				}
			});
		});

		// Fallback: qualsiasi p con quel testo esatto.
		document.querySelectorAll('p.text-center').forEach(function (p) {
			if (p.textContent && p.textContent.trim() === FROM) {
				p.textContent = TO;
			}
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			replaceText(document);
		});
	} else {
		replaceText(document);
	}
})();
