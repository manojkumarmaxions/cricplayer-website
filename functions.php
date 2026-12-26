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
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap',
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
		'bell' => '<path d="M6 17h12l-1.500-2.500V10a4.500 4.500 0 0 0-9 0v4.500zM10 20h4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'wifioff' => '<path d="M2 9a15 15 0 0 1 5-3M22 9a15 15 0 0 0-8-3.800M5.500 12.500a10 10 0 0 1 3-2M18.500 12.500a10 10 0 0 0-3.500-2.200M9 16a5 5 0 0 1 6 0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="19" r="1.300" fill="currentColor"/><path d="M3 3l18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'star' => '<path d="M12 3.500l2.600 5.400 5.900.8-4.300 4.100 1 5.800L12 16.800 6.800 19.600l1-5.800L3.500 9.700l5.900-.8z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'clock' => '<circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 7v5l3.500 2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'chat' => '<path d="M5 5h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-6l-4.500 3.500V17H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'whatsapp' => '<path d="M3.500 20.500l1.300-4.300A8.500 8.500 0 1 1 8 19.200z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.300 8.500c0 3.300 2.900 6.200 6.200 6.200l1-1.400-2-1-.9.800c-.9-.4-1.900-1.400-2.300-2.300l.8-.9-1-2z" fill="currentColor"/>',
		'shieldcheck' => '<path d="M12 3l7 3v5.500c0 4.500-3 8-7 9.500-4-1.500-7-5-7-9.500V6z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M9 12l2.200 2.200L15.500 10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'chevron' => '<path d="M9 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'chevdown' => '<path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'arrow' => '<path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'edit' => '<path d="M4 20l1-4L16.5 4.5a2.100 2.100 0 0 1 3 3L8 19zM14 7l3 3" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'signal' => '<circle cx="12" cy="12" r="1.8" fill="currentColor"/><path d="M8 8a5.700 5.700 0 0 0 0 8M16 8a5.700 5.700 0 0 1 0 8M5 5.500a9.500 9.500 0 0 0 0 13M19 5.500a9.500 9.500 0 0 1 0 13" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'grid' => '<rect x="3.500" y="3.500" width="7" height="7" rx="1.500" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><rect x="13.500" y="3.500" width="7" height="7" rx="1.500" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><rect x="3.500" y="13.500" width="7" height="7" rx="1.500" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><rect x="13.500" y="13.500" width="7" height="7" rx="1.500" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'doc' => '<rect x="6" y="3" width="12" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.500 17.500h5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'pulse' => '<path d="M3 12h4l2.500-6 4 12 2.500-6H21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'list' => '<path d="M9 6h11M9 12h11M9 18h11M4.500 6h.01M4.500 12h.01M4.500 18h.01" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'book' => '<path d="M12 6.500C10 5 7 4.500 3.500 5v13c3.500-.5 6.500 0 8.500 1.500 2-1.500 5-2 8.500-1.500V5C17 4.500 14 5 12 6.500zM12 6.500v13" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'help' => '<circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.500 9.500a2.500 2.500 0 1 1 3.500 2.300c-.7.400-1 .9-1 1.700M12 17v.01" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'code' => '<path d="M9 7l-5 5 5 5M15 7l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'shield' => '<path d="M12 3l7 3v5.500c0 4.500-3 8-7 9.500-4-1.500-7-5-7-9.500V6z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'bolt' => '<path d="M13 2L4.500 13.500H11L10 22l8.500-11.500H12z" fill="currentColor"/>',
		'gplay' => '<path d="M4 3.200L12.800 12 4 20.800z" fill="#00C3FF"/><path d="M4 3.200L15.200 9.600 12.800 12z" fill="#32D26B"/><path d="M15.200 9.600L20 12l-4.800 2.400L12.800 12z" fill="#FFD23F"/><path d="M12.800 12l2.400 2.400L4 20.800z" fill="#FF4D4D"/>',
		'bat'       => '<path d="M14.5 4.5l5 5-8.2 8.2a2.5 2.5 0 0 1-3.5 0l-1.4-1.4a2.5 2.5 0 0 1 0-3.5z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M7.5 16.5L4 20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="18.5" cy="18.5" r="2" fill="none" stroke="currentColor" stroke-width="1.8"/>',
		'timer'     => '<circle cx="12" cy="13.5" r="7.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 13.5V9.5M9.5 3h5M18.5 6l1.4-1.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		'users'     => '<circle cx="9" cy="8.5" r="3.2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M3 20c0-3.300 2.700-5.500 6-5.500s6 2.200 6 5.500M16.500 5.600a3 3 0 0 1 0 5.800M18 14.800c1.900.7 3 2.300 3 4.700" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		'clipboard' => '<rect x="5" y="4.500" width="14" height="16.500" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M9 3h6v3.500H9zM9 12h6M9 16h4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'check'     => '<path d="M5 12.5l4.500 4.500L19 7.500" fill="none" stroke="currentColor" stroke-width="2.600" stroke-linecap="round" stroke-linejoin="round"/>',
		'wifi'      => '<path d="M2 9a15 15 0 0 1 20 0M5.500 12.500a10 10 0 0 1 13 0M9 16a5 5 0 0 1 6 0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="19" r="1.400" fill="currentColor"/>',
		'search'    => '<circle cx="11" cy="11" r="6.500" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M16 16l4.500 4.500" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M3.500 7l8.500 6.500L20.500 7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>',
		'pin'       => '<path d="M12 22s7-6.200 7-12a7 7 0 0 0-14 0c0 5.800 7 12 7 12z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="12" cy="10" r="2.500" fill="currentColor"/>',
		'x'         => '<path d="M4 4l16 16M20 4L4 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
		'linkedin'  => '<rect x="3" y="3" width="18" height="18" rx="3" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M8 10.500V17M8 7.500v.01M12 17v-6.500M12 13c0-1.800 1.300-2.800 2.800-2.800S17.500 11.200 17.500 13v4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		'apple'     => '<path fill="currentColor" d="M16.400 12.600c0-2.300 1.900-3.400 2-3.500-1.100-1.600-2.800-1.800-3.400-1.800-1.400-.1-2.800.9-3.500.9-.7 0-1.800-.8-3-.8-1.500 0-3 .9-3.800 2.300-1.600 2.800-.4 7 1.200 9.200.8 1.100 1.700 2.300 2.900 2.300 1.200 0 1.600-.7 3-.7s1.800.7 3 .7c1.300 0 2.100-1.100 2.800-2.200.9-1.300 1.300-2.500 1.300-2.600-.1 0-2.500-1-2.500-3.800zM14.200 5.800c.6-.8 1.100-1.800.9-2.800-.9 0-2 .6-2.600 1.400-.6.700-1.100 1.700-.9 2.700 1 .1 2-.5 2.600-1.300z"/>',
		'play'      => '<path fill="currentColor" d="M4 3.400v17.200c0 .4.400.6.800.4l15-8.600c.3-.2.300-.6 0-.8l-15-8.600c-.4-.2-.8 0-.8.400z"/>',
		'phone'     => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>',
		'mobile'    => '<rect x="7" y="2.5" width="10" height="19" rx="2.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M10.5 18.5h3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><rect x="9.5" y="5.5" width="5" height="1.6" rx=".8" fill="currentColor"/>',
		'home'      => '<path d="M3.5 11.5L12 4l8.5 7.5M6 10v9.500h4.500v-5h3v5H18V10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'info'      => '<circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 11v5.500" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/><circle cx="12" cy="7.600" r="1.100" fill="currentColor"/>',
		'chart'     => '<path d="M4 20V11M10 20V5M16 20v-7M21 20H3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
		'download'  => '<path d="M12 4v11M7.500 10.500L12 15l4.500-4.500M5 20h14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
		'user'      => '<circle cx="12" cy="8" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M4 21c0-4.200 3.600-6.500 8-6.500s8 2.300 8 6.500" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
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
		array( 'Home', home_url( '/' ), is_front_page(), 'menu-home' ),
		array( 'About', home_url( '/about/' ), is_page( 'about' ), 'menu-about' ),
		array( 'Live Score', home_url( '/live-score/' ), is_page( 'live-score' ), 'menu-live' ),
		array( 'Create Tournaments', home_url( '/create-tournaments/' ), is_page( 'create-tournaments' ), 'menu-trophy' ),
		array( 'Contact', home_url( '/contact/' ), is_page( 'contact' ), 'menu-contact' ),
	);
	echo '<ul class="nav__list">';
	foreach ( $items as $it ) {
		$cls  = 'menu-item ' . $it[3] . ( $it[2] ? ' current-menu-item' : '' );
		$aria = $it[2] ? ' aria-current="page"' : '';
		echo '<li class="' . esc_attr( $cls ) . '"><a href="' . esc_url( $it[1] ) . '"' . $aria . '>' . cricplayer_nav_item_html( $it[0], $it[3] ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</ul>';
}

/**
 * Icon-above-label markup for a primary menu item.
 */
function cricplayer_nav_item_html( $label, $kind ) {
	$map  = array(
		'menu-home'    => 'home',
		'menu-about'   => 'info',
		'menu-live'    => 'chart',
		'menu-trophy'  => 'trophy',
		'menu-contact' => 'phone',
	);
	$icon = cricplayer_icon( $map[ $kind ] );
	if ( 'menu-live' === $kind ) {
		$icon .= '<span class="live-badge"><i></i>LIVE</span>';
	}
	return '<span class="nav__icon">' . $icon . '</span><span class="nav__label">' . esc_html( $label ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * In Appearance → Menus, add a CSS class to each item to get its icon:
 * menu-home, menu-about, menu-live (adds LIVE badge), menu-trophy, menu-contact.
 */
function cricplayer_menu_item_title( $title, $item, $args = null ) {
	if ( $args && isset( $args->theme_location ) && 'primary' !== $args->theme_location ) {
		return $title;
	}
	foreach ( array( 'menu-home', 'menu-about', 'menu-live', 'menu-trophy', 'menu-contact' ) as $kind ) {
		if ( in_array( $kind, (array) $item->classes, true ) ) {
			return cricplayer_nav_item_html( wp_strip_all_tags( $title ), $kind );
		}
	}
	return $title;
}
add_filter( 'nav_menu_item_title', 'cricplayer_menu_item_title', 10, 3 );

/**
 * Dark App Store / Google Play badge.
 */
function cricplayer_store_badge( $store ) {
	$apple = 'apple' === $store;
	$icon  = cricplayer_icon( $apple ? 'apple' : 'gplay' );
	$small = $apple ? __( 'Download on the', 'cricplayer' ) : __( 'GET IT ON', 'cricplayer' );
	$big   = $apple ? 'App Store' : 'Google Play';
	return '<a class="store-btn store-btn--' . esc_attr( $store ) . '" href="' . esc_url( cricplayer_app_url() ) . '" aria-label="' . esc_attr( $small . ' ' . $big ) . '">' . $icon . '<span><small>' . esc_html( $small ) . '</small><strong>' . esc_html( $big ) . '</strong></span></a>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * Contact form handler (admin-post.php). Works with or without JavaScript.
 * Recipient can be changed with the 'cricplayer_contact_to' filter.
 */
function cricplayer_handle_contact() {
	$ajax = isset( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && 'XMLHttpRequest' === $_SERVER['HTTP_X_REQUESTED_WITH'];
	$back = remove_query_arg( 'enquiry', wp_get_referer() ? wp_get_referer() : home_url( '/contact/' ) );

	$finish = function ( $ok, $message ) use ( $ajax, $back ) {
		if ( $ajax ) {
			wp_send_json( array( 'success' => $ok, 'message' => $message ), $ok ? 200 : 400 );
		}
		wp_safe_redirect( add_query_arg( 'enquiry', $ok ? 'sent' : 'error', $back ) . '#enquiry' );
		exit;
	};

	$nonce = isset( $_POST['_cp_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['_cp_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'cricplayer_contact' ) ) {
		$finish( false, __( 'Your session expired. Please refresh the page and try again.', 'cricplayer' ) );
	}
	if ( ! empty( $_POST['website'] ) ) { // Honeypot: pretend success.
		$finish( true, __( 'Thank you! We will get back to you shortly.', 'cricplayer' ) );
	}

	$name    = isset( $_POST['cp_name'] ) ? sanitize_text_field( wp_unslash( $_POST['cp_name'] ) ) : '';
	$phone   = isset( $_POST['cp_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['cp_phone'] ) ) : '';
	$email   = isset( $_POST['cp_email'] ) ? sanitize_email( wp_unslash( $_POST['cp_email'] ) ) : '';
	$type    = isset( $_POST['cp_type'] ) ? sanitize_text_field( wp_unslash( $_POST['cp_type'] ) ) : '';
	$message = isset( $_POST['cp_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['cp_message'] ) ) : '';

	if ( strlen( $name ) < 2 || strlen( $phone ) < 7 || ! is_email( $email ) || strlen( $message ) < 10 ) {
		$finish( false, __( 'Please fill in all required fields correctly.', 'cricplayer' ) );
	}

	$to      = apply_filters( 'cricplayer_contact_to', 'info@cricplayer.in' );
	$subject = sprintf( '[CricPlayer] %s from %s', $type ? $type : 'Enquiry', $name );
	$body    = "Name: $name\nPhone: $phone\nEmail: $email\nType: $type\n\nMessage:\n$message\n";
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

	if ( wp_mail( $to, $subject, $body, $headers ) ) {
		$finish( true, __( 'Thank you! Your enquiry has been sent. We will get back to you shortly.', 'cricplayer' ) );
	}
	$finish( false, __( 'Sorry, we could not send your enquiry right now. Please WhatsApp or call us instead.', 'cricplayer' ) );
}
add_action( 'admin_post_nopriv_cricplayer_contact', 'cricplayer_handle_contact' );
add_action( 'admin_post_cricplayer_contact', 'cricplayer_handle_contact' );

/**
 * Favicon / Apple touch icon fallback — used only when no Site Icon is set in the Customizer.
 */
function cricplayer_icon_fallback() {
	if ( has_site_icon() ) {
		return;
	}
	$icon = esc_url( get_template_directory_uri() . '/assets/images/logo-mark.png' );
	echo '<link rel="icon" type="image/png" href="' . $icon . '">' . "\n";
	echo '<link rel="shortcut icon" type="image/png" href="' . $icon . '">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . $icon . '">' . "\n";
}
add_action( 'wp_head', 'cricplayer_icon_fallback', 2 );
