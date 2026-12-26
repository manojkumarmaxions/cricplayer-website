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
	<div class="hero__orbs" aria-hidden="true"><span></span><span></span></div>

	<div class="container hero__slider">
		<div class="hero__slides">

			<div class="hero__slide is-active" role="group" aria-roledescription="slide" aria-label="1 of 3">
				<div class="hero__copy">
					<span class="hero-eyebrow reveal" style="--d:0s"><?php echo cricplayer_icon( 'bolt' ); // phpcs:ignore ?>India’s #1 Grassroots Cricket Network</span>
					<h1 class="reveal" style="--d:.08s">Every Local Ground.<br>Every <span class="text-orange">Big Dream.</span></h1>
					<p class="hero__sub reveal" style="--d:.12s">The premium sports-tech platform for Tamil Nadu’s village, school, college, and club cricketers. Score matches live offline, manage elite tournaments, and build your verified professional cricket profile.</p>
					<div class="hero__cta reveal" style="--d:.24s">
						<a class="btn btn--accent btn--lg" href="<?php echo $app; ?>"><?php echo cricplayer_icon( 'apple' ); // phpcs:ignore ?>Download CricPlayer <span class="arr-down" aria-hidden="true">↓</span></a>
						<a class="btn btn--glass-out btn--lg" href="#modules">Explore Features <span class="arr-down" aria-hidden="true">↓</span></a>
					</div>
					<p class="hero-trust reveal" style="--d:.36s"><span class="star">★</span> 4.8 App Rating <i>•</i> 50K+ Verified Players <i>•</i> 100% Free</p>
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
		<div class="container"><ul class="strip__list strip__list--line">
			<li><?php echo cricplayer_icon( 'wifioff' ); // phpcs:ignore ?><span>Offline Live Scoring <b>|</b> <em>Auto-Sync</em></span></li>
			<li><?php echo cricplayer_icon( 'user' ); // phpcs:ignore ?><span>Player Profiles <b>|</b> <em>Lifetime Career Stats</em></span></li>
			<li><?php echo cricplayer_icon( 'trophy' ); // phpcs:ignore ?><span>Tournament Brackets <b>|</b> <em>Points Tables</em></span></li>
		</ul></div>
	</div>
</section>

<!-- 2. BY THE NUMBERS -->
<section class="band band--navy numbers" id="numbers">
	<div class="container">
		<header class="section__head sr">
			<span class="eyebrow">CricPlayer by the Numbers</span>
			<h2>Empowering Grassroots Cricket Across India.</h2>
		</header>
		<div class="kpi-grid" data-stagger>
			<div class="kpi sr"><strong data-countup="50000" data-suffix="+">50,000+</strong><span>Verified Players (growing live)</span></div>
			<div class="kpi sr"><strong data-countup="2400" data-suffix="+">2,400+</strong><span>Local Tournaments Hosted</span></div>
			<div class="kpi sr"><strong data-countup="12000" data-suffix="+">12,000+</strong><span>Matches Scored Offline</span></div>
			<div class="kpi sr"><strong>100% Free</strong><span>Zero Platform Fees</span></div>
		</div>
	</div>
</section>

<!-- 3. ECOSYSTEM -->
<section class="section" id="audience">
	<div class="container">
		<header class="section__head sr">
			<span class="eyebrow">Built for the Entire Cricket Ecosystem</span>
			<h2>One Unified Platform for Everyone on the Ground.</h2>
		</header>
		<div class="stake-grid" data-stagger>
			<article class="stake-card sr">
				<div class="stake-card__icon"><?php echo cricplayer_icon( 'bat' ); // phpcs:ignore ?></div>
				<h3>Players</h3>
				<p>Lifetime career stats, verified digital profile, MVP tracking, and match history.</p>
			</article>
			<article class="stake-card sr">
				<div class="stake-card__icon"><?php echo cricplayer_icon( 'clipboard' ); // phpcs:ignore ?></div>
				<h3>Scorers</h3>
				<p>Pro ball-by-ball scoring, works 100% offline, auto-syncs instantly when online.</p>
			</article>
			<article class="stake-card sr">
				<div class="stake-card__icon"><?php echo cricplayer_icon( 'users' ); // phpcs:ignore ?></div>
				<h3>Teams &amp; Clubs</h3>
				<p>Squad rosters, player jersey numbers, match fees, and historical team stats.</p>
			</article>
			<article class="stake-card sr">
				<div class="stake-card__icon"><?php echo cricplayer_icon( 'trophy' ); // phpcs:ignore ?></div>
				<h3>Organizers</h3>
				<p>Auto-generated fixtures, points tables, net run rate, and public league pages.</p>
			</article>
		</div>
	</div>
</section>

<!-- 4. LIVE CAPABILITIES -->
<section class="band band--navy cap" id="modules">
	<div class="container">
		<header class="section__head sr">
			<span class="eyebrow">Powerful Live Capabilities</span>
			<h2>From Dusty Pitches to Digital Broadcasts.</h2>
		</header>

		<div class="mod-tabs mod-tabs--dark sr" data-modtabs role="group" aria-label="Preview a capability">
			<span class="mod-tabs__ind" aria-hidden="true"></span>
			<button type="button" class="mod-tab is-active" data-focus="live" aria-pressed="true">Live Scoring</button>
			<button type="button" class="mod-tab" data-focus="profiles" aria-pressed="false">Player Profiles</button>
			<button type="button" class="mod-tab" data-focus="tournaments" aria-pressed="false">Tournaments &amp; Brackets</button>
			<button type="button" class="mod-tab" data-focus="team" aria-pressed="false">Team Manager</button>
		</div>

		<div class="showcase showcase--bare" data-showcase data-focus="live" data-stagger>
			<!-- Phone: live scorecard -->
			<article class="pv-card pv-card--phone sr" data-card="live">
				<div class="phone">
					<div class="phone__notch" aria-hidden="true"></div>
					<div class="phone__screen">
						<div class="phone__status" aria-hidden="true"><span>9:41</span><span>5G ▮▮▮</span></div>
						<div class="phone__live">
							<span class="tag-live"><i></i>LIVE</span>
							<div class="ph-team"><span class="crest crest--b">SS</span><b>Salem Spartans</b><strong>142/3</strong></div>
							<p class="ph-sub">Salem opt to bowl <span>(16.4 ov)</span></p>
							<div class="ph-team"><span class="crest">TT</span><b>Trichy Titans</b></div>
							<div class="balls-row"><span class="ball">1</span><span class="ball ball--four">4</span><span class="ball ball--w">6</span><span class="ball ball--six">6</span><span class="ball">2</span><span class="ball">0</span></div>
						</div>
						<div class="phone__row">Mobile Live Scorecard <?php echo cricplayer_icon( 'chevron' ); // phpcs:ignore ?></div>
						<div class="phone__row phone__row--dim">Synced offline • Auto-sync on</div>
					</div>
				</div>
			</article>

			<!-- Player profile -->
			<article class="pv-card sr" data-card="profiles team">
				<div class="pf-center">
					<div class="pf-avatar pf-avatar--lg">AS<span class="tick"><?php echo cricplayer_icon( 'check' ); // phpcs:ignore ?></span></div>
					<h3>Arjun S</h3>
					<p>Chennai Strikers</p>
					<span class="pf-role">Batter</span>
				</div>
				<div class="stat4 stat4--line">
					<div><strong>350</strong><span>Matches</span></div>
					<div><strong>4,746</strong><span>Runs</span></div>
					<div><strong>39.55</strong><span>Avg</span></div>
					<div><strong>135.8</strong><span>SR</span></div>
				</div>
				<div class="fi-row"><span>Form Index</span><b>88%</b></div>
				<div class="fi-bar"><span style="--fill:88%"></span></div>
			</article>

			<!-- Bracket + points -->
			<article class="pv-card pv-card--stack sr" data-card="tournaments team">
				<div class="mini-box">
					<h4>Live Tournament Bracket</h4>
					<div class="br">
						<div class="br__col"><span>Salem Spartans</span><span>Madurai Lions</span><span>Trichy Titans</span><span>Kovai Kings</span></div>
						<div class="br__col br__col--2"><span>Salem Spartans</span><span class="is-win">Trichy Titans</span></div>
						<div class="br__col br__col--3"><span class="is-win">Trichy Titans</span></div>
					</div>
				</div>
				<div class="mini-box">
					<h4>Automatic Points Table</h4>
					<table class="pts pts--sm">
						<thead><tr><th>Team</th><th>M</th><th>W</th><th>NRR</th><th>Pts</th></tr></thead>
						<tbody>
							<tr><td>Salem Spartans</td><td>6</td><td>5</td><td>+0.81</td><td>10</td></tr>
							<tr><td>Madurai Lions</td><td>6</td><td>4</td><td>+0.46</td><td>8</td></tr>
							<tr><td>Trichy Titans</td><td>6</td><td>3</td><td>-0.12</td><td>6</td></tr>
						</tbody>
					</table>
				</div>
			</article>
		</div>
	</div>
</section>

<!-- 5. DISCOVER & CONNECT -->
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

<!-- 6. FINAL CTA -->
<section class="cta-section" id="join">
	<div class="container">
		<div class="cta-card sr">
			<svg class="cta-waves" viewBox="0 0 1200 360" preserveAspectRatio="none" aria-hidden="true"><g fill="none" stroke="#FD6E00" stroke-opacity=".5" stroke-width="1"><path d="M0 250C150 180 250 330 420 240"/><path d="M0 270C150 200 250 350 420 260"/><path d="M0 290C150 220 250 370 420 280"/><path d="M780 40C900 120 1020 -20 1200 80"/><path d="M780 60C900 140 1020 0 1200 100"/><path d="M780 80C900 160 1020 20 1200 120"/></g></svg>
			<h2>Ready to Take Your Cricket Club Digital?</h2>
			<p>Download the app or register your tournament in under 2 minutes.</p>
			<div class="cta-actions">
				<a class="btn btn--accent btn--lg" href="<?php echo $signup; ?>">Create Free Profile <span aria-hidden="true">→</span></a>
				<a class="btn btn--glass-out btn--lg" href="<?php echo $app; ?>">Download App</a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
