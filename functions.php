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

	$mark = 'logo-mark.png';
	echo '<a class="brand brand--' . esc_attr( $variant ) . '" href="' . esc_url( home_url( '/' ) ) . '" rel="home" aria-label="' . esc_attr( get_bloginfo( 'name' ) ) . '">';
	if ( file_exists( get_template_directory() . '/assets/images/' . $mark ) ) {
		echo '<img src="' . esc_url( cricplayer_img( $mark ) ) . '" alt="" width="36" height="44" decoding="async">';
	} else {
		echo '<span class="brand__mark" aria-hidden="true">C</span>';
	}
	echo '<span class="brand__text"><span class="brand__name">Cric<b>Player</b></span><small>Play • Score • Manage</small></span>';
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

define( 'CRICPLAYER_PHONE_DISPLAY', '+91 7810099449' );
define( 'CRICPLAYER_PHONE_TEL', '+917810099449' );

function cricplayer_app_url() {
	return apply_filters( 'cricplayer_app_url', home_url( '/#join' ) );
}

/**
 * Inline SVG icons (use currentColor).
 */
function cricplayer_icon( $name ) {
	$icons = array(
		'phone'     => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>',
		'mobile'    => '<rect x="7" y="2.5" width="10" height="19" rx="2.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M10.5 18.5h3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><rect x="9.5" y="5.5" width="5" height="1.6" rx=".8" fill="currentColor"/>',
		'trophy'    => '<path d="M8 4h8v5a4 4 0 0 1-8 0V4zM8 6H5v1a3 3 0 0 0 3 3M16 6h3v1a3 3 0 0 1-3 3M12 13v4M8 20h8M9.5 17h5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'facebook'  => '<path d="M13.5 21v-8h2.7l.5-3.2h-3.2V7.9c0-.9.4-1.7 1.8-1.7h1.5V3.4S15.5 3.2 14.3 3.2c-2.6 0-4.3 1.6-4.3 4.4v2.2H7.3V13H10v8h3.5z" fill="currentColor"/>',
		'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5" fill="none" stroke="currentColor" stroke-width="1.9"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.9"/><circle cx="17.2" cy="6.8" r="1.1" fill="currentColor"/>',
		'youtube'   => '<path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8zM10 15V9l5.2 3L10 15z" fill="currentColor"/>',
	);
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	return '<svg class="icon icon--' . esc_attr( $name ) . '" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>';
}

/**
 * Default primary menu when none is assigned.
 */
function cricplayer_primary_menu_fallback() {
	$items = array(
		array( 'Home', home_url( '/' ), is_front_page(), '' ),
		array( 'About', home_url( '/about/' ), is_page( 'about' ), '' ),
		array( 'Live Score', home_url( '/live-score/' ), is_page( 'live-score' ), 'menu-live' ),
		array( 'Create Tournaments', home_url( '/create-tournaments/' ), is_page( 'create-tournaments' ), 'menu-trophy' ),
		array( 'Contact', home_url( '/contact/' ), is_page( 'contact' ), '' ),
	);
	echo '<ul class="nav__list">';
	foreach ( $items as $it ) {
		$cls  = trim( 'menu-item ' . $it[3] . ( $it[2] ? ' current-menu-item' : '' ) );
		$aria = $it[2] ? ' aria-current="page"' : '';
		$html = esc_html( $it[0] );
		if ( 'menu-live' === $it[3] ) {
			$html .= '<span class="live-badge"><i></i>LIVE</span>';
		} elseif ( 'menu-trophy' === $it[3] ) {
			$html = cricplayer_icon( 'trophy' ) . $html;
		}
		echo '<li class="' . esc_attr( $cls ) . '"><a href="' . esc_url( $it[1] ) . '"' . $aria . '>' . $html . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</ul>';
}

/**
 * In Appearance → Menus, add CSS classes "menu-live" / "menu-trophy" to get the LIVE badge / trophy icon.
 */
function cricplayer_menu_item_title( $title, $item ) {
	$classes = (array) $item->classes;
	if ( in_array( 'menu-live', $classes, true ) ) {
		$title .= '<span class="live-badge"><i></i>LIVE</span>';
	}
	if ( in_array( 'menu-trophy', $classes, true ) ) {
		$title = cricplayer_icon( 'trophy' ) . $title;
	}
	return $title;
}
add_filter( 'nav_menu_item_title', 'cricplayer_menu_item_title', 10, 2 );
