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
	// Editorial Playfair Display + Inter typography pairing matching React Vite storefront.
	wp_enqueue_style(
		'jt-google-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,500;1,600&display=swap',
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

	// Dynamic Customizer colors (Navy #071F35 & Gold #C99A45) + Image Framing settings.
	$primary_color = get_theme_mod( 'jt_primary_color', '#071F35' );
	$gold_color    = get_theme_mod( 'jt_gold_color', '#C99A45' );
	$img_cfg       = function_exists( 'jt_get_image_settings' )
		? jt_get_image_settings()
		: array(
			'productFit'        => 'contain',
			'mobileProductFit'  => 'contain',
			'categoryFit'       => 'contain',
			'galleryFit'        => 'contain',
			'aspectRatio'       => '3 / 4',
			'mobileAspectRatio' => '3 / 4',
			'alignment'         => 'center center',
			'framePadding'      => '0px',
			'cardGap'           => '20px',
		);

	$inline_css = sprintf(
		':root { --jt-primary: %s; --jt-gold: %s; --jt-img-fit: %s; --jt-img-mobile-fit: %s; --jt-cat-img-fit: %s; --jt-gallery-fit: %s; --jt-img-ratio: %s; --jt-img-mobile-ratio: %s; --jt-img-align: %s; --jt-frame-pad: %s; --jt-card-gap: %s; }',
		esc_attr( $primary_color ),
		esc_attr( $gold_color ),
		esc_attr( $img_cfg['productFit'] ),
		esc_attr( $img_cfg['mobileProductFit'] ),
		esc_attr( $img_cfg['categoryFit'] ),
		esc_attr( $img_cfg['galleryFit'] ),
		esc_attr( $img_cfg['aspectRatio'] ),
		esc_attr( $img_cfg['mobileAspectRatio'] ),
		esc_attr( $img_cfg['alignment'] ),
		esc_attr( $img_cfg['framePadding'] ),
		esc_attr( $img_cfg['cardGap'] )
	);
	wp_add_inline_style( 'jt-collections-theme', $inline_css );

	wp_enqueue_script(
		'jt-collections-navigation',
		JT_THEME_URI . '/assets/js/navigation.js',
		array(),
		JT_THEME_VERSION,
		true
	);

	$catalog_mini = array();
	if ( function_exists( 'jt_get_catalog_products' ) ) {
		foreach ( jt_get_catalog_products( array( 'limit' => 50 ) ) as $item ) {
			$catalog_mini[ $item['slug'] ] = array(
				'id'       => $item['id'],
				'code'     => $item['code'],
				'slug'     => $item['slug'],
				'name'     => $item['name'],
				'category' => $item['category'],
				'pieces'   => $item['pieces'],
				'price'    => $item['price'],
				'regular'  => $item['regular_price'] ?? null,
				'image'    => $item['image_urls'][0] ?? '',
				'url'      => $item['product_url'],
				'inStock'  => ! empty( $item['in_stock'] ),
				'color'    => $item['colors'][0] ?? 'As Shown',
			);
		}
	}

	wp_localize_script(
		'jt-collections-navigation',
		'jtThemeData',
		array(
			'homeUrl'       => esc_url( home_url( '/' ) ),
			'shopUrl'       => esc_url( home_url( '/shop/' ) ),
			'cartUrl'       => esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ),
			'checkoutUrl'   => esc_url( function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' ) ),
			'wishlistUrl'   => esc_url( home_url( '/wishlist/' ) ),
			'trackOrderUrl' => esc_url( home_url( '/track-order/' ) ),
			'ajaxUrl'       => esc_url( admin_url( 'admin-ajax.php' ) ),
			'restUrl'       => esc_url( rest_url( 'jt/v1/' ) ),
			'nonce'         => wp_create_nonce( 'wp_rest' ),
			'wcActive'      => class_exists( 'WooCommerce' ),
			'initialCart'   => function_exists( 'jt_wc_cart_payload' ) ? jt_wc_cart_payload() : array( 'items' => array(), 'count' => 0, 'subtotal' => 0 ),
			'catalogMap'    => $catalog_mini,
			'currency'      => 'PKR',
			'pkStates'      => jt_get_pakistan_states_cities(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'jt_collections_enqueue_assets' );
