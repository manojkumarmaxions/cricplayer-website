<?php
/**
 * CricPlayer theme functions.
 *
 * @package CricPlayer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CRICPLAYER_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function cricplayer_setup() {
	load_theme_textdomain( 'cricplayer', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 220,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'cricplayer' ),
			'footer'  => __( 'Footer Menu', 'cricplayer' ),
		)
	);
}
add_action( 'after_setup_theme', 'cricplayer_setup' );

/**
 * Enqueue styles and scripts.
 */
function cricplayer_assets() {
	wp_enqueue_style(
		'cricplayer-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'cricplayer-main', get_template_directory_uri() . '/assets/css/main.css', array( 'cricplayer-fonts' ), CRICPLAYER_VERSION );
	wp_enqueue_style( 'cricplayer-style', get_stylesheet_uri(), array( 'cricplayer-main' ), CRICPLAYER_VERSION );
	wp_enqueue_script( 'cricplayer-main', get_template_directory_uri() . '/assets/js/main.js', array(), CRICPLAYER_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'cricplayer_assets' );

/**
 * Preconnect hints for Google Fonts.
 */
function cricplayer_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'cricplayer_resource_hints', 10, 2 );

/**
 * Return a URL to a theme image.
 */
function cricplayer_img( $file ) {
	return get_template_directory_uri() . '/assets/images/' . ltrim( $file, '/' );
}

/**
 * Output the site logo: custom logo → theme logo file → text fallback.
 */
function cricplayer_logo( $variant = 'light' ) {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}

	$file = 'logo-' . $variant . '.svg';
	$path = get_template_directory() . '/assets/images/' . $file;
	echo '<a class="brand" href="' . esc_url( home_url( '/' ) ) . '" rel="home" aria-label="' . esc_attr( get_bloginfo( 'name' ) ) . '">';
	if ( file_exists( $path ) ) {
		echo '<img src="' . esc_url( cricplayer_img( $file ) ) . '" alt="' . esc_attr__( 'CricPlayer', 'cricplayer' ) . '" width="170" height="40">';
	} else {
		echo '<span class="brand__mark" aria-hidden="true">C</span><span class="brand__text">Cric<b>Player</b></span>';
	}
	echo '</a>';
}

/**
 * Fallback menu when no menu is assigned.
 */
function cricplayer_fallback_menu() {
	$base  = trailingslashit( home_url( '/' ) );
	$items = array(
		'Features'  => $base . '#modules',
		'Who It’s For' => $base . '#audience',
		'Discover'  => $base . '#discover',
		'Contact'   => $base . '#join',
	);
	echo '<ul class="nav__list">';
	foreach ( $items as $label => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Configurable CTA / sign-in URLs (override via filters or Customizer plugins).
 */
function cricplayer_signin_url() {
	return apply_filters( 'cricplayer_signin_url', wp_login_url() );
}
function cricplayer_signup_url() {
	return apply_filters( 'cricplayer_signup_url', get_option( 'users_can_register' ) ? wp_registration_url() : home_url( '/#join' ) );
}
