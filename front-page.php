<?php
/**
 * Front page / landing template.
 *
 * @package CricPlayer
 */
get_header();

$signup = esc_url( cricplayer_signup_url() );
$hero_img = get_template_directory() . '/assets/images/hero-bg.jpg';
?>

<!-- 1. HERO -->
<section class="hero" id="top"<?php echo file_exists( $hero_img ) ? ' style="background-image:linear-gradient(135deg,rgba(0,27,75,.92),rgba(8,117,232,.85)),url(' . esc_url( cricplayer_img( 'hero-bg.jpg' ) ) . ');background-size:cover"' : ''; ?>>
	<div class="container hero__grid">
		<div class="hero__copy">
			<span class="pill">🏏 Play • Score • Manage</span>
			<h1>Every Local Player Deserves a <span class="grad-text">Pro Profile.</span></h1>
			<p class="hero__sub">Build a verified cricket profile, score live matches even <strong>offline</strong>, and get discovered across <strong>Tamil Nadu &amp; India</strong> — from village grounds to district leagues.</p>
			<div class="hero__cta">
				<a class="btn btn--accent btn--lg" href="<?php echo $signup; ?>">Create Free Profile</a>
				<a class="btn btn--outline btn--lg" href="#modules">Explore Modules</a>
			</div>
			<ul class="hero__points">
				<li>✔ Works offline</li>
				<li>✔ Verified stats</li>
				<li>✔ Free for players</li>
			</ul>
		</div>

		<div class="hero__visual" aria-label="Sample player profile card">
			<div class="player-card">
				<div class="player-card__top">
					<div class="avatar" aria-hidden="true">AS</div>
					<div>
						<h3>Arjun S <span class="badge-verified" title="Verified">✔ Verified</span></h3>
						<p>Batter • Right-hand bat</p>
					</div>
				</div>
				<div class="stat-grid">
					<div class="stat"><strong>350</strong><span>Matches</span></div>
					<div class="stat"><strong>4,746</strong><span>Runs</span></div>
					<div class="stat"><strong>135.83</strong><span>Strike Rate</span></div>
				</div>
				<div class="bar"><span style="width:78%"></span></div>
				<p class="player-card__foot">Form index <b>78%</b> · Last 10 innings</p>
			</div>
			<div class="float-chip float-chip--live"><i></i> Live • Offline Ready</div>
		</div>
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
