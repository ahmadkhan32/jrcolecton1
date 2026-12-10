<?php
/**
 * WordPress REST API Endpoints for Homepage Hero Slider
 *
 * Exposes /wp-json/jt/v1/slider safely to the React JSX frontend.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jt_register_slider_rest_routes() {
	register_rest_route(
		'jt/v1',
		'/slider',
		array(
			'methods'             => 'GET',
			'callback'            => 'jt_rest_get_slider',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'jt_register_slider_rest_routes' );

function jt_rest_get_slider() {
	$settings = jt_get_slider_settings();
	$slides   = jt_get_hero_slides(
		array(
			'only_active'  => true,
			'respect_mode' => true,
		)
	);

	return rest_ensure_response(
		array(
			'settings' => $settings,
			'slides'   => $slides,
			'total'    => count( $slides ),
		)
	);
}
