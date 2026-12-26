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

		/* KPI count-up on scroll */
	var kpis = document.querySelectorAll('[data-countup]');
	if (kpis.length && 'IntersectionObserver' in window && !reduce) {
		var kfmt = function (v, suf) { return Math.round(v).toLocaleString('en-US') + suf; };
		var kio = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (!en.isIntersecting) return;
				var el = en.target, end = parseFloat(el.getAttribute('data-countup')), suf = el.getAttribute('data-suffix') || '', t0 = null;
				kio.unobserve(el);
				(function tick(ts) {
					if (t0 === null) t0 = ts;
					var p = Math.min((ts - t0) / 1600, 1);
					el.textContent = kfmt(end * (1 - Math.pow(1 - p, 3)), suf);
					if (p < 1) requestAnimationFrame(tick); else el.textContent = kfmt(end, suf);
				})(performance.now());
			});
		}, { threshold: 0.4 });
		kpis.forEach(function (el) { el.textContent = '0' + (el.getAttribute('data-suffix') || ''); kio.observe(el); });
	}

	/* ===== Live Score: hub + match detail (client-side views, hash routed) ===== */
	var hubView = document.querySelector('[data-view="hub"]');
	if (hubView) {
		var detailView = document.querySelector('[data-view="detail"]');
		var T = {
			tt: { n: 'Trichy Titans', s: 'TT', c: '' }, ss: { n: 'Salem Spartans', s: 'SS', c: 'b' },
			ml: { n: 'Madurai Lions', s: 'ML', c: 'g' }, kw: { n: 'Kovai Warriors', s: 'KW', c: 'p' },
			loy: { n: 'Loyola College', s: 'LOY', c: 'n' }, pres: { n: 'Presidency College', s: 'PRES', c: 'r' },
			kk: { n: 'Kovai Kings', s: 'KK', c: 'p' }, erd: { n: 'Erode XI', s: 'ERD', c: 't' },
			tcc: { n: 'Thanjavur CC', s: 'TCC', c: 'g' }, tvr: { n: 'Thiruvarur XI', s: 'TVR', c: 'b' },
			cr: { n: 'Chennai Royals', s: 'CR', c: '' }, ns: { n: 'Nilgiri Stars', s: 'NS', c: 'n' }
		};
		/* Squad strings: "Name|Role|C" (flags: C = captain, WK = wicket-keeper) */
		var XI_TT = ['Arjun S|Batter|C', 'Karthik R|WK-Batter|WK', 'Suresh M|Batter', 'Praveen T|All-Rounder', 'Naveen S|Batter', 'Vignesh K|All-Rounder', 'Siddharth M|All-Rounder', 'Vijay K|Bowler', 'Sathish Kumar|Bowler', 'Manoj R|Bowler', 'Dhanush L|Bowler'];
		var XI_SS = ['Harish V|All-Rounder|C', 'Dinesh K|WK-Batter|WK', 'Mohan B|Batter', 'Yogesh T|Batter', 'Kiran S|Batter', 'Surya N|All-Rounder', 'Ranjith S|Bowler', 'Pranav M|Bowler', 'Aakash R|Bowler', 'Ganesh P|All-Rounder', 'Bala K|Bowler'];

		var MATCHES_DATA = [
			{
				id: 'ttss', status: 'live', district: true, a: 'tt', b: 'ss',
				label: 'Trichy District T20 • Final', series: 'Tiruchirappalli District Trophy 2026',
				title: 'Trichy Titans vs Salem Spartans, Final — Tiruchirappalli District Trophy 2026',
				venue: 'Anna Stadium, Trichy', when: 'Today, 7:00 PM IST', sa: '142/3 (16.4 ov)', sb: 'Yet to bat',
				note: 'Salem opt to bowl • Target 178', strip: 'LIVE (Final)',
				bar: [['LIVE SCORECARD', 'scorecard'], ['SQUADS', 'squads'], ['INFO', 'info']],
				toss: 'Salem Spartans (elected to bowl)', umpires: 'R. Senthil, K. Prabhu', third: 'M. Karthick', referee: 'S. Balaji',
				xi: { a: XI_TT, b: XI_SS },
				bench: { a: ['Rahul D', 'Hari N', 'Gokul A', 'Tamil S'], b: ['Arun V', 'Selvam P', 'Rohit J', 'Kavin M'] },
				staff: { a: 'Coach: M. Rajan • Physio: T. Anand', b: 'Coach: S. Kumaran • Physio: V. Prakash' },
				innings: [{
					team: 'TT', score: '142-3', ov: '16.4', crr: '8.52', sub: 'Salem Spartans opted to bowl',
					bat: [['Arjun S *', 'C', 'not out', 56, 32, 6, 2, '175.00', 'C'], ['Karthik R', 'wk', 'not out', 18, 12, 2, 0, '150.00', 'wk'],
						['Suresh M', '', 'c Mohan B b Harish V', 28, 24, 3, 1, '116.67'], ['Praveen T', '', 'lbw b Ranjith S', 20, 18, 2, 0, '111.11'], ['Naveen S', '', 'b Pranav M', 12, 10, 1, 0, '120.00']],
					extras: 'Extras: 8 (b 1, lb 2, w 5, nb 0)', total: 'Total: 142-3 (16.4 Overs, RR: 8.52)', dnb: 'Yet to bat: Vignesh K, Siddharth M, Vijay K, Sathish Kumar, Manoj R, Dhanush L',
					bowl: [['Harish V', '4.0', 0, 33, 1, '8.25'], ['Ranjith S', '4.0', 0, 30, 1, '7.50'], ['Pranav M', '3.0', 0, 26, 1, '8.67'], ['Aakash R', '3.0', 0, 27, 0, '9.00'], ['Ganesh P *', '2.4', 0, 23, 0, '8.63']],
					recent: ['1', '4', 'W', '6', '2', '0'], recentLbl: 'Recent Over (Over 16):'
				}],
				live: { bat: [['Arjun S', '56* (32)'], ['Karthik R', '18* (12)']], bowler: 'Ganesh P — 2.4-0-23-0', part: 'Arjun S & Karthik R — 38 (21)', lastw: 'Naveen S b Pranav M 12 (10) — 104-3 (13.2 ov)', last5: [7, 13, 8, 11, 7], win: [62, 38] },
				overs: [
					{ n: 17, bowler: 'Ganesh P', balls: ['1', '0', '2', '4'], runs: 7, live: true }, { n: 16, bowler: 'Aakash R', balls: ['1', '4', 'W', '6', '2', '0'], runs: 13 },
					{ n: 15, bowler: 'Pranav M', balls: ['0', '1', '1', '4', '0', '2'], runs: 8 }, { n: 14, bowler: 'Ranjith S', balls: ['2', '1', '0', '6', '1', '1'], runs: 11 }, { n: 13, bowler: 'Harish V', balls: ['1', '0', '4', '1', '0', '1'], runs: 7 }
				],
				comm: [['16.4', '4', 'FOUR! Arjun S drives through extra cover, races away to the rope.'], ['16.3', '2', 'Worked into the gap at midwicket, they come back for two.'], ['16.2', '0', 'Dot ball. Good length, defended back to the bowler.'],
					['16.1', '1', 'Karthik R nudges a single to square leg.'], ['15.6', '6', 'SIX! Arjun S rocks back and pulls it high over deep midwicket!'], ['15.5', 'W', 'OUT! Naveen S is bowled — the yorker crashes into the stumps.'], ['15.4', '1', 'Single taken to long-on.'], ['15.3', '4', 'FOUR! Cleared the front leg and smashed past mid-off.']]
			},
			{
				id: 'mlkw', status: 'live', a: 'ml', b: 'kw',
				label: 'Madurai Super League • Match 14', series: 'Madurai Super League 2026',
				title: 'Madurai Lions vs Kovai Warriors, Match 14 — Madurai Super League 2026',
				venue: 'Meenakshi Ground, Madurai', when: 'Today, 4:00 PM IST', sa: '165/4 (18.2 ov)', sb: '134/4 (14.3 ov)',
				note: 'Lions need 24 runs in 10 balls • CRR: 9.00', strip: 'Madurai Lions vs Kovai Warriors',
				bar: [['POINTS TABLE', 'info'], ['SCHEDULE', 'info']],
				toss: 'Kovai Warriors (elected to field)', umpires: 'P. Manikandan, L. Selvam', third: 'A. Rajkumar', referee: 'N. Venkat',
				xi: { a: ['Sathish Kumar|Batter|C', 'Ravi Chandran|All-Rounder', 'Mukil S|WK-Batter|WK', 'Dev K|Batter', 'Anbu R|All-Rounder', 'Joel P|Bowler', 'Rishi V|Bowler', 'Thanesh M|Bowler', 'Arvind L|Bowler', 'Nithin G|All-Rounder', 'Kabil D|Bowler'], b: ['Karan T|Batter|C', 'Jeeva S|WK-Batter|WK', 'Bharath N|Batter', 'Lokesh V|All-Rounder', 'Mani K|Bowler', 'Ezhil R|Bowler', 'Tarun A|Batter', 'Prem G|All-Rounder', 'Vimal S|Bowler', 'Sam J|Bowler', 'Ashok R|Bowler'] },
				innings: [{
					team: 'ML', score: '165-4', ov: '18.2', crr: '9.00', sub: 'Chasing a target of 189',
					bat: [['Sathish Kumar *', 'C', 'not out', 72, 44, 7, 3, '163.64', 'C'], ['Ravi Chandran *', '', 'not out', 18, 11, 2, 0, '163.64'], ['Dev K', '', 'c Tarun A b Lokesh V', 34, 25, 4, 1, '136.00'], ['Mukil S', 'wk', 'b Ezhil R', 20, 15, 2, 1, '133.33', 'wk'], ['Anbu R', '', 'lbw b Mani K', 12, 9, 1, 0, '133.33'], ['Joel P', '', 'run out (Prem G)', 0, 1, 0, 0, '0.00']],
					extras: 'Extras: 9 (b 2, lb 1, w 5, nb 1)', total: 'Total: 165-4 (18.2 Overs, RR: 9.00)', dnb: 'Yet to bat: Rishi V, Thanesh M, Arvind L, Nithin G, Kabil D',
					bowl: [['Mani K', '4.0', 0, 36, 1, '9.00'], ['Ezhil R', '4.0', 0, 34, 1, '8.50'], ['Lokesh V', '4.0', 0, 38, 1, '9.50'], ['Vimal S', '3.4', 0, 30, 0, '8.18'], ['Sam J', '2.4', 0, 24, 0, '9.00']], recent: ['2', '1', '4', '0', '1', '6'], recentLbl: 'Recent Over (Over 18):'
				}],
				live: { bat: [['Sathish Kumar', '72* (44)'], ['Ravi Chandran', '18* (11)']], bowler: 'Sam J — 2.4-0-24-0', part: 'Sathish Kumar & Ravi Chandran — 41 (23)', lastw: 'Joel P run out 0 (1) — 124-4 (14.5 ov)', last5: [9, 11, 8, 14, 10], win: [71, 29] },
				overs: [{ n: 19, bowler: 'Sam J', balls: ['2', '1', '4', '0'], runs: 7, live: true }, { n: 18, bowler: 'Vimal S', balls: ['2', '1', '4', '0', '1', '6'], runs: 14 }, { n: 17, bowler: 'Mani K', balls: ['1', '1', '0', '4', '1', '1'], runs: 8 }],
				comm: [['18.2', '0', 'Dot ball. Yorker length, dug out.'], ['18.1', '4', 'FOUR! Sathish Kumar flicks it fine past short fine leg.'], ['17.6', '1', 'Single to deep cover, the pair keep the board moving.'], ['17.5', '6', 'SIX! Ravi Chandran launches it straight over the bowler\'s head!']]
			},
			{
				id: 'loypres', status: 'upcoming', a: 'loy', b: 'pres',
				label: 'Chennai Inter-College Cup • Semi-Final', series: 'Chennai Inter-College Cup 2026',
				title: 'Loyola College vs Presidency College, Semi-Final — Chennai Inter-College Cup 2026',
				venue: 'Marina Grounds, Chennai', when: 'Today, 4:00 PM IST', sa: '—', sb: '—',
				note: 'Starts Today, 4:00 PM • Marina Grounds, Chennai', strip: 'Loyola vs Presidency',
				bar: [['SQUADS', 'squads'], ['REMIND ME', 'remind']],
				toss: 'To be decided', umpires: 'To be announced', third: 'To be announced', referee: 'To be announced',
				xi: { a: ['Aravind K|Batter|C', 'Joshua D|WK-Batter|WK', 'Mathew P|Batter', 'Sibi R|All-Rounder', 'Kevin A|Bowler', 'Ashwin T|Bowler', 'Rohan M|All-Rounder', 'Dinesh B|Batter', 'Felix J|Bowler', 'Nikhil S|Bowler', 'Isaac V|Bowler'], b: ['Gautham R|All-Rounder|C', 'Hemanth V|WK-Batter|WK', 'Surendar L|Batter', 'Mithun K|Batter', 'Vasanth P|Bowler', 'Arul M|All-Rounder', 'Charan T|Bowler', 'Deepak S|Batter', 'Elan G|Bowler', 'Jagan R|Bowler', 'Kamal N|Bowler'] }
			},
			{
				id: 'tcctvr', status: 'upcoming', district: true, a: 'tcc', b: 'tvr',
				label: 'Delta District League • Match 9', series: 'Delta District League 2026',
				title: 'Thanjavur CC vs Thiruvarur XI, Match 9 — Delta District League 2026',
				venue: 'Cauvery Grounds, Thanjavur', when: 'Today, 3:30 PM IST', sa: '—', sb: '—',
				note: 'Starts Today, 3:30 PM • Cauvery Grounds, Thanjavur', strip: 'Thanjavur CC vs Thiruvarur XI',
				bar: [['SQUADS', 'squads'], ['REMIND ME', 'remind']],
				toss: 'To be decided', umpires: 'To be announced', third: 'To be announced', referee: 'To be announced',
				xi: { a: ['Selvaraj P|Batter|C', 'Muthu K|WK-Batter|WK', 'Anand R|Batter', 'Bharani S|All-Rounder', 'Chandru M|Bowler', 'Dharan V|Bowler', 'Elango T|All-Rounder', 'Gopi N|Batter', 'Hari B|Bowler', 'Iniyan D|Bowler', 'Jothi L|Bowler'], b: ['Karthi A|All-Rounder|C', 'Logesh R|WK-Batter|WK', 'Madhan S|Batter', 'Nandha K|Batter', 'Oviya T|Bowler', 'Pazhani G|All-Rounder', 'Qadir M|Bowler', 'Raja V|Batter', 'Sakthi P|Bowler', 'Thiru N|Bowler', 'Udhay C|Bowler'] }
			},
			{
				id: 'kkerd', status: 'completed', district: true, a: 'kk', b: 'erd',
				label: 'Coimbatore Trophy • League Stage', series: 'Coimbatore Trophy 2026',
				title: 'Kovai Kings vs Erode XI, League Stage — Coimbatore Trophy 2026',
				venue: 'PSG Grounds, Coimbatore', when: 'Yesterday, 2:00 PM IST', sa: '178/6 (20)', sb: '152/9 (20)',
				note: 'Kovai Kings won by 26 runs', strip: 'Kovai Kings vs Erode XI',
				bar: [['SCORECARD', 'scorecard'], ['INFO', 'info']],
				toss: 'Erode XI (elected to field)', umpires: 'T. Murugan, S. Ilango', third: 'B. Karthik', referee: 'R. Mahesh',
				xi: { a: ['Vishal K|Batter|C', 'Prabhu D|WK-Batter|WK', 'Surya M|Batter', 'Akil T|All-Rounder', 'Barath S|Batter', 'Cibi R|Bowler', 'Dhilip N|Bowler', 'Eswar G|All-Rounder', 'Hariesh P|Bowler', 'Imran A|Bowler', 'Jegan V|Bowler'], b: ['Naveen A|All-Rounder|C', 'Kishore M|WK-Batter|WK', 'Lakshman B|Batter', 'Mugesh T|Batter', 'Nirmal S|Bowler', 'Oorvasi K|All-Rounder', 'Pugal R|Bowler', 'Rajesh C|Batter', 'Sibiraj V|Bowler', 'Tamilan G|Bowler', 'Umar F|Bowler'] },
				innings: [
					{ team: 'KK', score: '178-6', ov: '20.0', crr: '8.90', sub: 'Kovai Kings batted first', bat: [['Vishal K', 'C', 'c Lakshman B b Nirmal S', 64, 41, 7, 3, '156.10', 'C'], ['Prabhu D', 'wk', 'b Pugal R', 38, 27, 4, 1, '140.74', 'wk'], ['Surya M', '', 'c Mugesh T b Sibiraj V', 29, 20, 3, 1, '145.00'], ['Akil T', '', 'not out', 22, 12, 1, 2, '183.33'], ['Others', '', '3 wickets', 15, 14, 1, 0, '—']], extras: 'Extras: 10 (b 2, lb 3, w 5, nb 0)', total: 'Total: 178-6 (20 Overs, RR: 8.90)', bowl: [['Nirmal S', '4.0', 0, 34, 2, '8.50'], ['Pugal R', '4.0', 0, 31, 1, '7.75'], ['Sibiraj V', '4.0', 0, 40, 1, '10.00'], ['Oorvasi K', '4.0', 0, 36, 1, '9.00'], ['Tamilan G', '4.0', 0, 36, 1, '9.00']] },
					{ team: 'ERD', score: '152-9', ov: '20.0', crr: '7.60', sub: 'Erode XI chased 179', bat: [['Naveen A', 'C', 'c Prabhu D b Cibi R', 48, 36, 5, 2, '133.33', 'C'], ['Kishore M', 'wk', 'lbw b Dhilip N', 30, 24, 3, 1, '125.00', 'wk'], ['Lakshman B', '', 'b Hariesh P', 26, 22, 2, 1, '118.18'], ['Others', '', '6 wickets', 40, 38, 3, 1, '—']], extras: 'Extras: 8 (b 1, lb 2, w 4, nb 1)', total: 'Total: 152-9 (20 Overs, RR: 7.60)', bowl: [['Cibi R', '4.0', 0, 28, 2, '7.00'], ['Dhilip N', '4.0', 0, 30, 2, '7.50'], ['Hariesh P', '4.0', 0, 33, 2, '8.25'], ['Imran A', '4.0', 0, 29, 2, '7.25'], ['Jegan V', '4.0', 0, 29, 1, '7.25']] }
				]
			},
			{
				id: 'crns', status: 'completed', district: true, a: 'cr', b: 'ns',
				label: 'Coastal T20 Cup • Match 21', series: 'Coastal T20 Cup 2026',
				title: 'Chennai Royals vs Nilgiri Stars, Match 21 — Coastal T20 Cup 2026',
				venue: 'Marina Grounds, Chennai', when: 'Yesterday, 11:00 AM IST', sa: '168/6 (20)', sb: '154/9 (20)',
				note: 'Chennai Royals won by 14 runs', strip: 'Chennai Royals vs Nilgiri Stars',
				bar: [['SCORECARD', 'scorecard'], ['INFO', 'info']],
				toss: 'Chennai Royals (elected to bat)', umpires: 'K. Subash, D. Ramesh', third: 'G. Vinoth', referee: 'M. Anwar',
				xi: { a: ['Arvind S|Batter|C', 'Bharat K|WK-Batter|WK', 'Chella R|Batter', 'Dilip M|All-Rounder', 'Eshwar T|Bowler', 'Farook A|Bowler', 'Giri N|All-Rounder', 'Hemachandran V|Batter', 'Ilan P|Bowler', 'Jai K|Bowler', 'Kutty S|Bowler'], b: ['Lenin B|All-Rounder|C', 'Mahi R|WK-Batter|WK', 'Nandan G|Batter', 'Oli T|Batter', 'Pavan K|Bowler', 'Quasim D|All-Rounder', 'Ravi M|Bowler', 'Sanjay L|Batter', 'Tej V|Bowler', 'Uday S|Bowler', 'Vetri A|Bowler'] }
			}
		];

		var ICON = {
			pin: '<path d="M12 22s7-6.200 7-12a7 7 0 0 0-14 0c0 5.800 7 12 7 12z"/><circle cx="12" cy="10" r="2.500"/>', clock: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.500 2"/>',
			user: '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.200 3.600-6.500 8-6.500s8 2.300 8 6.500"/>', users: '<circle cx="9" cy="8.500" r="3.200"/><path d="M3 20c0-3.300 2.700-5.500 6-5.500s6 2.200 6 5.500M16.500 5.600a3 3 0 0 1 0 5.800M18 14.800c1.900.7 3 2.300 3 4.700"/>',
			bat: '<path d="M14.500 4.500l5 5-8.200 8.200a2.500 2.500 0 0 1-3.500 0l-1.400-1.400a2.500 2.500 0 0 1 0-3.500zM7.500 16.500L4 20"/><circle cx="18.500" cy="18.500" r="2"/>', bell: '<path d="M6 17h12l-1.500-2.500V10a4.500 4.500 0 0 0-9 0v4.500zM10 20h4"/>',
			list: '<path d="M9 6h11M9 12h11M9 18h11M4.500 6h.01M4.500 12h.01M4.500 18h.01"/>', info: '<circle cx="12" cy="12" r="9"/><path d="M12 11v5.500M12 7.600v.01"/>', cal: '<rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M9 3v4M15 3v4"/>',
			chev: '<path d="M9 6l6 6-6 6"/>', whistle: '<circle cx="12" cy="8" r="3.500"/><path d="M5 20c0-3.500 3-5.500 7-5.500s7 2 7 5.500M9 5l3-2 3 2"/>', flag: '<path d="M5 21V4M5 5h13l-3 4 3 4H5"/>'
		};
		function ico(n) { return '<svg class="icon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' + (ICON[n] || '') + '</svg>'; }
		function esc(s) { return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
		function find(id) { for (var i = 0; i < MATCHES_DATA.length; i++) if (MATCHES_DATA[i].id === id) return MATCHES_DATA[i]; return null; }
		function keyFor(s) { for (var k in T) if (T[k].s === s) return k; return 'tt'; }
		function crest(k) { var t = T[k]; return '<span class="lcrest' + (t.c ? ' lcrest--' + t.c : '') + '" aria-hidden="true">' + esc(t.s) + '</span>'; }
		function sq(list) { return list.map(function (s) { var p = s.split('|'); return { n: p[0], r: p[1] || '', f: p[2] || '' }; }); }
		function flagHtml(f) { return f ? '<span class="flag">' + esc(f) + '</span>' : ''; }
		function chipHtml(c) { var k = c === '4' ? ' bchip--4' : c === '6' ? ' bchip--6' : c === 'W' ? ' bchip--w' : ''; return '<span class="bchip' + k + '">' + esc(c) + '</span>'; }
		var STATUS_TAG = { live: '<span class="tag-live"><i></i>LIVE</span>', upcoming: '<span class="tag-up">UPCOMING</span>', completed: '<span class="tag-done">COMPLETED</span>' };

		/* ---------- Hub ---------- */
		var grid = hubView.querySelector('[data-hub-grid]');
		var hubEmpty = hubView.querySelector('[data-hub-empty]');
		var reminders = {};

		function cardHtml(m) {
			var noteCls = m.status === 'completed' ? 'done' : (m.status === 'live' ? 'live' : 'up');
			var bar = m.bar.map(function (b) {
				if (b[1] === 'remind') return '<button type="button" data-remind="' + m.id + '" aria-pressed="false">' + ico('bell') + '<span>REMIND ME</span></button>';
				var icon = b[0].indexOf('SQUAD') > -1 ? 'users' : b[0].indexOf('SCHEDULE') > -1 ? 'cal' : b[0].indexOf('INFO') > -1 ? 'info' : 'list';
				return '<a href="#match-' + m.id + '-' + b[1] + '">' + ico(icon) + esc(b[0]) + '</a>';
			}).join('<i>•</i>');
			return '<article class="lc" data-id="' + m.id + '" data-status="' + m.status + '" data-district="' + (m.district ? '1' : '0') + '" data-search="' + esc((m.label + ' ' + m.series + ' ' + m.venue + ' ' + T[m.a].n + ' ' + T[m.b].n).toLowerCase()) + '">' +
				'<a class="lc__link" href="#match-' + m.id + '"><div class="lc__head"><span>' + esc(m.label) + '</span>' + STATUS_TAG[m.status] + '</div>' +
				'<div class="lc__body"><div class="lc__team">' + crest(m.a) + '<b>' + esc(T[m.a].n) + '</b><span>' + esc(m.sa) + '</span></div>' +
				'<div class="lc__team">' + crest(m.b) + '<b>' + esc(T[m.b].n) + '</b><span>' + esc(m.sb) + '</span></div>' +
				'<p class="lc__note lc__note--' + noteCls + '">' + esc(m.note) + '</p></div></a>' +
				'<div class="lc__bar">' + bar + '</div></article>';
		}
		grid.innerHTML = MATCHES_DATA.map(cardHtml).join('');
		var cards = Array.prototype.slice.call(grid.querySelectorAll('.lc'));

		['live', 'upcoming', 'completed'].forEach(function (s) {
			var n = MATCHES_DATA.filter(function (m) { return m.status === s; }).length;
			var el = document.querySelector('[data-count="' + s + '"]');
			if (el) el.textContent = (s === 'live' ? 'LIVE Now' : s === 'upcoming' ? 'Upcoming' : 'Completed') + ' (' + n + ')';
		});

		var st = { f: 'live', q: '' }, first = true;
		function ok(c) {
			var f = st.f;
			var okF = f === 'district' ? c.getAttribute('data-district') === '1' : c.getAttribute('data-status') === f;
			return okF && (!st.q || c.getAttribute('data-search').indexOf(st.q) > -1);
		}
		function show(c) { if (!c.hidden && !c.classList.contains('is-out')) return; clearTimeout(c._t); c.hidden = false; void c.offsetWidth; c.classList.remove('is-out'); }
		function hide(c) { if (c.hidden) return; clearTimeout(c._t); if (first || reduce) { c.hidden = true; return; } c.classList.add('is-out'); c._t = setTimeout(function () { c.hidden = true; }, 300); }
		function applyHub() { var any = false; cards.forEach(function (c) { if (ok(c)) { any = true; show(c); } else hide(c); }); hubEmpty.hidden = any; }
		var pills = Array.prototype.slice.call(hubView.querySelectorAll('.ls-pill'));
		pills.forEach(function (p) {
			p.addEventListener('click', function () {
				pills.forEach(function (x) { x.classList.remove('is-active'); x.setAttribute('aria-pressed', 'false'); });
				p.classList.add('is-active'); p.setAttribute('aria-pressed', 'true');
				st.f = p.getAttribute('data-filter'); applyHub();
			});
		});
		var hubSearch = hubView.querySelector('[data-ls-search]');
		hubSearch.addEventListener('input', function () { st.q = hubSearch.value.trim().toLowerCase(); applyHub(); });
		applyHub(); first = false;

		grid.addEventListener('click', function (e) {
			var b = e.target.closest('[data-remind]');
			if (!b) return;
			var id = b.getAttribute('data-remind');
			reminders[id] = !reminders[id];
			b.classList.toggle('is-on', reminders[id]);
			b.setAttribute('aria-pressed', reminders[id] ? 'true' : 'false');
			b.querySelector('span').textContent = reminders[id] ? 'REMINDER SET' : 'REMIND ME';
		});

		/* ---------- Detail ---------- */
		var root = detailView.querySelector('[data-md-root]');
		var strip = detailView.querySelector('[data-md-strip]');
		var TABS = [['info', 'Info'], ['live', 'Live'], ['scorecard', 'Scorecard'], ['squads', 'Squads'], ['overs', 'Overs'], ['commentary', 'Commentary']];
		var cur = null, curTab = 'scorecard';

		function empty(t, msg) { return '<div class="md-card"><div class="md-empty"><b>' + esc(t) + '</b>' + esc(msg) + '</div></div>'; }

		function battingTable(inn) {
			var rows = inn.bat.map(function (r) {
				var badge = r[8] === 'C' ? '<span class="rbadge">C ★</span>' : r[8] === 'wk' ? '<span class="rbadge rbadge--wk">wk</span>' : '';
				return '<tr><td>' + esc(r[0]) + badge + '<span class="dis">' + esc(r[2]) + '</span></td><td><b>' + r[3] + '</b></td><td>' + r[4] + '</td><td>' + r[5] + '</td><td>' + r[6] + '</td><td>' + esc(r[7]) + '</td></tr>';
			}).join('');
			return '<div class="md-scroll"><table class="md-table"><thead><tr><th>Batter</th><th>R</th><th>B</th><th>4s</th><th>6s</th><th>SR</th></tr></thead><tbody>' + rows + '</tbody></table></div>';
		}
		function bowlingTable(inn) {
			var rows = inn.bowl.map(function (r) { return '<tr><td>' + esc(r[0]) + '</td><td>' + r[1] + '</td><td>' + r[2] + '</td><td>' + r[3] + '</td><td><b>' + r[4] + '</b></td><td>' + r[5] + '</td></tr>'; }).join('');
			return '<div class="md-scroll"><table class="md-table"><thead><tr><th>Bowler</th><th>O</th><th>M</th><th>R</th><th>W</th><th>ECO</th></tr></thead><tbody>' + rows + '</tbody></table></div>';
		}
		function tabScorecard(m) {
			if (!m.innings) return empty('Scorecard not available yet', m.status === 'upcoming' ? 'The match hasn’t started. The scorecard will appear here once play begins.' : 'The detailed scorecard for this match will be added soon.');
			return m.innings.map(function (inn, i) {
				var live = m.status === 'live' && i === m.innings.length - 1;
				return '<div class="md-card"><div class="md-banner">' + crest(keyFor(inn.team)) + '<div><h3>' + esc(inn.team) + ' ' + esc(inn.score) + ' (' + esc(inn.ov) + ' ov)</h3><p>CRR: ' + esc(inn.crr) + ' | ' + esc(inn.sub) + '</p></div>' + (live ? STATUS_TAG.live : '<span class="tag-done">DONE</span>') + '</div>' +
					battingTable(inn) + '<div class="md-line">' + esc(inn.extras) + '</div><div class="md-line md-line--total">' + esc(inn.total) + '</div>' + (inn.dnb ? '<div class="md-line">' + esc(inn.dnb) + '</div>' : '') +
					bowlingTable(inn) + (inn.recent ? '<div class="md-overs"><span>' + esc(inn.recentLbl) + '</span>' + inn.recent.map(chipHtml).join('') + '</div>' : '') + '</div>';
			}).join('');
		}
		function tabLive(m) {
			if (m.status !== 'live' || !m.live) return empty(m.status === 'upcoming' ? 'Match not started' : 'Match completed', m.status === 'upcoming' ? 'Live updates will appear here from the first ball.' : 'Live updates are only available while a match is in progress. Check the Scorecard tab.');
			var L = m.live, a = T[m.a], b = T[m.b];
			return '<div class="md-card md-pad"><h4>Now at the crease</h4><div class="pair">' + L.bat.map(function (x) { return '<div class="pair__p"><span>Batter</span><strong>' + esc(x[0]) + '</strong> <em>' + esc(x[1]) + '</em></div>'; }).join('') + '</div>' +
				'<div class="kv"><div><span>Bowler</span>' + esc(L.bowler) + '</div><div><span>Partnership</span>' + esc(L.part) + '</div><div><span>Last wicket</span>' + esc(L.lastw) + '</div><div><span>Last 5 overs</span><b>' + L.last5.join(' • ') + '</b> = ' + L.last5.reduce(function (x, y) { return x + y; }, 0) + ' runs</div></div>' +
				'<div class="winbar"><div class="winbar__lbl"><span>' + esc(a.n) + ' ' + L.win[0] + '%</span><span>' + esc(b.n) + ' ' + L.win[1] + '%</span></div><div class="winbar__bar"><i style="width:' + L.win[0] + '%"></i><i style="width:' + L.win[1] + '%"></i></div></div></div>';
		}
		function tabOvers(m) {
			if (!m.overs) return empty('Over-by-over not available', 'Over summaries appear here for matches with ball-by-ball scoring.');
			return '<div class="md-card">' + m.overs.map(function (o) { return '<div class="ov-row"><div class="ov-row__n"><b>Over ' + o.n + '</b><span>' + (o.live ? 'In progress' : 'Completed') + '</span></div><div class="ov-row__b"><span style="width:100%;font-size:.85rem;color:#6b7a95">' + esc(o.bowler) + '</span>' + o.balls.map(chipHtml).join('') + '</div><div class="ov-row__r">' + o.runs + ' runs</div></div>'; }).join('') + '</div>';
		}
		function tabComm(m) {
			if (!m.comm) return empty('Commentary not available', 'Ball-by-ball commentary appears here once the match is live.');
			return '<div class="md-card">' + m.comm.map(function (c) { var k = c[1] === '4' ? '4' : c[1] === '6' ? '6' : c[1] === 'W' ? 'w' : ''; return '<div class="cm"><span class="cm__ov">' + esc(c[0]) + '</span><span class="cm__ev' + (k ? ' cm__ev--' + k : '') + '">' + esc(c[1]) + '</span><p>' + esc(c[2]) + '</p></div>'; }).join('') + '</div>';
		}
		function tabSquads(m) {
			function col(k, list) { return '<div><h5>' + esc(T[k].n) + '</h5>' + list.map(function (p) { return '<div class="sq-row"><span class="avatar-s">' + ico('user') + '</span>' + esc(p.n) + (p.f ? ' ' + flagHtml(p.f === 'C' ? '(C)' : '(WK)') : '') + '<em>' + esc(p.r) + '</em></div>'; }).join('') + '</div>'; }
			return '<div class="md-card"><h4>Playing XI</h4><div class="sq2">' + col(m.a, sq(m.xi.a)) + col(m.b, sq(m.xi.b)) + '</div></div>';
		}
		function tabInfo(m) {
			var rows = [['Match', T[m.a].n + ' vs ' + T[m.b].n], ['Series', m.series], ['Date & Time', m.when], ['Toss', m.toss], ['Venue', m.venue], ['Umpires', m.umpires], ['3rd Umpire', m.third], ['Referee', m.referee]];
			var html = '<div class="md-card md-pad"><h4>Match info</h4><div class="kv" style="margin-top:0">' + rows.map(function (r) { return '<div><span>' + esc(r[0]) + '</span>' + esc(r[1]) + '</div>'; }).join('') + '</div></div>';
			if (m.bench) {
				html += '<div class="md-card md-pad"><h4>Full squads</h4>' + ['a', 'b'].map(function (s) { var k = m[s]; return '<div class="md-list" style="padding:0 0 14px"><b>' + esc(T[k].n) + '</b><p><b>Playing XI:</b> ' + esc(sq(m.xi[s]).map(function (p) { return p.n; }).join(', ')) + '</p><p><b>Bench:</b> ' + esc(m.bench[s].join(', ')) + '</p><p><b>Support staff:</b> ' + esc(m.staff[s]) + '</p></div>'; }).join('') + '</div>';
			} else {
				html += '<div class="md-card md-pad"><h4>Full squads</h4><p style="margin:0;color:#46536f">The Playing XI is listed in the Squads tab. Bench and support staff will be added closer to the match.</p></div>';
			}
			return html;
		}
		var TAB_FN = { info: tabInfo, live: tabLive, scorecard: tabScorecard, squads: tabSquads, overs: tabOvers, commentary: tabComm };

		function sidebar(m) {
			var A = sq(m.xi.a).slice(0, 6), B = sq(m.xi.b).slice(0, 6), chips = '';
			for (var i = 0; i < 6; i++) {
				[A[i], B[i]].forEach(function (p) { chips += '<span class="xi-chip"><span class="avatar-s">' + ico('user') + '</span>' + esc(p.n) + (p.f ? flagHtml(p.f === 'C' ? 'C' : 'WK') : '') + '</span>'; });
			}
			var rows = [['bat', 'Toss', m.toss], ['pin', 'Venue', m.venue], ['whistle', 'Umpires', m.umpires], ['user', '3rd Umpire', m.third], ['flag', 'Referee', m.referee]];
			return '<aside class="md-side"><section class="md-side__card"><h4>Match Info &amp; Officials</h4><ul class="md-side__rows">' + rows.map(function (r) { return '<li>' + ico(r[0]) + '<div><span>' + r[1] + ':</span> ' + esc(r[2]) + '</div></li>'; }).join('') + '</ul></section>' +
				'<section class="md-side__card"><h4>Playing XI / Squads</h4><div class="xi-grid">' + chips + '</div><button type="button" class="xi-more" data-goto="squads">View full squads ' + ico('chev') + '</button></section></aside>';
		}

		function renderTab() {
			var panel = root.querySelector('[data-md-panel]');
			panel.innerHTML = TAB_FN[curTab](cur);
			panel.classList.remove('md-panel'); void panel.offsetWidth; panel.classList.add('md-panel');
			root.querySelectorAll('.md-tab').forEach(function (t) {
				var on = t.getAttribute('data-tab') === curTab;
				t.classList.toggle('is-active', on); t.setAttribute('aria-selected', on ? 'true' : 'false');
			});
		}
		function setTab(t) {
			curTab = t; renderTab();
			if (history.replaceState) history.replaceState(null, '', '#match-' + cur.id + '-' + t);
		}
		function renderDetail(m, tab) {
			cur = m;
			curTab = TAB_FN[tab] ? tab : (m.status === 'upcoming' ? 'info' : 'scorecard');
			strip.innerHTML = MATCHES_DATA.map(function (x) {
				return '<a class="sw-chip' + (x.id === m.id ? ' is-active' : '') + '" href="#match-' + x.id + '">' + crest(x.a) + '<b>' + esc(T[x.a].s) + ' vs ' + esc(T[x.b].s) + '</b><em>• ' + esc(x.status === 'live' ? x.strip : x.status === 'upcoming' ? 'Upcoming' : 'Completed') + '</em></a>';
			}).join('');
			root.innerHTML = '<div class="md-head"><div class="container md-head__in"><button type="button" class="md-back" data-back>' + ico('chev') + 'Back to All Matches</button>' +
				'<h1 class="md-title">' + esc(m.title) + '</h1><p class="md-meta"><span>' + ico('pin') + 'Venue: ' + esc(m.venue) + '</span><span>' + ico('clock') + esc(m.when) + '</span></p>' +
				'<div class="md-tabs" role="tablist" aria-label="Match sections">' + TABS.map(function (t) { return '<button type="button" role="tab" class="md-tab" data-tab="' + t[0] + '">' + t[1] + '</button>'; }).join('') + '</div></div></div>' +
				'<div class="md-body"><div class="container md-grid"><div data-md-panel></div>' + sidebar(m) + '</div></div>';
			renderTab();
			var act = strip.querySelector('.is-active');
			if (act) strip.scrollLeft = Math.max(0, act.offsetLeft - 20);
		}

		root.addEventListener('click', function (e) {
			if (e.target.closest('[data-back]')) { goHub(); return; }
			var t = e.target.closest('.md-tab'); if (t) { setTab(t.getAttribute('data-tab')); return; }
			var g = e.target.closest('[data-goto]'); if (g) { setTab(g.getAttribute('data-goto')); window.scrollTo({ top: root.getBoundingClientRect().top + window.pageYOffset - 90, behavior: reduce ? 'auto' : 'smooth' }); }
		});
		detailView.querySelectorAll('[data-strip]').forEach(function (b) {
			b.addEventListener('click', function () { strip.scrollBy({ left: 320 * parseInt(b.getAttribute('data-strip'), 10), behavior: 'smooth' }); });
		});

		function goHub() {
			if (history.pushState) history.pushState(null, '', location.pathname + location.search);
			route(); window.scrollTo(0, 0);
		}
		function route() {
			var m = /^#match-([a-z0-9]+?)(?:-(info|live|scorecard|squads|overs|commentary))?$/.exec(location.hash);
			var match = m && find(m[1]);
			if (match) {
				hubView.hidden = true; detailView.hidden = false;
				renderDetail(match, m[2]);
				document.title = T[match.a].n + ' vs ' + T[match.b].n + ' | CricPlayer';
				window.scrollTo(0, 0);
			} else {
				detailView.hidden = true; hubView.hidden = false;
			}
		}
		window.addEventListener('hashchange', route);
		route();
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
