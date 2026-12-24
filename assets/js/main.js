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
			if (window.innerWidth > 991) setMenu(false);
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

	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* Scroll reveal (staggered) */
	document.querySelectorAll('[data-stagger]').forEach(function (group) {
		group.querySelectorAll(':scope > .sr').forEach(function (el, i) {
			el.style.setProperty('--sd', (i * 0.1) + 's');
		});
	});
	var revealEls = document.querySelectorAll('.sr');
	if (!('IntersectionObserver' in window) || reduce) {
		revealEls.forEach(function (el) { el.classList.add('in'); });
	} else {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
			});
		}, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
		revealEls.forEach(function (el) { io.observe(el); });
	}

	/* Module tabs: sliding orange pill + focus the matching preview card(s) */
	document.querySelectorAll('[data-modtabs]').forEach(function (root) {
		var tabs = Array.prototype.slice.call(root.querySelectorAll('.mod-tab'));
		var ind = root.querySelector('.mod-tabs__ind');
		var showcase = document.querySelector('[data-showcase]');

		function place(tab) {
			if (!ind) return;
			ind.style.width = tab.offsetWidth + 'px';
			ind.style.transform = 'translateX(' + tab.offsetLeft + 'px)';
		}
		function activate(tab) {
			tabs.forEach(function (t) {
				var on = t === tab;
				t.classList.toggle('is-active', on);
				t.setAttribute('aria-pressed', on ? 'true' : 'false');
			});
			place(tab);
			if (showcase) showcase.setAttribute('data-focus', tab.getAttribute('data-focus'));
		}
		tabs.forEach(function (t) { t.addEventListener('click', function () { activate(t); }); });
		var start = root.querySelector('.mod-tab.is-active') || tabs[0];
		if (ind) ind.style.transition = 'none';
		place(start);
		requestAnimationFrame(function () { if (ind) ind.style.transition = ''; });
		window.addEventListener('resize', function () { place(root.querySelector('.mod-tab.is-active') || tabs[0]); });
		if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { place(root.querySelector('.mod-tab.is-active') || tabs[0]); });
	});

	/* City quick-filters (visual demo) */
	var pills = document.querySelectorAll('.city-pill');
	var search = document.querySelector('.search-bar input');
	pills.forEach(function (p) {
		p.addEventListener('click', function () {
			var on = p.classList.contains('is-active');
			pills.forEach(function (x) { x.classList.remove('is-active'); });
			if (!on) p.classList.add('is-active');
			if (search) { search.value = on ? '' : p.textContent.trim(); search.focus(); }
		});
	});

	/* Hero carousel (crossfade, 5.5s auto-advance driven by the active dot's CSS progress animation) */
	var hero = document.querySelector('[data-hero]');
	if (hero) {
		var reduceMotion = reduce;
		var slides = Array.prototype.slice.call(hero.querySelectorAll('.hero__slide'));
		var dots = Array.prototype.slice.call(hero.querySelectorAll('.dot'));
		var photos = Array.prototype.slice.call(hero.querySelectorAll('.hero__photo'));
		var current = 0;

		function go(n) {
			n = (n + slides.length) % slides.length;
			if (n === current) return;
			slides.forEach(function (s, i) {
				var on = i === n;
				s.classList.toggle('is-active', on);
				s.setAttribute('aria-hidden', on ? 'false' : 'true');
				s.querySelectorAll('a').forEach(function (a) {
					if (on) a.removeAttribute('tabindex'); else a.setAttribute('tabindex', '-1');
				});
			});
			dots.forEach(function (d, i) {
				d.classList.toggle('is-active', i === n);
				d.setAttribute('aria-selected', i === n ? 'true' : 'false');
			});
			photos.forEach(function (p, i) { p.classList.toggle('is-active', i === n); });
			current = n;
		}

		dots.forEach(function (d, i) { d.addEventListener('click', function () { go(i); }); });

		if (reduceMotion) {
			hero.classList.add('no-autoplay');
		} else {
			dots.forEach(function (d) {
				d.firstElementChild.addEventListener('animationend', function (e) {
					if (e.animationName === 'heroprogress') go(current + 1);
				});
			});
		}

		function pause(on) { hero.classList.toggle('is-paused', on); }
		hero.addEventListener('mouseenter', function () { pause(true); });
		hero.addEventListener('mouseleave', function () { pause(false); });
		hero.addEventListener('focusin', function () { pause(true); });
		hero.addEventListener('focusout', function () { pause(false); });
		document.addEventListener('visibilitychange', function () { pause(document.hidden); });

		hero.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowLeft') go(current - 1);
			else if (e.key === 'ArrowRight') go(current + 1);
		});

		var sx = 0, sy = 0;
		hero.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; sy = e.touches[0].clientY; }, { passive: true });
		hero.addEventListener('touchend', function (e) {
			var dx = e.changedTouches[0].clientX - sx, dy = e.changedTouches[0].clientY - sy;
			if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) go(current + (dx < 0 ? 1 : -1));
		}, { passive: true });
	}

	/* Contact form: client-side validation + inline success (falls back to normal POST without JS) */
	var cform = document.querySelector('[data-contact-form]');
	if (cform) {
		var rules = {
			cp_name: function (v) { return v.trim().length >= 2 || 'Please enter your full name.'; },
			cp_phone: function (v) { return /^\+?[\d\s\-()]{7,16}$/.test(v.trim()) || 'Please enter a valid phone number.'; },
			cp_email: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()) || 'Please enter a valid email address.'; },
			cp_message: function (v) { return v.trim().length >= 10 || 'Please tell us a little more (at least 10 characters).'; }
		};
		function check(input) {
			var rule = rules[input.name];
			if (!rule) return true;
			var res = rule(input.value);
			var field = input.closest('.field');
			var msg = field.querySelector('.field__err');
			var ok = res === true;
			field.classList.toggle('has-error', !ok);
			input.setAttribute('aria-invalid', ok ? 'false' : 'true');
			if (msg) msg.textContent = ok ? '' : res;
			return ok;
		}
		Object.keys(rules).forEach(function (n) {
			var el = cform.elements[n];
			el.addEventListener('blur', function () { check(el); });
			el.addEventListener('input', function () { if (el.closest('.field').classList.contains('has-error')) check(el); });
		});
		var okBox = document.querySelector('[data-form-ok]');
		var errBox = document.querySelector('[data-form-err]');
		cform.addEventListener('submit', function (e) {
			var valid = true, first = null;
			Object.keys(rules).forEach(function (n) {
				var el = cform.elements[n];
				if (!check(el)) { valid = false; if (!first) first = el; }
			});
			if (!valid) { e.preventDefault(); if (first) first.focus(); return; }
			if (!window.fetch || !window.FormData) return; /* plain POST fallback */
			e.preventDefault();
			var btn = cform.querySelector('.send-btn');
			btn.disabled = true;
			if (okBox) okBox.hidden = true;
			if (errBox) errBox.hidden = true;
			fetch(cform.action, {
				method: 'POST',
				body: new FormData(cform),
				headers: { 'X-Requested-With': 'XMLHttpRequest' },
				credentials: 'same-origin'
			}).then(function (r) {
				return r.json().catch(function () { return { success: r.ok, message: '' }; });
			}).then(function (d) {
				btn.disabled = false;
				if (d && d.success) {
					cform.reset();
					if (okBox) { okBox.hidden = false; okBox.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'center' }); }
				} else if (errBox) {
					errBox.textContent = (d && d.message) || 'Sorry, something went wrong. Please try again or WhatsApp us.';
					errBox.hidden = false;
				}
			}).catch(function () {
				btn.disabled = false;
				if (errBox) { errBox.textContent = 'Network error. Please try again or WhatsApp us.'; errBox.hidden = false; }
			});
		});
	}

	/* Live Score: filter pills + live search (fade in/out) */
	var ls = document.querySelector('[data-ls]');
	if (ls) {
		var lsCards = Array.prototype.slice.call(ls.querySelectorAll('.m-card'));
		var lsPills = Array.prototype.slice.call(document.querySelectorAll('.ls-pill'));
		var lsInput = document.querySelector('[data-ls-search]');
		var lsEmpty = ls.querySelector('[data-ls-empty]');
		var lsState = { f: 'live', q: '' };
		var lsFirst = true;

		function lsMatch(c) {
			var cats = (c.getAttribute('data-cat') || '').split(' ');
			var st = c.getAttribute('data-status');
			var f = lsState.f;
			var okF = (f === 'live' || f === 'upcoming' || f === 'finished') ? st === f : cats.indexOf(f) > -1;
			var okQ = !lsState.q || (c.getAttribute('data-search') || '').indexOf(lsState.q) > -1;
			return okF && okQ;
		}
		function lsShow(c) {
			if (!c.hidden && !c.classList.contains('is-out')) return;
			clearTimeout(c._t);
			c.hidden = false;
			void c.offsetWidth;
			c.classList.remove('is-out');
		}
		function lsHide(c) {
			if (c.hidden) return;
			clearTimeout(c._t);
			if (lsFirst || reduce) { c.hidden = true; return; }
			c.classList.add('is-out');
			c._t = setTimeout(function () { c.hidden = true; }, 300);
		}
		function lsApply() {
			var any = false;
			lsCards.forEach(function (c) {
				if (lsMatch(c)) { any = true; lsShow(c); } else { lsHide(c); }
			});
			if (lsEmpty) lsEmpty.hidden = any;
		}
		lsPills.forEach(function (p) {
			p.addEventListener('click', function () {
				lsPills.forEach(function (x) { x.classList.remove('is-active'); x.setAttribute('aria-pressed', 'false'); });
				p.classList.add('is-active');
				p.setAttribute('aria-pressed', 'true');
				lsState.f = p.getAttribute('data-filter');
				lsApply();
			});
		});
		if (lsInput) lsInput.addEventListener('input', function () { lsState.q = lsInput.value.trim().toLowerCase(); lsApply(); });
		lsApply();
		lsFirst = false;

		var nb = document.querySelector('[data-notify]');
		if (nb) nb.addEventListener('click', function () {
			var on = nb.classList.toggle('is-on');
			nb.querySelector('span').textContent = on ? 'We’ll notify you' : 'Notify Me';
		});
	}

	/* Create Tournament: step 1 validation + inline step preview */
	var sform = document.querySelector('[data-setup-form]');
	if (sform) {
		var steps = Array.prototype.slice.call(document.querySelectorAll('[data-stepper] li'));
		var note = sform.querySelector('[data-step-note]');
		function setStep(n) {
			steps.forEach(function (li, i) {
				li.classList.toggle('is-active', i === n - 1);
				li.classList.toggle('is-done', i < n - 1);
				var b = li.querySelector('button');
				b.disabled = i >= n;
			});
		}
		steps.forEach(function (li, i) {
			li.querySelector('button').addEventListener('click', function () {
				if (li.classList.contains('is-done')) { setStep(i + 1); if (i === 0) note.hidden = true; }
			});
		});
		function fieldCheck(el, msg) {
			var ok = el.value.trim().length > 1;
			var fld = el.closest('.field');
			fld.classList.toggle('has-error', !ok);
			var m = fld.querySelector('.field__err');
			if (m) m.textContent = ok ? '' : msg;
			return ok;
		}
		sform.addEventListener('submit', function (e) {
			e.preventDefault();
			var n = fieldCheck(sform.elements.t_name, 'Please enter a tournament name.');
			var c = fieldCheck(sform.elements.t_city, 'Please enter the location or city.');
			if (!n || !c) {
				note.className = 'step-note step-note--err';
				note.textContent = 'Please fix the highlighted fields to continue.';
				note.hidden = false;
				(n ? sform.elements.t_city : sform.elements.t_name).focus();
				return;
			}
			var ball = sform.querySelector('input[name="t_ball"]:checked');
			note.className = 'step-note step-note--ok';
			note.innerHTML = '';
			var b = document.createElement('b');
			b.textContent = sform.elements.t_name.value.trim();
			note.appendChild(b);
			note.appendChild(document.createTextNode(' • ' + sform.elements.t_city.value.trim() + ' • ' + sform.elements.t_type.value + ' • ' + sform.elements.t_teams.value + ' • ' + (ball ? ball.value : '') + ' ball. Step 1 is done — next, add your teams and split them into pools.'));
			note.hidden = false;
			setStep(2);
		});
		['t_name', 't_city'].forEach(function (n) {
			sform.elements[n].addEventListener('input', function () {
				var fld = this.closest('.field');
				if (fld.classList.contains('has-error') && this.value.trim().length > 1) { fld.classList.remove('has-error'); fld.querySelector('.field__err').textContent = ''; }
			});
		});
	}
})();
