<?php
/**
 * Template Name: Contact Us
 * Applies automatically to the page with slug "contact".
 *
 * @package CricPlayer
 */
get_header();

$wa_url = 'https://wa.me/917810099449';
$signup = esc_url( cricplayer_signup_url() );
$state  = isset( $_GET['enquiry'] ) ? sanitize_key( wp_unslash( $_GET['enquiry'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$notice = '';
if ( 'sent' === $state ) {
	$notice = '<div class="form-note form-note--ok" role="status">' . cricplayer_icon( 'shieldcheck' ) . esc_html__( 'Thank you! Your enquiry has been sent. We will get back to you shortly.', 'cricplayer' ) . '</div>';
} elseif ( 'error' === $state ) {
	$notice = '<div class="form-note form-note--err" role="alert">' . esc_html__( 'Sorry, something went wrong. Please check the form and try again, or WhatsApp us.', 'cricplayer' ) . '</div>';
}
?>
<!-- Hero -->
<section class="contact-hero">
	<div class="contact-hero__bg" aria-hidden="true"></div>
	<div class="container contact-hero__inner">
		<span class="eyebrow-pill reveal" style="--d:0s"><i></i>Contact Us</span>
		<h1 class="reveal" style="--d:.1s">Let’s Talk <span class="text-orange">Cricket.</span></h1>
		<p class="reveal" style="--d:.2s">Have a question about live scoring, tournament setup, or club onboarding? Our Trichy team is here to help.</p>
		<ul class="trust-chips reveal" style="--d:.3s">
			<li><?php echo cricplayer_icon( 'check' ); // phpcs:ignore ?>Replies within 24 hrs</li>
			<li><?php echo cricplayer_icon( 'whatsapp' ); // phpcs:ignore ?>WhatsApp Support</li>
			<li><?php echo cricplayer_icon( 'clock' ); // phpcs:ignore ?>9 AM – 8 PM IST</li>
		</ul>
	</div>
</section>

<section class="contact-page">
	<div class="container contact-grid">

		<!-- Enquiry form -->
		<div class="enquiry-card sr" id="enquiry">
			<div class="enquiry-head">
				<div>
					<span class="get-pill"><i></i>Get in touch</span>
					<h2>Send us an <span class="text-orange">Enquiry</span></h2>
				</div>
				<p>Fill out the form and our team will get back to you as soon as possible.</p>
			</div>

			<?php echo $notice; // phpcs:ignore ?>
			<div class="form-note form-note--ok" data-form-ok role="status" hidden><?php echo cricplayer_icon( 'shieldcheck' ); // phpcs:ignore ?><span>Thank you! Your enquiry has been sent. We will get back to you shortly.</span></div>
			<div class="form-note form-note--err" data-form-err role="alert" hidden></div>

			<form class="enquiry-form" data-contact-form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
				<input type="hidden" name="action" value="cricplayer_contact">
				<?php wp_nonce_field( 'cricplayer_contact', '_cp_nonce' ); ?>
				<div class="hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

				<div class="form-grid">
					<div class="field">
						<label for="cp_name">Full Name <b class="req">*</b></label>
						<div class="field__box"><?php echo cricplayer_icon( 'user' ); // phpcs:ignore ?><input type="text" id="cp_name" name="cp_name" placeholder="Your full name" autocomplete="name" required></div>
						<p class="field__err" aria-live="polite"></p>
					</div>
					<div class="field">
						<label for="cp_phone">Phone Number <b class="req">*</b></label>
						<div class="field__box"><?php echo cricplayer_icon( 'phone' ); // phpcs:ignore ?><input type="tel" id="cp_phone" name="cp_phone" placeholder="Your phone number" autocomplete="tel" required></div>
						<p class="field__err" aria-live="polite"></p>
					</div>
					<div class="field">
						<label for="cp_email">Email Address <b class="req">*</b></label>
						<div class="field__box"><?php echo cricplayer_icon( 'mail' ); // phpcs:ignore ?><input type="email" id="cp_email" name="cp_email" placeholder="Your email address" autocomplete="email" required></div>
						<p class="field__err" aria-live="polite"></p>
					</div>
					<div class="field">
						<label for="cp_type">Enquiry Type</label>
						<div class="field__box field__box--select"><?php echo cricplayer_icon( 'grid' ); // phpcs:ignore ?>
							<select id="cp_type" name="cp_type">
								<option value="">Select a category</option>
								<option>General Enquiry</option>
								<option>Tournament Setup</option>
								<option>Live Scoring Support</option>
								<option>Club / Academy Registration</option>
								<option>App Feedback</option>
							</select>
							<?php echo cricplayer_icon( 'chevdown' ); // phpcs:ignore ?>
						</div>
					</div>
					<div class="field field--full">
						<label for="cp_message">Message <b class="req">*</b></label>
						<div class="field__box field__box--area"><?php echo cricplayer_icon( 'chat' ); // phpcs:ignore ?><textarea id="cp_message" name="cp_message" rows="5" placeholder="Tell us about your requirements..." required></textarea></div>
						<p class="field__err" aria-live="polite"></p>
					</div>
				</div>

				<div class="form-actions">
					<button type="submit" class="send-btn"><span>Send Enquiry</span><span class="send-btn__arrow"><?php echo cricplayer_icon( 'arrow' ); // phpcs:ignore ?></span></button>
					<p class="secure-note"><span class="secure-note__icon"><?php echo cricplayer_icon( 'shieldcheck' ); // phpcs:ignore ?></span>Your information is secure and will only be used to respond to your enquiry.</p>
				</div>
			</form>
		</div>

		<!-- WhatsApp & contact card -->
		<aside class="wa-card sr" style="--sd:.12s">
			<span class="wa-card__badge"><?php echo cricplayer_icon( 'chat' ); // phpcs:ignore ?></span>
			<h2>Prefer to chat on <span class="text-orange">WhatsApp?</span></h2>
			<p class="wa-card__copy">Get quick answers, tournament setup help or live scoring support directly with our team on WhatsApp.</p>
			<a class="wa-btn" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener"><?php echo cricplayer_icon( 'whatsapp' ); // phpcs:ignore ?><span>Chat on WhatsApp</span><?php echo cricplayer_icon( 'chevron' ); // phpcs:ignore ?></a>

			<ul class="c-rows">
				<li><span class="c-ico"><?php echo cricplayer_icon( 'phone' ); // phpcs:ignore ?></span><a href="tel:<?php echo esc_attr( CRICPLAYER_PHONE_TEL ); ?>"><?php echo esc_html( CRICPLAYER_PHONE_DISPLAY ); ?></a></li>
				<li><span class="c-ico"><?php echo cricplayer_icon( 'mail' ); // phpcs:ignore ?></span><a href="mailto:info@cricplayer.in">info@cricplayer.in</a></li>
				<li><span class="c-ico"><?php echo cricplayer_icon( 'pin' ); // phpcs:ignore ?></span><address>Shifana Complex, 75, Salai Rd, Thillai Nagar, Tiruchirappalli, Tamil Nadu 620018</address></li>
			</ul>

			<a class="outline-btn" href="<?php echo esc_url( cricplayer_app_url() ); ?>"><?php echo cricplayer_icon( 'download' ); // phpcs:ignore ?><span>Download App</span><?php echo cricplayer_icon( 'chevron' ); // phpcs:ignore ?></a>
		</aside>
	</div>

	<!-- CTA banner -->
	<div class="container">
		<div class="contact-cta sr">
			<svg class="cta-waves" viewBox="0 0 1200 300" preserveAspectRatio="none" aria-hidden="true"><g fill="none" stroke="#FD6E00" stroke-opacity=".5" stroke-width="1"><path d="M600 300C720 220 840 330 1200 200"/><path d="M600 320C720 240 840 350 1200 220"/><path d="M640 340C760 260 880 370 1200 240"/><path d="M0 60C120 120 240 0 380 70"/><path d="M0 80C120 140 240 20 380 90"/></g></svg>
			<div class="contact-cta__text">
				<h2>Ready to Take Your <span class="text-orange">Club Digital?</span></h2>
				<p>Create your free player profile or host your next local tournament with offline-ready live scoring.</p>
			</div>
			<div class="contact-cta__actions">
				<a class="btn btn--accent btn--lg" href="<?php echo $signup; ?>">Create Free Profile <span aria-hidden="true">→</span></a>
				<a class="btn btn--glass-out btn--lg" href="<?php echo esc_url( cricplayer_app_url() ); ?>">Download App <span class="store-icons" aria-hidden="true"><?php echo cricplayer_icon( 'apple' ); // phpcs:ignore ?><?php echo cricplayer_icon( 'play' ); // phpcs:ignore ?></span></a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
