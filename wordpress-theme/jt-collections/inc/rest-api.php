<?php
/**
 * WordPress REST API Endpoints for Headless React.js Frontend Integration
 *
 * Exposes /wp-json/jt/v1/catalog, /categories, /products, /products/<slug>, and /menus
 * so the React.js storefront can sync live WordPress Appearance Menus & WooCommerce catalog.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jt_register_rest_routes() {
	register_rest_route(
		'jt/v1',
		'/catalog',
		array(
			'methods'             => 'GET',
			'callback'            => 'jt_rest_get_catalog',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'jt/v1',
		'/categories',
		array(
			'methods'             => 'GET',
			'callback'            => 'jt_rest_get_categories',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'jt/v1',
		'/products',
		array(
			'methods'             => 'GET',
			'callback'            => 'jt_rest_get_products',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'jt/v1',
		'/products/(?P<slug>[a-zA-Z0-9-]+)',
		array(
			'methods'             => 'GET',
			'callback'            => 'jt_rest_get_single_product',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'jt/v1',
		'/menus',
		array(
			'methods'             => 'GET',
			'callback'            => 'jt_rest_get_menus',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'jt_register_rest_routes' );

function jt_rest_cors_headers() {
	remove_filter( 'rest_pre_serve_request', 'rest_send_cors_headers' );
	add_filter(
		'rest_pre_serve_request',
		function ( $value ) {
			header( 'Access-Control-Allow-Origin: *' );
			header( 'Access-Control-Allow-Methods: GET, POST, OPTIONS' );
			header( 'Access-Control-Allow-Headers: Content-Type, Authorization' );
			return $value;
		}
	);
}
add_action( 'rest_api_init', 'jt_rest_cors_headers', 15 );

function jt_rest_strip_wc_obj( $products ) {
	return array_map(
		function ( $item ) {
			unset( $item['wc_product'] );
			return $item;
		},
		$products
	);
}

function jt_rest_get_catalog() {
	return rest_ensure_response(
		array(
			'brand'        => 'JT Collections',
			'tagline'      => get_theme_mod( 'jt_hero_title', 'Your Identity, Our Design' ),
			'currency'     => 'PKR',
			'categories'   => jt_get_primary_categories(),
			'products'     => jt_rest_strip_wc_obj( jt_get_catalog_products( array( 'limit' => 50 ) ) ),
			'testimonials' => jt_get_testimonials(),
		)
	);
}

function jt_rest_get_categories() {
	return rest_ensure_response( jt_get_primary_categories() );
}

function jt_rest_get_products( WP_REST_Request $request ) {
	$category = sanitize_text_field( (string) $request->get_param( 'category' ) );
	$filter   = sanitize_text_field( (string) $request->get_param( 'filter' ) );
	$search   = sanitize_text_field( (string) $request->get_param( 'search' ) );

	$items = jt_get_catalog_products(
		array(
			'category' => $category,
			'filter'   => $filter,
			'search'   => $search,
			'limit'    => 50,
		)
	);
	return rest_ensure_response( jt_rest_strip_wc_obj( $items ) );
}

function jt_rest_get_single_product( WP_REST_Request $request ) {
	$slug = sanitize_title( (string) $request['slug'] );

	if ( class_exists( 'WooCommerce' ) ) {
		$post = get_page_by_path( $slug, OBJECT, 'product' );
		if ( $post ) {
			$wc_prod = wc_get_product( $post->ID );
			if ( $wc_prod ) {
				$data = jt_normalize_wc_product( $wc_prod );
				unset( $data['wc_product'] );
				return rest_ensure_response( $data );
			}
		}
	}

	$item = jt_get_starter_product_by_slug( $slug );
	if ( $item ) {
		return rest_ensure_response( $item );
	}
	return new WP_Error( 'not_found', 'Product not found', array( 'status' => 404 ) );
}

function jt_rest_get_menus() {
	$locations = get_nav_menu_locations();
	$output    = array();

	foreach ( array( 'primary', 'mobile', 'footer_categories', 'footer_company', 'footer_support' ) as $loc ) {
		if ( empty( $locations[ $loc ] ) ) {
			continue;
		}
		$items = wp_get_nav_menu_items( $locations[ $loc ] );
		if ( ! $items ) {
			continue;
		}
		$tree = array();
		$map  = array();
		foreach ( $items as $item ) {
			$node = array(
				'id'       => (int) $item->ID,
				'title'    => $item->title,
				'url'      => $item->url,
				'parent'   => (int) $item->menu_item_parent,
				'children' => array(),
			);
			$map[ $node['id'] ] = $node;
		}
		foreach ( $map as $id => &$node ) {
			if ( $node['parent'] && isset( $map[ $node['parent'] ] ) ) {
				$map[ $node['parent'] ]['children'][] = &$node;
			} else {
				$tree[] = &$node;
			}
		}
		$output[ $loc ] = $tree;
	}

	if ( empty( $output['primary'] ) ) {
		$output['primary'] = jt_get_default_nav_structure();
	}

	return rest_ensure_response( $output );
}
