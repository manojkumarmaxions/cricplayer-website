</main>

<footer class="site-footer">
	<div class="container footer__grid">
		<div class="footer__brand">
			<?php cricplayer_logo( 'dark' ); ?>
			<p class="footer__tagline">Play • Score • Manage</p>
			<p class="footer__about"><?php esc_html_e( 'Pro-style player profiles, offline live scoring and tournament management for every level of cricket across Tamil Nadu & India.', 'cricplayer' ); ?></p>
		</div>

		<div>
			<h4><?php esc_html_e( 'Quick Links', 'cricplayer' ); ?></h4>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer__list',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			if ( ! has_nav_menu( 'footer' ) ) :
				$base = trailingslashit( home_url( '/' ) );
				?>
				<ul class="footer__list">
					<li><a href="<?php echo esc_url( $base . '#audience' ); ?>"><?php esc_html_e( 'Who It’s For', 'cricplayer' ); ?></a></li>
					<li><a href="<?php echo esc_url( $base . '#modules' ); ?>"><?php esc_html_e( 'Modules', 'cricplayer' ); ?></a></li>
					<li><a href="<?php echo esc_url( $base . '#discover' ); ?>"><?php esc_html_e( 'Discover Players', 'cricplayer' ); ?></a></li>
					<li><a href="<?php echo esc_url( cricplayer_signin_url() ); ?>"><?php esc_html_e( 'Sign In', 'cricplayer' ); ?></a></li>
				</ul>
			<?php endif; ?>
		</div>

		<div>
			<h4><?php esc_html_e( 'Product', 'cricplayer' ); ?></h4>
			<ul class="footer__list">
				<li>Player Profiles</li>
				<li>Live Scoring</li>
				<li>Umpire Module</li>
				<li>Tournaments</li>
			</ul>
		</div>

		<div>
			<h4><?php esc_html_e( 'Company', 'cricplayer' ); ?></h4>
			<p>Maxions Technologies<br>Tamil Nadu, India</p>
		</div>
	</div>

	<div class="footer__bar">
		<div class="container footer__bar-inner">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> CricPlayer by Maxions Technologies. <?php esc_html_e( 'All rights reserved.', 'cricplayer' ); ?></span>
			<span class="footer__tag">Play • Score • Manage</span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
