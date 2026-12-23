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
		<header class="section__head">
			<span class="eyebrow">Who It’s For</span>
			<h2>One platform for every level of cricket</h2>
			<p>Whether you play, coach, umpire or run a tournament — CricPlayer fits your ground.</p>
		</header>
		<div class="cards cards--4">
			<article class="card">
				<div class="card__icon">🏏</div>
				<h3>Players &amp; Officials</h3>
				<p>Career stats, achievements and a shareable profile. Umpires and scorers get their own verified records.</p>
			</article>
			<article class="card">
				<div class="card__icon">🛡️</div>
				<h3>Clubs</h3>
				<p>Manage rosters, collect fees, and handle U18 guardian consent — all in one place.</p>
			</article>
			<article class="card">
				<div class="card__icon">🏫</div>
				<h3>Schools</h3>
				<p>Run inter-house and inter-school fixtures and spot young talent early.</p>
			</article>
			<article class="card">
				<div class="card__icon">🎓</div>
				<h3>Colleges</h3>
				<p>Organise inter-college tournaments with team lists, scorecards and rankings.</p>
			</article>
		</div>
	</div>
</section>

<!-- 3. CORE MODULES (TABS) -->
<section class="section section--alt" id="modules">
	<div class="container">
		<header class="section__head">
			<span class="eyebrow">Core Modules</span>
			<h2>Everything you need, in one app</h2>
		</header>

		<div class="tabs" data-tabs>
			<div class="tabs__nav" role="tablist" aria-label="Core modules">
				<button class="tab is-active" role="tab" id="tab-1" aria-controls="panel-1" aria-selected="true">Batting &amp; Bowling Stats</button>
				<button class="tab" role="tab" id="tab-2" aria-controls="panel-2" aria-selected="false" tabindex="-1">Live Scoring</button>
				<button class="tab" role="tab" id="tab-3" aria-controls="panel-3" aria-selected="false" tabindex="-1">Umpire Module</button>
				<button class="tab" role="tab" id="tab-4" aria-controls="panel-4" aria-selected="false" tabindex="-1">Club Teams &amp; Rosters</button>
				<button class="tab" role="tab" id="tab-5" aria-controls="panel-5" aria-selected="false" tabindex="-1">Tournaments</button>
			</div>

			<div class="tabs__panels">
				<div class="panel is-active" role="tabpanel" id="panel-1" aria-labelledby="tab-1">
					<div class="panel__text">
						<h3>Batting &amp; Bowling Stats</h3>
						<p>Every ball you play updates your career automatically — averages, strike rate, economy, milestones and form trends.</p>
						<ul class="ticks"><li>Auto-calculated career &amp; season stats</li><li>Wagon wheel &amp; form graphs</li><li>Verified by official scorers</li></ul>
					</div>
					<div class="panel__demo">
						<table class="mini-table">
							<thead><tr><th>Format</th><th>Inns</th><th>Runs</th><th>Avg</th><th>SR</th></tr></thead>
							<tbody>
								<tr><td>T20</td><td>180</td><td>2,810</td><td>24.2</td><td>141.3</td></tr>
								<tr><td>ODI</td><td>120</td><td>1,936</td><td>21.5</td><td>128.0</td></tr>
							</tbody>
						</table>
					</div>
				</div>

				<div class="panel" role="tabpanel" id="panel-2" aria-labelledby="tab-2" hidden>
					<div class="panel__text">
						<h3>Live Scoring <span class="tag tag--green">Offline Ready</span></h3>
						<p>Score ball-by-ball with no signal. Data is stored on the device and syncs the moment you're back online.</p>
						<ul class="ticks"><li>Works with zero connectivity</li><li>Auto-sync &amp; conflict-safe</li><li>Public live scorecard link</li></ul>
					</div>
					<div class="panel__demo">
						<div class="scoreboard">
							<div class="scoreboard__row"><b>Chennai Strikers</b><span>142/4 <small>(16.2)</small></span></div>
							<div class="scoreboard__row"><b>Madurai Kings</b><span>Yet to bat</span></div>
							<div class="balls"><i>1</i><i>4</i><i>0</i><i class="w">W</i><i>6</i><i>2</i></div>
						</div>
					</div>
				</div>

				<div class="panel" role="tabpanel" id="panel-3" aria-labelledby="tab-3" hidden>
					<div class="panel__text">
						<h3>Umpire Module</h3>
						<p>Dedicated tools for umpires — match assignments, decisions log, reports and a verified officiating record.</p>
						<ul class="ticks"><li>Match assignments &amp; availability</li><li>Digital match reports</li><li>Officiating history profile</li></ul>
					</div>
					<div class="panel__demo">
						<div class="list-demo">
							<div><b>Umpire R. Kumar</b><span class="tag tag--green">Level 2</span></div>
							<div>Matches officiated <b>128</b></div>
							<div>Next: District League · Sat 7:00 AM</div>
						</div>
					</div>
				</div>

				<div class="panel" role="tabpanel" id="panel-4" aria-labelledby="tab-4" hidden>
					<div class="panel__text">
						<h3>Club Teams &amp; Rosters</h3>
						<p>Create teams, invite players, track fees and capture guardian consent for under-18 players.</p>
						<ul class="ticks"><li>Roster &amp; squad selection</li><li>U18 guardian consent</li><li>Fee tracking &amp; reminders</li></ul>
					</div>
					<div class="panel__demo">
						<div class="list-demo">
							<div><b>Salem Warriors CC</b><span class="tag">24 players</span></div>
							<div>U18 consent <b>22 / 24</b></div>
							<div>Fees collected <b>₹ 48,000</b></div>
						</div>
					</div>
				</div>

				<div class="panel" role="tabpanel" id="panel-5" aria-labelledby="tab-5" hidden>
					<div class="panel__text">
						<h3>Tournament Management</h3>
						<p>Create leagues and knockouts, auto-generate fixtures, publish points tables and leaderboards.</p>
						<ul class="ticks"><li>Fixtures &amp; groups in minutes</li><li>Live points table</li><li>Orange cap &amp; purple cap boards</li></ul>
					</div>
					<div class="panel__demo">
						<table class="mini-table">
							<thead><tr><th>Team</th><th>P</th><th>W</th><th>Pts</th></tr></thead>
							<tbody>
								<tr><td>Chennai Strikers</td><td>6</td><td>5</td><td>10</td></tr>
								<tr><td>Madurai Kings</td><td>6</td><td>4</td><td>8</td></tr>
								<tr><td>Salem Warriors</td><td>6</td><td>3</td><td>6</td></tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 4. PUBLIC DISCOVERY -->
<section class="section" id="discover">
	<div class="container">
		<header class="section__head">
			<span class="eyebrow">Public Discovery</span>
			<h2>Find any player, anywhere</h2>
			<p>Anyone can search — no login required. Scouts, coaches and fans find talent by name, place or institution.</p>
		</header>

		<div class="search-demo">
			<form class="search-demo__bar" onsubmit="return false;" role="search" aria-label="Player search preview">
				<input type="text" placeholder="Search player name…" aria-label="Player name" value="Arjun">
				<button type="button" class="btn btn--accent">Search</button>
			</form>
			<div class="chips" role="group" aria-label="Search by">
				<button type="button" class="chip is-active">Name</button>
				<button type="button" class="chip">District</button>
				<button type="button" class="chip">Village</button>
				<button type="button" class="chip">School</button>
				<button type="button" class="chip">College</button>
			</div>

			<div class="results">
				<div class="result">
					<div class="avatar avatar--sm">AS</div>
					<div class="result__info"><b>Arjun S</b> <span class="badge-verified">✔</span><small>Batter · Coimbatore · 4,746 runs</small></div>
					<a href="<?php echo $signup; ?>" class="link">View →</a>
				</div>
				<div class="result">
					<div class="avatar avatar--sm avatar--b">AK</div>
					<div class="result__info"><b>Arjun Kumar</b><small>All-rounder · Madurai · 89 wickets</small></div>
					<a href="<?php echo $signup; ?>" class="link">View →</a>
				</div>
				<div class="result">
					<div class="avatar avatar--sm avatar--c">AR</div>
					<div class="result__info"><b>Arjun R</b> <span class="badge-verified">✔</span><small>Bowler · Salem · Govt. Arts College</small></div>
					<a href="<?php echo $signup; ?>" class="link">View →</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 5. CTA BANNER -->
<section class="cta" id="join">
	<div class="container cta__inner">
		<h2>Ready to build your cricket profile?</h2>
		<p>Join players, clubs, schools and colleges already on CricPlayer. It takes under two minutes.</p>
		<a class="btn btn--accent btn--lg" href="<?php echo $signup; ?>">Create Free Profile</a>
	</div>
</section>

<?php
get_footer();
