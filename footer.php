</main>

<footer class="site-footer">
	<div class="footer__bg" aria-hidden="true"></div>

	<!-- Top utility strip -->
	<div class="footer__strip">
		<div class="container footer__strip-inner">
			<p class="footer__join"><span class="status-dot" aria-hidden="true"></span>Join 50,000+ Local Cricketers &amp; Clubs across Tamil Nadu &amp; India</p>
			<div class="footer__apps">
				<a class="dl-pill" href="<?php echo esc_url( cricplayer_app_url() ); ?>"><?php esc_html_e( 'Download App', 'cricplayer' ); ?></a>
				<?php echo cricplayer_store_badge( 'apple' ); // phpcs:ignore ?>
				<?php echo cricplayer_store_badge( 'google' ); // phpcs:ignore ?>
			</div>
		</div>
	</div>

	<!-- Main columns -->
	<div class="container footer__grid">
		<div class="footer__brand">
			<?php cricplayer_logo( 'dark' ); ?>
			<p class="footer__about">A Maxions Technologies Product. Elevating grassroots cricket across Tamil Nadu and India with professional live scoring, verified player profiles, and league management.</p>
			<div class="footer__badges">
				<?php echo cricplayer_store_badge( 'apple' ); // phpcs:ignore ?>
				<?php echo cricplayer_store_badge( 'google' ); // phpcs:ignore ?>
			</div>
			<ul class="social-ic">
				<li><a href="https://facebook.com/" target="_blank" rel="noopener" aria-label="Facebook"><?php echo cricplayer_icon( 'facebook' ); // phpcs:ignore ?></a></li>
				<li><a href="https://x.com/" target="_blank" rel="noopener" aria-label="X (Twitter)"><?php echo cricplayer_icon( 'x' ); // phpcs:ignore ?></a></li>
				<li><a href="https://linkedin.com/" target="_blank" rel="noopener" aria-label="LinkedIn"><?php echo cricplayer_icon( 'linkedin' ); // phpcs:ignore ?></a></li>
				<li><a href="https://youtube.com/" target="_blank" rel="noopener" aria-label="YouTube"><?php echo cricplayer_icon( 'youtube' ); // phpcs:ignore ?></a></li>
				<li><a href="https://instagram.com/" target="_blank" rel="noopener" aria-label="Instagram"><?php echo cricplayer_icon( 'instagram' ); // phpcs:ignore ?></a></li>
			</ul>
		</div>

		<div>
			<h4 class="footer__title">Platform</h4>
			<ul class="footer__list">
				<li><a href="<?php echo esc_url( home_url( '/#audience' ) ); ?>"><?php echo cricplayer_icon( 'user' ); // phpcs:ignore ?><span>Players</span><em class="pill-tag">Verify</em></a></li>
				<li><a href="<?php echo esc_url( home_url( '/#audience' ) ); ?>"><?php echo cricplayer_icon( 'edit' ); // phpcs:ignore ?><span>Scorers</span><em class="pill-tag">Offline Ready</em></a></li>
				<li><a href="<?php echo esc_url( home_url( '/create-tournaments/' ) ); ?>"><?php echo cricplayer_icon( 'trophy' ); // phpcs:ignore ?><span>Tournaments &amp; Leagues</span></a></li>
				<li><a href="<?php echo esc_url( home_url( '/#modules' ) ); ?>"><?php echo cricplayer_icon( 'users' ); // phpcs:ignore ?><span>Team Management</span></a></li>
				<li><a href="<?php echo esc_url( home_url( '/live-score/' ) ); ?>"><?php echo cricplayer_icon( 'signal' ); // phpcs:ignore ?><span>Live Ball-by-Ball</span></a></li>
				<li><a href="<?php echo esc_url( home_url( '/#modules' ) ); ?>"><?php echo cricplayer_icon( 'grid' ); // phpcs:ignore ?><span>Features &amp; Modules</span></a></li>
			</ul>
		</div>

		<div>
			<h4 class="footer__title">Resources</h4>
			<ul class="footer__list">
				<li><a href="<?php echo esc_url( home_url( '/rules/' ) ); ?>"><?php echo cricplayer_icon( 'doc' ); // phpcs:ignore ?><span>Rules &amp; Formats</span></a></li>
				<li><a href="<?php echo esc_url( home_url( '/live-score/' ) ); ?>"><?php echo cricplayer_icon( 'pulse' ); // phpcs:ignore ?><span>Live Match Center</span></a></li>
				<li><a href="<?php echo esc_url( home_url( '/tournaments/' ) ); ?>"><?php echo cricplayer_icon( 'list' ); // phpcs:ignore ?><span>Tournament Brackets</span></a></li>
				<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php echo cricplayer_icon( 'book' ); // phpcs:ignore ?><span>Cricket Blog</span></a></li>
				<li><a href="<?php echo esc_url( home_url( '/help/' ) ); ?>"><?php echo cricplayer_icon( 'help' ); // phpcs:ignore ?><span>Help Center &amp; FAQs</span></a></li>
				<li><a href="<?php echo esc_url( home_url( '/developers/' ) ); ?>"><?php echo cricplayer_icon( 'code' ); // phpcs:ignore ?><span>API &amp; Developer Widgets</span></a></li>
			</ul>
		</div>

		<div>
			<h4 class="footer__title">Contact</h4>
			<div class="glass-cards">
				<a class="glass-card" href="tel:<?php echo esc_attr( CRICPLAYER_PHONE_TEL ); ?>"><?php echo cricplayer_icon( 'phone' ); // phpcs:ignore ?><span><strong><?php echo esc_html( CRICPLAYER_PHONE_DISPLAY ); ?></strong><small>Support available 9 AM - 8 PM</small></span></a>
				<a class="glass-card" href="mailto:info@cricplayer.in"><?php echo cricplayer_icon( 'mail' ); // phpcs:ignore ?><span><strong>info@cricplayer.in</strong></span></a>
				<div class="glass-card"><?php echo cricplayer_icon( 'pin' ); // phpcs:ignore ?><span><strong>Maxions Technologies,</strong><small>Tamil Nadu, India</small></span></div>
			</div>
			<p class="official-badge"><?php echo cricplayer_icon( 'shield' ); // phpcs:ignore ?>Maxions Technologies Official Product</p>
		</div>
	</div>

	<!-- Legal bar -->
	<div class="footer__bar">
		<div class="container footer__bar-inner">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Maxions Technologies. <?php esc_html_e( 'All rights reserved.', 'cricplayer' ); ?></span>
			<nav class="footer__legal" aria-label="Legal">
				<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a><i aria-hidden="true">•</i>
				<a href="<?php echo esc_url( home_url( '/terms-of-service/' ) ); ?>">Terms of Service</a><i aria-hidden="true">•</i>
				<a href="<?php echo esc_url( home_url( '/cookie-settings/' ) ); ?>">Cookie Settings</a><i aria-hidden="true">•</i>
				<a href="<?php echo esc_url( home_url( '/sitemap.xml' ) ); ?>">Sitemap</a>
			</nav>
			<span class="footer__credit">Designed &amp; Developed by <a href="https://maxions.com" target="_blank" rel="noopener">Maxions Technologies</a> <?php echo cricplayer_icon( 'bolt' ); // phpcs:ignore ?></span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
