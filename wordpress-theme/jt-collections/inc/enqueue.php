<?php
/**
 * Enqueue Scripts, Styles, Google Fonts, and Dynamic CSS Variables
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jt_collections_enqueue_assets() {
	// Editorial luxury serif + clean UI sans-serif pairing.
	wp_enqueue_style(
		'jt-google-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style( 'jt-collections-style', get_stylesheet_uri(), array(), JT_THEME_VERSION );
	wp_enqueue_style(
		'jt-collections-theme',
		JT_THEME_URI . '/assets/css/theme.css',
		array( 'jt-google-fonts' ),
		JT_THEME_VERSION
	);
	wp_enqueue_style(
		'jt-collections-responsive',
		JT_THEME_URI . '/assets/css/responsive.css',
		array( 'jt-collections-theme' ),
		JT_THEME_VERSION
	);

	// Dynamic Customizer colors.
	$primary_color = get_theme_mod( 'jt_primary_color', '#5B21B6' );
	$gold_color    = get_theme_mod( 'jt_gold_color', '#C59B27' );
	$inline_css    = sprintf(
		':root { --jt-primary: %s; --jt-gold: %s; }',
		esc_attr( $primary_color ),
		esc_attr( $gold_color )
	);
	wp_add_inline_style( 'jt-collections-theme', $inline_css );

	wp_enqueue_script(
		'jt-collections-navigation',
		JT_THEME_URI . '/assets/js/navigation.js',
		array(),
		JT_THEME_VERSION,
		true
	);

	wp_localize_script(
		'jt-collections-navigation',
		'jtThemeData',
		array(
			'homeUrl'     => esc_url( home_url( '/' ) ),
			'shopUrl'     => esc_url( home_url( '/shop/' ) ),
			'cartUrl'     => esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ),
			'checkoutUrl' => esc_url( function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' ) ),
			'ajaxUrl'     => esc_url( admin_url( 'admin-ajax.php' ) ),
			'restUrl'     => esc_url( rest_url( 'jt/v1/' ) ),
			'nonce'       => wp_create_nonce( 'wp_rest' ),
			'wcActive'    => class_exists( 'WooCommerce' ),
			'initialCart' => function_exists( 'jt_wc_cart_payload' ) ? jt_wc_cart_payload() : array( 'items' => array(), 'count' => 0, 'subtotal' => 0 ),
			'currency'    => 'PKR',
			'pkStates'    => jt_get_pakistan_states_cities(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'jt_collections_enqueue_assets' );
