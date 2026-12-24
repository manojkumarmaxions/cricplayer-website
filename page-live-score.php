<?php
/**
 * Template Name: Live Score Match Center
 * Applies automatically to the page with slug "live-score".
 * Match data lives in assets/js/main.js (MATCHES_DATA) until a live feed is connected.
 *
 * @package CricPlayer
 */
get_header();
?>

<!-- View 1: Live Score Hub -->
<div data-view="hub">
	<section class="contact-hero ls-hero lh-hero">
		<div class="contact-hero__bg lh-hero__bg" aria-hidden="true"></div>
		<div class="container contact-hero__inner lh-hero__inner">
			<span class="eyebrow-pill eyebrow-pill--solid reveal" style="--d:0s"><i></i>Live Match Center</span>
			<h1 class="reveal" style="--d:.1s">Live Ball-by-Ball <span class="text-orange">Local Cricket.</span></h1>
			<p class="reveal" style="--d:.2s">Follow grassroots, district, club, and school matches across Tamil Nadu &amp; India — updated live even offline.</p>
			<div class="ls-toolbar lh-toolbar reveal" style="--d:.3s">
				<label class="ls-search"><?php echo cricplayer_icon( 'search' ); // phpcs:ignore ?><input type="search" data-ls-search placeholder="Search tournaments, teams, or venues (e.g. Trichy, Madurai)..." aria-label="Search matches"></label>
				<div class="ls-pills" role="group" aria-label="Filter matches">
					<button type="button" class="ls-pill ls-pill--live is-active" data-filter="live" aria-pressed="true"><i></i><span data-count="live">LIVE Now (2)</span></button>
					<button type="button" class="ls-pill" data-filter="upcoming" aria-pressed="false"><span data-count="upcoming">Upcoming (2)</span></button>
					<button type="button" class="ls-pill" data-filter="completed" aria-pressed="false"><span data-count="completed">Completed (2)</span></button>
					<button type="button" class="ls-pill" data-filter="district" aria-pressed="false">District Leagues</button>
				</div>
			</div>
		</div>
	</section>

	<section class="lh-main">
		<div class="container">
			<div class="lh-grid" data-hub-grid></div>
			<p class="ls-empty" data-hub-empty hidden>No matches found. Try a different filter or search term.</p>
			<noscript><p class="ls-empty">Please enable JavaScript to see live matches.</p></noscript>
		</div>
	</section>
</div>

<!-- View 2: Match detail & scorecard (rendered by main.js) -->
<div data-view="detail" hidden>
	<div class="md-top">
		<div class="container md-switch">
			<div class="md-switch__strip" data-md-strip></div>
			<div class="md-switch__arrows">
				<button type="button" data-strip="-1" aria-label="Previous matches"><?php echo cricplayer_icon( 'chevron' ); // phpcs:ignore ?></button>
				<button type="button" data-strip="1" aria-label="Next matches"><?php echo cricplayer_icon( 'chevron' ); // phpcs:ignore ?></button>
			</div>
		</div>
	</div>
	<div data-md-root></div>
</div>

<?php
get_footer();
