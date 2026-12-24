<?php
/**
 * Template Name: Live Score Match Center
 * Applies automatically to the page with slug "live-score".
 *
 * @package CricPlayer
 */
get_header();
?>

<!-- Hero -->
<section class="contact-hero ls-hero">
	<div class="contact-hero__bg" aria-hidden="true"></div>
	<div class="container contact-hero__inner ls-hero__inner">
		<span class="eyebrow-pill eyebrow-pill--solid reveal" style="--d:0s"><i></i>Live Match Center</span>
		<h1 class="reveal" style="--d:.1s">Live Ball-by-Ball <span class="text-orange">Local Cricket.</span></h1>
		<p class="reveal" style="--d:.2s">Follow grassroots, district, club, and school matches across Tamil Nadu &amp; India — updated ball-by-ball, even offline.</p>
		<div class="ls-toolbar reveal" style="--d:.3s">
			<label class="ls-search"><?php echo cricplayer_icon( 'search' ); // phpcs:ignore ?><input type="search" data-ls-search placeholder="Search tournaments, teams, or venues (e.g. Trichy, Madurai)..." aria-label="Search matches"></label>
			<div class="ls-pills" role="group" aria-label="Filter matches">
				<button type="button" class="ls-pill ls-pill--live is-active" data-filter="live" aria-pressed="true"><i></i>LIVE Now (4)</button>
				<button type="button" class="ls-pill" data-filter="upcoming" aria-pressed="false">Upcoming (12)</button>
				<button type="button" class="ls-pill" data-filter="finished" aria-pressed="false">Finished</button>
				<button type="button" class="ls-pill" data-filter="tournaments" aria-pressed="false">Tournaments</button>
				<button type="button" class="ls-pill" data-filter="district" aria-pressed="false">District Matches</button>
			</div>
		</div>
	</div>
</section>

<!-- Match center -->
<section class="ls-main" data-ls>
	<div class="container ls-grid">

		<!-- Left: featured match + points -->
		<div class="ls-col">
			<article class="m-card ls-feature" data-status="live" data-cat="district tournaments" data-search="tiruchirappalli district trophy t20 salem spartans trichy titans trichy arjun karthik vignesh">
				<h3>Tiruchirappalli District Trophy (T20)</h3>
				<div class="feat-box">
					<p class="feat-box__vs"><span class="live-dot"></span>Salem Spartans vs Trichy Titans</p>
					<div class="feat-box__score"><span class="crest">TT</span><div><strong>Trichy Titans 142/3 <small>(16.4 ov)</small></strong><span>Target 178</span></div></div>
					<ul class="perf-lines">
						<li><span>Arjun S</span><b>56* <small>(32)</small></b></li>
						<li><span>Karthik R</span><b>18* <small>(12)</small></b></li>
						<li><span>Vignesh K</span><b>1/24 <small>(3.2 ov)</small></b></li>
					</ul>
					<span class="synced-badge"><?php echo cricplayer_icon( 'check' ); // phpcs:ignore ?>Synced Offline</span>
				</div>
				<table class="mini-pts">
					<thead><tr><th>#</th><th>Team</th><th>M</th><th>W</th><th>Pts</th></tr></thead>
					<tbody>
						<tr><td>1</td><td>Salem Spartans</td><td>6</td><td>5</td><td>10</td></tr>
						<tr><td>2</td><td>Thiruvarur XI</td><td>6</td><td>4</td><td>8</td></tr>
						<tr><td>3</td><td>Coimbatore Royals</td><td>6</td><td>3</td><td>6</td></tr>
						<tr><td>4</td><td>Trichy Titans</td><td>5</td><td>3</td><td>6</td></tr>
					</tbody>
				</table>
			</article>
		</div>

		<!-- Center: live match cards -->
		<div class="ls-col ls-col--center">
			<article class="m-card ls-match" data-status="live" data-cat="tournaments" data-search="madurai super league madurai lions kovai warriors sathish kumar ravi chandran madurai kovai">
				<div class="ls-match__tag"><span class="live-chip"><i></i>LIVE</span><span>Madurai Super League</span></div>
				<h3><span class="crest crest--g">ML</span>Madurai Lions 165/4 <small>(18.2 ov)</small> vs Kovai Warriors</h3>
				<p class="ls-match__meta">Lions batting <i>•</i> RR: 9.00 <i>•</i> Required: 24 runs in 10 balls</p>
				<div class="hl-chips"><span><b>Sathish Kumar</b>72* (44)</span><span><b>Ravi Chandran</b>2/28</span></div>
				<div class="ls-actions"><a class="ls-btn" href="#">View Full Scorecard <span aria-hidden="true">→</span></a><a class="ls-btn" href="#">Ball-by-Ball Commentary</a></div>
			</article>

			<article class="m-card ls-match" data-status="live" data-cat="tournaments" data-search="chennai inter-college cup loyola college presidency college marina grounds chennai">
				<div class="ls-match__tag"><span class="live-chip"><i></i>LIVE</span><span>Chennai Inter-College Cup</span></div>
				<h3><span class="crest">LC</span>Loyola College 118/8 <small>(20 ov)</small> vs Presidency College 42/1 <small>(6.2 ov)</small></h3>
				<p class="ls-match__meta">Presidency needs 77 runs to win <i>•</i> Target 119</p>
				<p class="venue-live"><span class="live-dot"></span>Live from Marina Grounds</p>
			</article>

			<article class="m-card ls-match" data-status="upcoming" data-cat="district" data-search="thanjavur cc thiruvarur xi cauvery grounds thanjavur">
				<div class="ls-match__tag"><span class="up-chip">UPCOMING</span><span>Delta District League</span></div>
				<h3><span class="crest crest--b">TC</span>Thanjavur CC vs Thiruvarur XI</h3>
				<p class="ls-match__meta">Today, 3:30 PM <i>•</i> Cauvery Grounds, Thanjavur</p>
				<div class="ls-actions"><a class="ls-btn" href="#"><?php echo cricplayer_icon( 'bell' ); // phpcs:ignore ?>Notify Me</a></div>
			</article>

			<article class="m-card ls-match" data-status="finished" data-cat="district tournaments" data-search="finished chennai royals nilgiri stars coastal t20 chennai nilgiri">
				<div class="ls-match__tag"><span class="fin-chip">FINISHED</span><span>Coastal T20 Cup</span></div>
				<h3><span class="crest crest--p">CR</span>Chennai Royals 168/6 <small>(20 ov)</small> beat Nilgiri Stars 154/9</h3>
				<p class="ls-match__meta">Chennai Royals won by 14 runs <i>•</i> Player of the Match: Arjun S</p>
				<div class="ls-actions"><a class="ls-btn" href="#">View Full Scorecard <span aria-hidden="true">→</span></a></div>
			</article>

			<p class="ls-empty" data-ls-empty hidden>No matches found. Try a different filter or search term.</p>
		</div>

		<!-- Right: performers & upcoming -->
		<div class="ls-col">
			<section class="side-card">
				<h3>Top Live Performers</h3>
				<ul class="top-list">
					<li><span class="ava">AS</span><div><strong>Arjun S</strong><small>Trichy Titans</small></div><b>56* <small>(32)</small></b></li>
					<li><span class="ava ava--b">SK</span><div><strong>Sathish Kumar</strong><small>Madurai Lions</small></div><b>72 <small>(44)</small></b></li>
					<li><span class="ava ava--g">VK</span><div><strong>Vignesh K</strong><small>Vigniri Star</small></div><b>3/18 <small>(4 ov)</small></b></li>
				</ul>
			</section>
			<section class="side-card">
				<h3>Upcoming Today <small>(Starts in 1h)</small></h3>
				<ul class="up-list">
					<li><strong>Thanjavur CC vs Thiruvarur XI</strong><span>3:30 PM <i>•</i> Cauvery Grounds</span></li>
					<li><strong>Coimbatore Royals vs Nilgiri Stars</strong><span>4:00 PM <i>•</i> PSG Grounds</span></li>
				</ul>
				<button type="button" class="notify-btn" data-notify><?php echo cricplayer_icon( 'bell' ); // phpcs:ignore ?><span>Notify Me</span></button>
			</section>
		</div>
	</div>

	<div class="container"><p class="ls-status"><b>4</b> Live Matches <i>•</i> <b>12</b> Today <i>•</i> Real-time Sync <?php echo cricplayer_icon( 'bolt' ); // phpcs:ignore ?></p></div>
</section>

<?php
get_footer();
