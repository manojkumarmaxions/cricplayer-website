(function () {
	'use strict';

	var header = document.getElementById('site-header');
	var toggle = document.getElementById('nav-toggle');
	var nav = document.getElementById('site-nav');

	/* Mobile menu */
	function setMenu(open) {
		if (!toggle || !nav) return;
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		nav.classList.toggle('is-open', open);
	}
	if (toggle) {
		toggle.addEventListener('click', function () {
			setMenu(toggle.getAttribute('aria-expanded') !== 'true');
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') setMenu(false);
		});
		window.addEventListener('resize', function () {
			if (window.innerWidth > 860) setMenu(false);
		});
	}

	/* Header shadow on scroll */
	function onScroll() {
		if (header) header.classList.toggle('is-scrolled', window.scrollY > 10);
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	/* Smooth scroll for in-page anchors (+ close mobile menu) */
	document.addEventListener('click', function (e) {
		var a = e.target.closest('a[href*="#"]');
		if (!a) return;
		var url;
		try { url = new URL(a.href, window.location.href); } catch (err) { return; }
		if (url.pathname !== window.location.pathname || url.origin !== window.location.origin || !url.hash || url.hash === '#') return;
		var target = document.querySelector(url.hash);
		if (!target) return;
		e.preventDefault();
		setMenu(false);
		var offset = header ? header.offsetHeight : 0;
		var top = target.getBoundingClientRect().top + window.pageYOffset - offset + 1;
		window.scrollTo({ top: top, behavior: 'smooth' });
		if (history.pushState) history.pushState(null, '', url.hash);
	});

	/* Module tabs (accessible, arrow-key navigation) */
	document.querySelectorAll('[data-tabs]').forEach(function (root) {
		var tabs = Array.prototype.slice.call(root.querySelectorAll('[role="tab"]'));
		var panels = Array.prototype.slice.call(root.querySelectorAll('[role="tabpanel"]'));

		function activate(tab, focus) {
			tabs.forEach(function (t) {
				var on = t === tab;
				t.classList.toggle('is-active', on);
				t.setAttribute('aria-selected', on ? 'true' : 'false');
				t.tabIndex = on ? 0 : -1;
			});
			panels.forEach(function (p) {
				var on = p.id === tab.getAttribute('aria-controls');
				p.classList.toggle('is-active', on);
				p.hidden = !on;
			});
			if (focus) tab.focus();
		}

		tabs.forEach(function (tab, i) {
			tab.addEventListener('click', function () { activate(tab); });
			tab.addEventListener('keydown', function (e) {
				var next = null;
				if (e.key === 'ArrowRight') next = tabs[(i + 1) % tabs.length];
				else if (e.key === 'ArrowLeft') next = tabs[(i - 1 + tabs.length) % tabs.length];
				else if (e.key === 'Home') next = tabs[0];
				else if (e.key === 'End') next = tabs[tabs.length - 1];
				if (next) { e.preventDefault(); activate(next, true); }
			});
		});
	});

	/* Discovery search chips (visual demo) */
	var chips = document.querySelectorAll('.chip');
	var input = document.querySelector('.search-demo__bar input');
	chips.forEach(function (chip) {
		chip.addEventListener('click', function () {
			chips.forEach(function (c) { c.classList.remove('is-active'); });
			chip.classList.add('is-active');
			if (input) {
				input.placeholder = 'Search by ' + chip.textContent.trim().toLowerCase() + '…';
				input.focus();
			}
		});
	});
})();
