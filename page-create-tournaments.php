<?php
/**
 * Template Name: Create Tournaments
 * Applies automatically to the page with slug "create-tournaments".
 *
 * @package CricPlayer
 */
get_header();
?>

<!-- Hero -->
<section class="contact-hero ct-hero">
	<div class="contact-hero__bg ct-hero__arcs" aria-hidden="true"></div>
	<div class="container contact-hero__inner ct-hero__inner">
		<span class="eyebrow-pill reveal" style="--d:0s"><i></i>Tournament Organizer</span>
		<h1 class="reveal" style="--d:.1s">Run Your Cricket Tournament <span class="text-orange">Like a Pro.</span></h1>
		<p class="reveal" style="--d:.2s">From village cups to school &amp; corporate leagues — automate fixtures, points tables, team rosters, and live scoring in minutes.</p>
		<div class="ct-hero__cta reveal" style="--d:.3s">
			<a class="btn btn--accent btn--lg" href="#setup">Create New Tournament <span aria-hidden="true">→</span></a>
			<a class="btn btn--glass-out btn--lg" href="https://youtube.com/" target="_blank" rel="noopener"><?php echo cricplayer_icon( 'play' ); // phpcs:ignore ?>Watch Tutorial Video</a>
		</div>
	</div>
</section>

<section class="ct-main">
	<div class="container ct-grid">

		<!-- Setup card -->
		<div class="setup-card sr" id="setup">
			<h2>Tournament Registration &amp; Setup</h2>
			<ol class="stepper" data-stepper>
				<li class="is-active"><button type="button" data-step="1">1. Basic Details</button></li>
				<li><button type="button" data-step="2" disabled>2. Teams &amp; Pools</button></li>
				<li><button type="button" data-step="3" disabled>3. Fixtures &amp; Schedule</button></li>
				<li><button type="button" data-step="4" disabled>4. Rules &amp; Live Scoring</button></li>
			</ol>

			<form class="setup-form" data-setup-form novalidate>
				<div class="form-grid">
					<div class="field">
						<label for="t_name">Tournament Name</label>
						<div class="field__box"><input type="text" id="t_name" name="t_name" placeholder="e.g., Trichy Premier League 2026" required></div>
						<p class="field__err" aria-live="polite"></p>
					</div>
					<div class="field">
						<label for="t_city">Location / City</label>
						<div class="field__box"><input type="text" id="t_city" name="t_city" value="Tiruchirappalli, Tamil Nadu" required></div>
						<p class="field__err" aria-live="polite"></p>
					</div>
					<div class="field">
						<label for="t_type">Tournament Type</label>
						<div class="field__box field__box--select"><select id="t_type" name="t_type"><option>Knockout</option><option>League</option><option selected>League + Knockout</option></select><?php echo cricplayer_icon( 'chevdown' ); // phpcs:ignore ?></div>
					</div>
					<div class="field">
						<label id="ball_lbl">Ball Type</label>
						<div class="pill-select" role="radiogroup" aria-labelledby="ball_lbl">
							<label><input type="radio" name="t_ball" value="Leather" checked><span>Leather</span></label>
							<label><input type="radio" name="t_ball" value="Tennis"><span>Tennis</span></label>
							<label><input type="radio" name="t_ball" value="Matting"><span>Matting</span></label>
						</div>
					</div>
					<div class="field">
						<label for="t_teams">Team Count</label>
						<div class="field__box field__box--select"><select id="t_teams" name="t_teams"><option>8 Teams</option><option>12 Teams</option><option selected>16 Teams</option><option>24 Teams</option><option>32 Teams</option></select><?php echo cricplayer_icon( 'chevdown' ); // phpcs:ignore ?></div>
					</div>
					<div class="field">
						<label for="t_date">Start Date</label>
						<div class="field__box"><input type="date" id="t_date" name="t_date"></div>
					</div>
				</div>

				<fieldset class="adv-opts">
					<legend>Advanced Options</legend>
					<label class="chk"><input type="checkbox" checked><span class="chk__box"><?php echo cricplayer_icon( 'check' ); // phpcs:ignore ?></span>Automatic Points Table Generation</label>
					<label class="chk"><input type="checkbox" checked><span class="chk__box"><?php echo cricplayer_icon( 'check' ); // phpcs:ignore ?></span>Offline Ball-by-Ball Scoring Allowed</label>
					<label class="chk"><input type="checkbox" checked><span class="chk__box"><?php echo cricplayer_icon( 'check' ); // phpcs:ignore ?></span>U18 Guardian Consent Required</label>
				</fieldset>

				<button type="submit" class="continue-btn">Continue to Team Registration <span aria-hidden="true">→</span></button>
				<div class="step-note" data-step-note role="status" aria-live="polite" hidden></div>
			</form>
		</div>

		<!-- Sidebar -->
		<aside class="ct-side">
			<section class="dark-card sr" style="--sd:.1s">
				<h3>Why Organize on CricPlayer?</h3>
				<ul class="why-list">
					<li><?php echo cricplayer_icon( 'bolt' ); // phpcs:ignore ?>Automatic Points Tables &amp; NRR Calculations</li>
					<li><?php echo cricplayer_icon( 'trophy' ); // phpcs:ignore ?>Digital Fixtures &amp; Knockout Brackets</li>
					<li><?php echo cricplayer_icon( 'edit' ); // phpcs:ignore ?>Real-time Ball-by-Ball Live Scoring</li>
					<li><?php echo cricplayer_icon( 'users' ); // phpcs:ignore ?>Team Roster &amp; Jersey Management</li>
					<li><?php echo cricplayer_icon( 'doc' ); // phpcs:ignore ?>Public Tournament Page &amp; Leaderboards</li>
				</ul>
			</section>

			<section class="dark-card sr" style="--sd:.2s">
				<h3>Live Preview Mockup</h3>
				<div class="mock">
					<div class="mock__bracket" aria-hidden="true">
						<div class="bk-col"><span class="bk-h">Quarter Finals</span><i></i><i></i><i></i><i></i></div>
						<div class="bk-col bk-col--2"><span class="bk-h">Semi Finals</span><i></i><i></i></div>
						<div class="bk-col bk-col--3"><span class="bk-h">Grand Final</span><i class="bk-win"></i></div>
					</div>
					<div class="mock__table" aria-hidden="true"><span class="bk-h">Points</span><b></b><b></b><b></b><b></b><b></b></div>
				</div>
				<p class="mock__active"><b>Active:</b> 12 Tournaments currently live in TN</p>
			</section>

			<a class="help-card sr" style="--sd:.3s" href="https://wa.me/917810099449" target="_blank" rel="noopener">
				<div><strong>Need help setting up your league?</strong><span>Chat with Tournament Support</span></div>
				<span class="help-card__wa"><?php echo cricplayer_icon( 'whatsapp' ); // phpcs:ignore ?></span>
			</a>
		</aside>
	</div>
</section>

<?php
get_footer();
