<?php
/**
 * Front page / landing template.
 *
 * @package CricPlayer
 */
get_header();

$signup = esc_url( cricplayer_signup_url() );
?>

<!-- 1. HERO CAROUSEL (cinematic) -->
<?php
$tour       = esc_url( home_url( '/create-tournaments/' ) );
$app        = esc_url( cricplayer_app_url() );
$photos = array();
foreach ( array( 1, 2, 3 ) as $n ) {
	$file = file_exists( get_template_directory() . "/assets/images/hero-bg-{$n}.jpg" ) ? "hero-bg-{$n}.jpg" : ( file_exists( get_template_directory() . '/assets/images/hero-bg-1.jpg' ) ? 'hero-bg-1.jpg' : '' );
	$photos[] = $file ? ' style="background-image:url(' . esc_url( cricplayer_img( $file ) ) . ')"' : '';
}
?>
<section class="hero" id="top" data-hero aria-roledescription="carousel" aria-label="CricPlayer highlights">
	<?php foreach ( $photos as $i => $style ) : // phpcs:ignore ?>
		<div class="hero__photo<?php echo 0 === $i ? ' is-active' : ''; ?>" aria-hidden="true"<?php echo $style; // phpcs:ignore ?>></div>
	<?php endforeach; ?>

	<div class="container hero__slider">
		<div class="hero__slides">

			<div class="hero__slide is-active" role="group" aria-roledescription="slide" aria-label="1 of 3">
				<div class="hero__copy">
					<h1 class="reveal" style="--d:0s">Every Local Ground.<br>Every <span class="text-orange">Big Dream.</span></h1>
					<p class="hero__sub reveal" style="--d:.12s">Built for Tamil Nadu’s village, school, college, and club players—score live offline and build a verified pro profile.</p>
					<div class="hero__cta reveal" style="--d:.24s">
						<a class="btn btn--accent btn--lg" href="<?php echo $app; ?>">Download CricPlayer <span class="store-icons" aria-hidden="true"><svg viewBox="0 0 24 24" width="17" height="17"><path fill="currentColor" d="M16.4 12.6c0-2.300 1.900-3.400 2-3.500-1.100-1.600-2.800-1.800-3.400-1.800-1.400-.1-2.800.9-3.500.9-.7 0-1.800-.8-3-.8-1.500 0-3 .9-3.800 2.300-1.600 2.800-.4 7 1.200 9.200.8 1.100 1.700 2.300 2.900 2.300 1.200 0 1.600-.7 3-.7s1.800.7 3 .7c1.300 0 2.100-1.100 2.800-2.200.9-1.300 1.300-2.500 1.300-2.600-.1 0-2.500-1-2.500-3.800zM14.200 5.800c.6-.8 1.100-1.800.9-2.800-.9 0-2 .6-2.600 1.400-.6.700-1.100 1.700-.9 2.700 1 .1 2-.5 2.600-1.300z"/></svg><svg viewBox="0 0 24 24" width="16" height="16"><path fill="currentColor" d="M4 3.400v17.200c0 .4.400.6.800.4l15-8.600c.3-.2.300-.6 0-.8l-15-8.600c-.4-.2-.8 0-.8.400z"/></svg></span></a>
						<a class="link-ghost" href="#modules">Explore Features <span aria-hidden="true">↓</span></a>
					</div>
				</div>
			</div>

			<div class="hero__slide" role="group" aria-roledescription="slide" aria-label="2 of 3" aria-hidden="true">
				<div class="hero__copy">
					<h1 class="reveal" style="--d:0s">Score Every Ball.<br>Even <span class="text-orange">Without Network.</span></h1>
					<p class="hero__sub reveal" style="--d:.12s">Live ball-by-ball scoring for local tournaments that auto-syncs the moment you reconnect.</p>
					<div class="hero__cta reveal" style="--d:.24s">
						<a class="btn btn--accent btn--lg" href="<?php echo $signup; ?>" tabindex="-1">Start Live Scoring <span aria-hidden="true">→</span></a>
						<a class="link-ghost" href="#modules" tabindex="-1">See How It Works</a>
					</div>
				</div>
			</div>

			<div class="hero__slide" role="group" aria-roledescription="slide" aria-label="3 of 3" aria-hidden="true">
				<div class="hero__copy">
					<h1 class="reveal" style="--d:0s">Run Local Leagues<br><span class="text-orange">Like a Pro.</span></h1>
					<p class="hero__sub reveal" style="--d:.12s">Manage team rosters, jersey numbers, U18 consent, fees, and public points tables effortlessly.</p>
					<div class="hero__cta reveal" style="--d:.24s">
						<a class="btn btn--accent btn--lg" href="<?php echo $tour; ?>" tabindex="-1">Create Tournament <span aria-hidden="true">→</span></a>
						<a class="link-ghost" href="#modules" tabindex="-1">View Features</a>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="hero__controls" role="tablist" aria-label="Choose slide">
		<button type="button" class="dot is-active" role="tab" aria-selected="true" aria-label="Slide 1: Every local ground"><i></i></button>
		<button type="button" class="dot" role="tab" aria-selected="false" aria-label="Slide 2: Offline live scoring"><i></i></button>
		<button type="button" class="dot" role="tab" aria-selected="false" aria-label="Slide 3: Tournaments and clubs"><i></i></button>
	</div>

	<div class="hero__strip">
		<div class="container"><ul class="strip__list">
			<li><span class="strip__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20"><path d="M2 9a15 15 0 0 1 20 0M5.5 12.5a10 10 0 0 1 13 0M9 16a5 5 0 0 1 6 0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="19" r="1.4" fill="currentColor"/></svg></span><div><strong>Offline Ready</strong><span>Live Scoring</span></div></li>
			<li><span class="strip__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20"><circle cx="12" cy="8" r="4" fill="none" stroke="currentColor" stroke-width="2"/><path d="M4 21c0-4.5 3.6-7 8-7s8 2.500 8 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></span><div><strong>100% Free</strong><span>Player Profiles</span></div></li>
			<li><span class="strip__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20"><path d="M12 22s7-6.200 7-12a7 7 0 0 0-14 0c0 5.800 7 12 7 12z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><circle cx="12" cy="10" r="2.500" fill="currentColor"/></svg></span><div><strong>All TN &amp; India</strong><span>Public Discovery</span></div></li>
		</ul></div>
	</div>
</section>

<!-- 2. WHO IT'S FOR -->
<section class="section" id="audience">
	<div class="container">
		<header class="section__head sr">
			<span class="eyebrow">Who It’s For</span>
			<h2>Built for Every Stakeholder in Grassroots Cricket.</h2>
		</header>
		<div class="stake-grid" data-stagger>
			<article class="stake-card sr">
				<div class="stake-card__icon"><?php echo cricplayer_icon( 'bat' ); // phpcs:ignore ?></div>
				<h3>Players</h3>
				<p>Build your verified digital profile, track career stats, and share your performance history.</p>
			</article>
			<article class="stake-card sr">
				<div class="stake-card__icon"><?php echo cricplayer_icon( 'timer' ); // phpcs:ignore ?></div>
				<h3>Scorers</h3>
				<p>Professional ball-by-ball scoring, works 100% offline with instant auto-sync.</p>
			</article>
			<article class="stake-card sr">
				<div class="stake-card__icon"><?php echo cricplayer_icon( 'users' ); // phpcs:ignore ?></div>
				<h3>Teams &amp; Clubs</h3>
				<p>Manage squad rosters, jersey numbers, match fees, and track team performance.</p>
			</article>
			<article class="stake-card sr">
				<div class="stake-card__icon"><?php echo cricplayer_icon( 'clipboard' ); // phpcs:ignore ?></div>
				<h3>Organizers</h3>
				<p>Run tournaments, generate automatic brackets, points tables, and share public schedules.</p>
			</article>
		</div>
	</div>
</section>

<!-- 3. POWERFUL MODULES -->
<section class="section section--slate" id="modules">
	<div class="container">
		<header class="section__head sr">
			<span class="eyebrow">Powerful Modules</span>
			<h2>Everything You Need to Run Local Cricket.</h2>
		</header>

		<div class="mod-tabs sr" data-modtabs role="group" aria-label="Preview a module">
			<span class="mod-tabs__ind" aria-hidden="true"></span>
			<button type="button" class="mod-tab is-active" data-focus="live" aria-pressed="true">Live Scoring</button>
			<button type="button" class="mod-tab" data-focus="profiles" aria-pressed="false">Player Profiles</button>
			<button type="button" class="mod-tab" data-focus="tournaments" aria-pressed="false">Tournaments</button>
			<button type="button" class="mod-tab" data-focus="team" aria-pressed="false">Team Management</button>
		</div>

		<div class="showcase" data-showcase data-focus="live" data-stagger>
			<!-- Live scorecard -->
			<article class="pv-card sr" data-card="live">
				<div class="pv-head"><span class="live-tag"><i></i>LIVE</span><span class="sync-chip"><?php echo cricplayer_icon( 'wifi' ); // phpcs:ignore ?>Synced Offline</span></div>
				<div class="team-line"><span class="crest">SS</span>Salem Spartans <span class="score-big">142/3<small>(16.4 ov)</small></span></div>
				<div class="team-line"><span class="crest crest--b">TT</span>Trichy Titans</div>
				<div class="pv-sub">Batsmen</div>
				<div class="bat-line"><span>Arjun S</span><span>56* <small>(32)</small></span></div>
				<div class="bat-line"><span>Karthik R</span><span>18* <small>(12)</small></span></div>
				<div class="pv-sub">Recent Balls</div>
				<div class="balls-row"><span class="ball">1</span><span class="ball ball--four">4</span><span class="ball ball--w">W</span><span class="ball ball--six">6</span><span class="ball ball--six">2</span><span class="ball">0</span></div>
			</article>

			<!-- Player profile -->
			<article class="pv-card sr" data-card="profiles team">
				<div class="pf-top">
					<div class="pf-avatar">AS<span class="tick"><?php echo cricplayer_icon( 'check' ); // phpcs:ignore ?></span></div>
					<div>
						<div class="pf-name">Arjun S <span class="chip-verified"><?php echo cricplayer_icon( 'check' ); // phpcs:ignore ?>Verified</span></div>
						<p class="pf-meta">Batter • Right-hand bat</p>
						<p class="pf-meta"><span class="crest">CS</span>Chennai Strikers XI</p>
					</div>
				</div>
				<div class="stat4">
					<div><strong>350</strong><span>Matches</span></div>
					<div><strong>4,746</strong><span>Runs</span></div>
					<div><strong>39.55</strong><span>Avg</span></div>
					<div><strong>135.83</strong><span>SR</span></div>
				</div>
				<div class="fi-row"><span>Form Index</span><b>88%</b></div>
				<div class="fi-bar"><span style="--fill:88%"></span></div>
			</article>

			<!-- Points table -->
			<article class="pv-card sr" data-card="tournaments team">
				<h3 class="pv-title">Tournament Points Table</h3>
				<table class="pts">
					<thead><tr><th>Team</th><th>M</th><th>W</th><th>L</th><th>NRR</th><th>Pts</th></tr></thead>
					<tbody>
						<tr><td>1<span class="crest">CS</span></td><td>6</td><td>5</td><td>1</td><td>+0.812</td><td>10</td></tr>
						<tr><td>2<span class="crest crest--b">MK</span></td><td>6</td><td>4</td><td>2</td><td>+0.456</td><td>8</td></tr>
						<tr><td>3<span class="crest crest--g">SS</span></td><td>6</td><td>3</td><td>3</td><td>-0.120</td><td>6</td></tr>
						<tr><td>4<span class="crest crest--p">TT</span></td><td>6</td><td>2</td><td>4</td><td>-0.338</td><td>4</td></tr>
					</tbody>
				</table>
			</article>
		</div>
	</div>
</section>

<!-- 4. DISCOVER & CONNECT -->
<section class="section" id="discover">
	<div class="container">
		<header class="section__head sr">
			<span class="eyebrow">Discover &amp; Connect</span>
			<h2>Explore Tamil Nadu's Grassroots Talent.</h2>
		</header>

		<form class="search-bar sr" role="search" onsubmit="return false;">
			<?php echo cricplayer_icon( 'search' ); // phpcs:ignore ?>
			<input type="search" placeholder="Search players, teams, or tournaments in Tamil Nadu..." aria-label="Search players, teams, or tournaments">
		</form>
		<div class="city-pills sr" role="group" aria-label="Quick city filter">
			<button type="button" class="city-pill">Chennai</button>
			<button type="button" class="city-pill">Madurai</button>
			<button type="button" class="city-pill">Coimbatore</button>
			<button type="button" class="city-pill">Trichy</button>
		</div>

		<div class="disc-grid" data-stagger>
			<a class="disc-card sr" href="<?php echo $signup; ?>">
				<span class="disc-card__img">VK<span class="tick"><?php echo cricplayer_icon( 'check' ); // phpcs:ignore ?></span></span>
				<div><h3>Vignesh K</h3><p>All-rounder • Madurai CC</p><p>124 wickets • 2,110 runs</p></div>
			</a>
			<a class="disc-card sr" href="<?php echo $signup; ?>">
				<span class="disc-card__img disc-card__img--sq" style="color:#0875E8">TT</span>
				<div><h3>Trichy Tigers vs Salem Kings - Final</h3><p>Tigers won by 14 runs</p></div>
			</a>
			<a class="disc-card sr" href="<?php echo $signup; ?>">
				<span class="disc-card__img disc-card__img--gold"><?php echo cricplayer_icon( 'trophy' ); // phpcs:ignore ?></span>
				<div><h3>Coimbatore District Trophy</h3><p>16 Teams • Ongoing</p></div>
			</a>
		</div>
	</div>
</section>

<!-- 5. FINAL CTA -->
<section class="cta-section" id="join">
	<div class="container">
		<div class="cta-card sr">
			<svg class="cta-waves" viewBox="0 0 1200 360" preserveAspectRatio="none" aria-hidden="true"><g fill="none" stroke="#FD6E00" stroke-opacity=".5" stroke-width="1"><path d="M0 250C150 180 250 330 420 240"/><path d="M0 270C150 200 250 350 420 260"/><path d="M0 290C150 220 250 370 420 280"/><path d="M780 40C900 120 1020 -20 1200 80"/><path d="M780 60C900 140 1020 0 1200 100"/><path d="M780 80C900 160 1020 20 1200 120"/></g></svg>
			<h2>Bring Your Local Cricket Online.</h2>
			<p>Create your free player profile or register your club in less than 2 minutes.</p>
			<div class="cta-actions">
				<a class="btn btn--accent btn--lg" href="<?php echo $signup; ?>">Create Free Profile <span aria-hidden="true">→</span></a>
				<a class="store-badge" href="<?php echo $app; ?>" aria-label="Download on the App Store"><?php echo cricplayer_icon( 'apple' ); // phpcs:ignore ?></a>
				<a class="store-badge" href="<?php echo $app; ?>" aria-label="Get it on Google Play"><?php echo cricplayer_icon( 'play' ); // phpcs:ignore ?></a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
