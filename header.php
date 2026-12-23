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
					'fallback_cb'    => 'cricplayer_fallback_menu',
					'depth'          => 2,
				)
			);
			?>
			<div class="nav__actions">
				<a class="btn btn--ghost" href="<?php echo esc_url( cricplayer_signin_url() ); ?>"><?php esc_html_e( 'Sign In', 'cricplayer' ); ?></a>
				<a class="btn btn--accent" href="<?php echo esc_url( cricplayer_signup_url() ); ?>"><?php esc_html_e( 'Create Free Profile', 'cricplayer' ); ?></a>
			</div>
		</nav>
	</div>
</header>

<main id="content" class="site-main">
