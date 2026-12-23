<?php
/**
 * Template Name: Contact Us
 * Applies automatically to the page with slug "contact".
 *
 * @package CricPlayer
 */
get_header();

$wa_url = 'https://wa.me/917810099449';
$state  = isset( $_GET['enquiry'] ) ? sanitize_key( wp_unslash( $_GET['enquiry'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$notice = '';
if ( 'sent' === $state ) {
	$notice = '<div class="form-note form-note--ok" role="status">' . cricplayer_icon( 'shieldcheck' ) . esc_html__( 'Thank you! Your enquiry has been sent. We will get back to you shortly.', 'cricplayer' ) . '</div>';
} elseif ( 'error' === $state ) {
	$notice = '<div class="form-note form-note--err" role="alert">' . esc_html__( 'Sorry, something went wrong. Please check the form and try again, or WhatsApp us.', 'cricplayer' ) . '</div>';
}
?>
<section class="contact-page">
	<div class="container contact-grid">

		<!-- Enquiry form -->
		<div class="enquiry-card sr" id="enquiry">
			<div class="enquiry-head">
				<div>
					<span class="get-pill"><i></i>Get in touch</span>
					<h1>Send us an <span class="text-orange">Enquiry</span></h1>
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
</section>

<?php
get_footer();
