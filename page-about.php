<?php
/**
 * Template Name: About Us
 * Applies automatically to the page with slug "about".
 *
 * @package CricPlayer
 */
get_header();

$signup = esc_url( cricplayer_signup_url() );
$app    = esc_url( cricplayer_app_url() );
?>

<!-- 1. HERO -->
<section class="about-hero">
	<div class="about-hero__photo" aria-hidden="true" style="background-image:url(<?php echo esc_url( cricplayer_img( 'hero-bg-1.jpg' ) ); ?>)"></div>
	<div class="container about-hero__inner">
		<span class="eyebrow-pill reveal" style="--d:0s"><i></i>About CricPlayer</span>
		<h1 class="reveal" style="--d:.1s">Built for the Love of<br><span class="text-orange">Local Cricket.</span></h1>
		<p class="reveal" style="--d:.2s">A Maxions Technologies product empowering village, school, college, and club cricket across Tamil Nadu &amp; India.</p>
		<div class="about-hero__cta reveal" style="--d:.3s">
			<a class="btn btn--accent btn--lg" href="<?php echo $app; ?>">Download CricPlayer <span class="store-icons" aria-hidden="true"><?php echo cricplayer_icon( 'apple' ); // phpcs:ignore ?><?php echo cricplayer_icon( 'play' ); // phpcs:ignore ?></span></a>
			<a class="link-ghost" href="<?php echo esc_url( home_url( '/#modules' ) ); ?>">Explore Features <span aria-hidden="true">↓</span></a>
		</div>
	</div>
</section>

<!-- 2. OUR STORY & MISSION -->
<section class="section" id="mission">
	<div class="container">
		<header class="section__head sr">
			<span class="eyebrow">Our Mission</span>
			<h2>Empowering Every Grassroots Cricketer.</h2>
		</header>

		<div class="about-split">
			<figure class="about-photo sr">
				<img src="<?php echo esc_url( cricplayer_img( 'hero-bg-2.jpg' ) ); ?>" alt="Local cricketers playing at a village ground in Tamil Nadu" width="1920" height="1080" loading="lazy" decoding="async">
				<figcaption class="loc-badge"><?php echo cricplayer_icon( 'pin' ); // phpcs:ignore ?>Trichy, Tamil Nadu</figcaption>
			</figure>

			<div class="about-copy sr" style="--sd:.12s">
				<h3>Every Local Player Deserves a Pro Profile.</h3>
				<p>Born in Tiruchirappalli, CricPlayer was created to solve a fundamental problem: millions of talented grassroots cricketers across India play every single day, yet their achievements go unrecorded. We believe that whether you play on a dusty village field, a school ground, or a district league, your hard work and statistics deserve to be celebrated and verified.</p>
				<ul class="feat-rows">
					<li><span class="feat-ico"><?php echo cricplayer_icon( 'trophy' ); // phpcs:ignore ?></span><div><strong>Born to Elevate Talent</strong><span>Putting local players on the digital map with searchable, verified profiles.</span></div></li>
					<li><span class="feat-ico"><?php echo cricplayer_icon( 'wifioff' ); // phpcs:ignore ?></span><div><strong>True Offline-First Tech</strong><span>Scoring matches seamlessly even on rural grounds without internet.</span></div></li>
				</ul>
			</div>
		</div>
	</div>
</section>

<!-- 3. CORE VALUES -->
<section class="section section--slate" id="values">
	<div class="container">
		<header class="section__head sr">
			<span class="eyebrow">Core Values</span>
			<h2>Why Local Teams Choose CricPlayer.</h2>
		</header>
		<div class="stake-grid" data-stagger>
			<article class="stake-card sr">
				<div class="stake-card__icon"><?php echo cricplayer_icon( 'wifioff' ); // phpcs:ignore ?></div>
				<h3>Offline-First Scoring</h3>
				<p>Score ball-by-ball without network; auto-syncs instantly when reconnected.</p>
			</article>
			<article class="stake-card sr">
				<div class="stake-card__icon"><?php echo cricplayer_icon( 'shieldcheck' ); // phpcs:ignore ?></div>
				<h3>Verified Player Profiles</h3>
				<p>Lifetime stats, matches played, runs, wickets, and performance charts for every player.</p>
			</article>
			<article class="stake-card sr">
				<div class="stake-card__icon"><?php echo cricplayer_icon( 'users' ); // phpcs:ignore ?></div>
				<h3>Built for Grassroots</h3>
				<p>Tailored for village tournaments, school squads, district leagues, and club rosters.</p>
			</article>
			<article class="stake-card sr">
				<div class="stake-card__icon"><?php echo cricplayer_icon( 'star' ); // phpcs:ignore ?></div>
				<h3>100% Free for Players</h3>
				<p>We believe stats shouldn't be behind a paywall. Player profiles and basic scoring are always free.</p>
			</article>
		</div>
	</div>
</section>

<!-- 4. IMPACT STRIP -->
<section class="impact" aria-label="CricPlayer impact">
	<div class="container impact__grid" data-stagger>
		<div class="impact__item sr"><strong>50,000+ Local Cricketers</strong><span>Verified Profiles Across TN</span></div>
		<div class="impact__item sr"><strong>100% Free Profiles</strong><span>Always Accessible</span></div>
		<div class="impact__item sr"><strong>Offline Ready Scoring</strong><span>No Internet Required</span></div>
		<div class="impact__item sr"><strong>All TN &amp; India</strong><span>District &amp; Village Coverage</span></div>
	</div>
</section>

<!-- 5. CTA BANNER -->
<section class="about-cta">
	<div class="container">
		<div class="cta-card sr">
			<svg class="cta-waves" viewBox="0 0 1200 360" preserveAspectRatio="none" aria-hidden="true"><g fill="none" stroke="#FD6E00" stroke-opacity=".5" stroke-width="1"><path d="M0 250C150 180 250 330 420 240"/><path d="M0 270C150 200 250 350 420 260"/><path d="M0 290C150 220 250 370 420 280"/><path d="M780 40C900 120 1020 -20 1200 80"/><path d="M780 60C900 140 1020 0 1200 100"/><path d="M780 80C900 160 1020 20 1200 120"/></g></svg>
			<h2>Ready to Take Your Club Digital?</h2>
			<p>Create your free player profile or register your local tournament in under 2 minutes.</p>
			<div class="cta-actions">
				<a class="btn btn--accent btn--lg" href="<?php echo $signup; ?>">Create Free Profile <span aria-hidden="true">→</span></a>
				<a class="btn btn--glass-out btn--lg" href="<?php echo $app; ?>">Download App</a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
