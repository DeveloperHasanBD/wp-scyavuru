/**
 * Form enhancements for the redapple theme.
 *
 * Upgrades the native <select> inside any `.cselect` wrapper into the design's
 * animated dropdown. The real select stays in the DOM (visually hidden) so
 * Contact Form 7 keeps handling validation and submission exactly as it
 * normally would — the custom UI only writes values back into it.
 *
 * Used by the contact block (acf/contact-sec-2) and by the collection landing
 * pages (taxonomy-collection.php), so it lives here once rather than being
 * inlined in each template.
 *
 * Without JavaScript the native select is styled to match the design on its
 * own, so the form stays fully usable.
 *
 * @package redapple
 */
(function () {
	'use strict';

	var SVG_NS = 'http://www.w3.org/2000/svg';

	function enhance(sel) {
		var native = sel.querySelector('select');

		if (!native || sel.dataset.scyEnhanced === '1') {
			return;
		}
		sel.dataset.scyEnhanced = '1';

		var placeholder = sel.getAttribute('data-placeholder') || '';
		var choices = Array.prototype.filter.call(native.options, function (o) {
			return o.value !== '';
		});

		// Toggle button.
		var toggle = document.createElement('button');
		toggle.type = 'button';
		toggle.className = 'cselect-toggle';
		toggle.setAttribute('aria-haspopup', 'listbox');
		toggle.setAttribute('aria-expanded', 'false');

		var valueEl = document.createElement('span');
		valueEl.className = 'cselect-value';
		valueEl.textContent = placeholder;
		toggle.appendChild(valueEl);

		var chevron = document.createElementNS(SVG_NS, 'svg');
		chevron.setAttribute('class', 'cselect-chevron');
		chevron.setAttribute('width', '12');
		chevron.setAttribute('height', '7');
		chevron.setAttribute('viewBox', '0 0 12 7');
		chevron.setAttribute('fill', 'none');
		chevron.setAttribute('aria-hidden', 'true');

		var path = document.createElementNS(SVG_NS, 'path');
		path.setAttribute('d', 'M1 1l5 5 5-5');
		path.setAttribute('stroke', 'currentColor');
		path.setAttribute('stroke-width', '1.3');
		path.setAttribute('stroke-linecap', 'round');
		path.setAttribute('stroke-linejoin', 'round');
		chevron.appendChild(path);
		toggle.appendChild(chevron);

		// Options list.
		var menu = document.createElement('ul');
		menu.className = 'cselect-menu';
		menu.setAttribute('role', 'listbox');
		menu.setAttribute('aria-label', placeholder);

		var items = choices.map(function (option) {
			var li = document.createElement('li');
			li.setAttribute('role', 'option');
			li.setAttribute('data-value', option.value);
			li.textContent = option.label || option.text;
			menu.appendChild(li);
			return li;
		});

		sel.appendChild(toggle);
		sel.appendChild(menu);
		sel.classList.add('is-enhanced');

		function closeMenu() {
			sel.classList.remove('is-open');
			toggle.setAttribute('aria-expanded', 'false');
		}
		function openMenu() {
			sel.classList.add('is-open');
			toggle.setAttribute('aria-expanded', 'true');
		}

		// Mirror the native select's state onto the custom UI.
		function sync() {
			var value = native.value;

			items.forEach(function (li) {
				li.classList.toggle('is-selected', li.getAttribute('data-value') === value && value !== '');
			});

			if (value === '') {
				valueEl.textContent = placeholder;
				sel.classList.remove('has-value');
			} else {
				var match = choices.filter(function (o) { return o.value === value; })[0];
				valueEl.textContent = match ? (match.label || match.text) : value;
				sel.classList.add('has-value');
			}

			toggle.classList.toggle('is-invalid', native.classList.contains('wpcf7-not-valid'));
		}

		toggle.addEventListener('click', function (e) {
			e.stopPropagation();
			if (sel.classList.contains('is-open')) { closeMenu(); } else { openMenu(); }
		});

		items.forEach(function (li) {
			li.addEventListener('click', function () {
				native.value = li.getAttribute('data-value');
				native.dispatchEvent(new Event('change', { bubbles: true }));
				sync();
				closeMenu();
			});
		});

		native.addEventListener('change', sync);
		document.addEventListener('click', function (e) { if (!sel.contains(e.target)) { closeMenu(); } });
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeMenu(); } });

		// CF7 resets fields after a successful send and repaints validation
		// state after a failed one — re-sync on every submit outcome.
		['wpcf7mailsent', 'wpcf7invalid', 'wpcf7spam', 'wpcf7mailfailed', 'wpcf7submit'].forEach(function (evt) {
			document.addEventListener(evt, function () { window.setTimeout(sync, 0); });
		});

		sync();
	}

	function enhanceAll() {
		Array.prototype.forEach.call(document.querySelectorAll('.cselect'), enhance);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', enhanceAll);
	} else {
		enhanceAll();
	}
})();
