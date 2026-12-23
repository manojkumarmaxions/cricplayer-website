<?php
/**
 * Header template — floating pill navbar.
 *
 * @package CricPlayer
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#001B4B">
	<script>document.documentElement.className+=' js';</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content"><?php esc_html_e( 'Skip to content', 'cricplayer' ); ?></a>

<header class="site-header" id="site-header">
	<div class="pill-nav">
		<?php cricplayer_logo( 'light' ); ?>
		<span class="header__divider" aria-hidden="true"></span>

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
			<span class="header__divider" aria-hidden="true"></span>
			<div class="nav__actions">
				<a class="phone-badge" href="tel:<?php echo esc_attr( CRICPLAYER_PHONE_TEL ); ?>"><?php echo cricplayer_icon( 'phone' ); // phpcs:ignore ?><span><?php echo esc_html( CRICPLAYER_PHONE_DISPLAY ); ?></span></a>
				<a class="btn btn--accent" href="<?php echo esc_url( cricplayer_app_url() ); ?>"><?php echo cricplayer_icon( 'download' ); // phpcs:ignore ?><?php esc_html_e( 'Download App', 'cricplayer' ); ?></a>
				<a class="btn btn--signin" href="<?php echo esc_url( cricplayer_signin_url() ); ?>"><?php echo cricplayer_icon( 'user' ); // phpcs:ignore ?><?php esc_html_e( 'Sign In', 'cricplayer' ); ?></a>
			</div>
		</nav>
	</div>
</header>

<main id="content" class="site-main">
