<?php
/**
 * Header template.
 *
 * @package CricPlayer
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#001B4B">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content"><?php esc_html_e( 'Skip to content', 'cricplayer' ); ?></a>

<header class="site-header" id="site-header">

	<!-- Top utility micro-bar -->
	<div class="topbar">
		<div class="container topbar__inner">
			<p class="topbar__text">A Maxions Technologies Product <span aria-hidden="true">•</span> Live Scoring &amp; Player Profiles across Tamil Nadu &amp; India</p>
			<div class="topbar__right">
				<a class="topbar__phone" href="tel:<?php echo esc_attr( CRICPLAYER_PHONE_TEL ); ?>"><?php echo cricplayer_icon( 'phone' ); // phpcs:ignore ?><span><?php echo esc_html( CRICPLAYER_PHONE_DISPLAY ); ?></span></a>
				<span class="topbar__sep" aria-hidden="true"></span>
				<ul class="social">
					<li><a href="https://facebook.com/" target="_blank" rel="noopener" aria-label="Facebook"><?php echo cricplayer_icon( 'facebook' ); // phpcs:ignore ?></a></li>
					<li><a href="https://instagram.com/" target="_blank" rel="noopener" aria-label="Instagram"><?php echo cricplayer_icon( 'instagram' ); // phpcs:ignore ?></a></li>
					<li><a href="https://youtube.com/" target="_blank" rel="noopener" aria-label="YouTube"><?php echo cricplayer_icon( 'youtube' ); // phpcs:ignore ?></a></li>
				</ul>
			</div>
		</div>
	</div>

	<!-- Main navigation -->
	<div class="mainbar">
		<div class="container header__inner">
			<?php cricplayer_logo( 'light' ); ?>

			<button class="nav-toggle" id="nav-toggle" aria-controls="site-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle menu', 'cricplayer' ); ?>">
				<span></span><span></span><span></span>
			</button>

			<nav class="nav" id="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'cricplayer' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'nav__list',
						'fallback_cb'    => 'cricplayer_primary_menu_fallback',
						'depth'          => 1,
					)
				);
				?>
				<div class="nav__actions">
					<a class="phone-badge" href="tel:<?php echo esc_attr( CRICPLAYER_PHONE_TEL ); ?>"><?php echo cricplayer_icon( 'phone' ); // phpcs:ignore ?><span><?php echo esc_html( CRICPLAYER_PHONE_DISPLAY ); ?></span></a>
					<a class="btn btn--accent" href="<?php echo esc_url( cricplayer_app_url() ); ?>"><?php echo cricplayer_icon( 'mobile' ); // phpcs:ignore ?><?php esc_html_e( 'Download App', 'cricplayer' ); ?></a>
					<a class="btn btn--signin" href="<?php echo esc_url( cricplayer_signin_url() ); ?>"><?php esc_html_e( 'Sign In', 'cricplayer' ); ?></a>
				</div>
			</nav>
		</div>
	</div>
</header>

<main id="content" class="site-main">
