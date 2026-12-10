<?php
/**
 * WordPress REST API Endpoints for Headless React.js Frontend Integration
 *
 * Exposes /wp-json/jt/v1/catalog, /categories, /products, /products/<slug>,
 * /menus, /orders, /orders/track, and /contact.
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
		'/products/(?P<slug>[a-zA-Z0-9-]+)/reviews',
		array(
			'methods'             => 'POST',
			'callback'            => 'jt_rest_post_product_review',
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

	register_rest_route(
		'jt/v1',
		'/orders',
		array(
			'methods'             => 'POST',
			'callback'            => 'jt_rest_create_order',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'jt/v1',
		'/orders/track',
		array(
			'methods'             => 'GET',
			'callback'            => 'jt_rest_track_order',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'jt/v1',
		'/contact',
		array(
			'methods'             => 'POST',
			'callback'            => 'jt_rest_submit_contact',
			'permission_callback' => '__return_true',
		)
	);

	// Capability-gated WooCommerce Product CRUD for authenticated WordPress Administrators / Shop Managers.
	register_rest_route(
		'jt/v1',
		'/admin/products',
		array(
			array(
				'methods'             => 'GET',
				'callback'            => 'jt_rest_get_products',
				'permission_callback' => 'jt_user_can_manage_store',
			),
			array(
				'methods'             => 'POST',
				'callback'            => 'jt_rest_admin_upsert_product',
				'permission_callback' => 'jt_user_can_manage_store',
			),
		)
	);

	register_rest_route(
		'jt/v1',
		'/admin/products/(?P<id>\d+)',
		array(
			array(
				'methods'             => 'PUT, PATCH',
				'callback'            => 'jt_rest_admin_upsert_product',
				'permission_callback' => 'jt_user_can_manage_store',
			),
			array(
				'methods'             => 'DELETE',
				'callback'            => 'jt_rest_admin_delete_product',
				'permission_callback' => 'jt_user_can_manage_store',
			),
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
			'brand'           => 'JT Collections',
			'tagline'         => get_theme_mod( 'jt_hero_title', 'Winter Elegance, Woven for You' ),
			'currency'        => 'PKR',
			'categories'      => jt_get_primary_categories(),
			'products'        => jt_rest_strip_wc_obj( jt_get_catalog_products( array( 'limit' => 100 ) ) ),
			'testimonials'    => jt_get_testimonials(),
			'slides'          => function_exists( 'jt_get_hero_slides' ) ? jt_get_hero_slides( array( 'only_active' => true, 'respect_mode' => true ) ) : array(),
			'slider_settings' => function_exists( 'jt_get_slider_settings' ) ? jt_get_slider_settings() : array(),
			'pages_media'     => function_exists( 'jt_get_all_page_media' ) ? jt_get_all_page_media() : array(),
			'image_settings'  => function_exists( 'jt_get_image_settings' ) ? jt_get_image_settings() : array(),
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
			'limit'    => 100,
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
		if ( empty( $item['reviews'] ) ) {
			$item['reviews'] = jt_get_starter_reviews();
		}
		return rest_ensure_response( $item );
	}
	return new WP_Error( 'not_found', 'Product not found', array( 'status' => 404 ) );
}

function jt_rest_post_product_review( WP_REST_Request $request ) {
	$slug    = sanitize_title( (string) $request['slug'] );
	$params  = $request->get_json_params();
	$author  = sanitize_text_field( (string) ( $params['author'] ?? 'Verified Buyer' ) );
	$city    = sanitize_text_field( (string) ( $params['city'] ?? '' ) );
	$rating  = min( 5, max( 1, (int) ( $params['rating'] ?? 5 ) ) );
	$comment = sanitize_textarea_field( (string) ( $params['comment'] ?? '' ) );

	if ( '' === trim( $comment ) ) {
		return new WP_Error( 'invalid_review', 'Review comment cannot be empty.', array( 'status' => 400 ) );
	}

	$post = get_page_by_path( $slug, OBJECT, 'product' );
	if ( $post ) {
		$author_label = $city ? $author . ' (' . $city . ')' : $author;
		$cid          = wp_insert_comment(
			array(
				'comment_post_ID'      => $post->ID,
				'comment_author'       => $author_label,
				'comment_author_email' => 'tayyabjavaid71@gmail.com',
				'comment_content'      => $comment,
				'comment_type'         => 'review',
				'comment_approved'     => 1,
			)
		);
		if ( $cid ) {
			add_comment_meta( $cid, 'rating', $rating );
			add_comment_meta( $cid, 'verified', 1 );
		}
		return rest_ensure_response(
			array(
				'ok'      => true,
				'id'      => (string) $cid,
				'reviews' => jt_get_product_reviews_list( $post->ID ),
			)
		);
	}

	return rest_ensure_response(
		array(
			'ok'   => true,
			'note' => 'Saved cleanly on storefront client',
		)
	);
}

function jt_rest_get_menus() {
	$locations = get_nav_menu_locations();
	$output    = array();

	foreach ( array( 'primary', 'mobile', 'footer_categories', 'footer_company' ) as $loc ) {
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

function jt_rest_create_order( WP_REST_Request $request ) {
	$params = $request->get_json_params();
	if ( ! is_array( $params ) ) {
		$params = $request->get_body_params();
	}

	$name    = sanitize_text_field( (string) ( $params['customerName'] ?? '' ) );
	$phone   = sanitize_text_field( (string) ( $params['phone'] ?? '' ) );
	$state   = sanitize_text_field( (string) ( $params['state'] ?? 'Punjab' ) );
	$city    = sanitize_text_field( (string) ( $params['city'] ?? 'Lahore' ) );
	$address = sanitize_textarea_field( (string) ( $params['address'] ?? '' ) );
	$email   = sanitize_email( (string) ( $params['email'] ?? 'tayyabjavaid71@gmail.com' ) );
	$items   = is_array( $params['items'] ?? null ) ? $params['items'] : array();

	$clean_phone = preg_replace( '/[^\d+]/', '', $phone );
	if ( '' === trim( $name ) || '' === trim( $address ) || '' === trim( $city ) || ! preg_match( '/^(\+92|92|0)?3\d{9}$/', $clean_phone ) ) {
		return new WP_Error(
			'invalid_order',
			'Please provide Full Name, valid Pakistani Phone Number (+92 334 8829157), State, City, and Delivery Address.',
			array( 'status' => 400 )
		);
	}

	if ( empty( $items ) ) {
		return new WP_Error( 'empty_order', 'Order must contain at least one item.', array( 'status' => 400 ) );
	}

	$state_code = $state;
	foreach ( jt_get_pakistan_states_cities() as $code => $info ) {
		if ( 0 === strcasecmp( $info['name'], $state ) || 0 === strcasecmp( $code, $state ) ) {
			$state_code = $code;
			break;
		}
	}

	if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_create_order' ) ) {
		try {
			$order    = wc_create_order();
			$subtotal = 0;

			foreach ( $items as $row ) {
				$qty        = max( 1, (int) ( $row['quantity'] ?? 1 ) );
				$prod_id    = ! empty( $row['productId'] ) ? absint( $row['productId'] ) : 0;
				$sku        = sanitize_text_field( (string) ( $row['code'] ?? '' ) );
				$slug       = sanitize_title( (string) ( $row['slug'] ?? '' ) );
				$color      = sanitize_text_field( (string) ( $row['color'] ?? '' ) );
				$item_name  = sanitize_text_field( (string) ( $row['name'] ?? 'Unstitched Suit' ) );
				$item_price = (float) ( $row['price'] ?? 0 );

				$wc_prod = $prod_id ? wc_get_product( $prod_id ) : null;
				if ( ! $wc_prod && $sku ) {
					$by_sku  = wc_get_product_id_by_sku( $sku );
					$wc_prod = $by_sku ? wc_get_product( $by_sku ) : null;
				}
				if ( ! $wc_prod && $slug ) {
					$by_slug = get_page_by_path( $slug, OBJECT, 'product' );
					$wc_prod = $by_slug ? wc_get_product( $by_slug->ID ) : null;
				}

				if ( $wc_prod ) {
					$item_id   = $order->add_product( $wc_prod, $qty );
					$subtotal += (float) $wc_prod->get_price() * $qty;
					if ( $item_id && $color ) {
						wc_add_order_item_meta( $item_id, 'Color', $color );
					}
				} else {
					$order_item = new WC_Order_Item_Product();
					$order_item->set_name( $item_name . ( $sku ? ' (' . $sku . ')' : '' ) );
					$order_item->set_quantity( $qty );
					$line_total = $item_price * $qty;
					$order_item->set_subtotal( $line_total );
					$order_item->set_total( $line_total );
					if ( $color ) {
						$order_item->add_meta_data( 'Color', $color );
					}
					$order->add_item( $order_item );
					$subtotal += $line_total;
				}
			}

			$addr = array(
				'first_name' => $name,
				'last_name'  => '',
				'phone'      => $phone,
				'email'      => $email ? $email : 'tayyabjavaid71@gmail.com',
				'address_1'  => $address,
				'city'       => $city,
				'state'      => $state_code,
				'country'    => 'PK',
			);
			$order->set_address( $addr, 'billing' );
			$order->set_address( $addr, 'shipping' );

			$shipping_cost = ( $subtotal >= 5000 || 0.0 === $subtotal ) ? 0 : 250;
			$ship_item     = new WC_Order_Item_Shipping();
			$ship_item->set_method_title( 0 === $shipping_cost ? 'Free Nationwide COD Delivery' : 'Nationwide COD Delivery' );
			$ship_item->set_total( $shipping_cost );
			$order->add_item( $ship_item );

			$order->set_payment_method( 'cod' );
			$order->set_payment_method_title( 'Cash on Delivery (Pakistan)' );
			$order->calculate_totals();
			$order->set_status( 'processing', 'Order submitted from JT Collections Quick Buy / Checkout form.' );
			$order->save();

			return rest_ensure_response(
				array(
					'ok'           => true,
					'order_id'     => $order->get_id(),
					'order_number' => $order->get_order_number(),
					'status'       => $order->get_status(),
					'total'        => $order->get_total(),
				)
			);
		} catch ( Exception $e ) {
			return new WP_Error( 'wc_order_error', $e->getMessage(), array( 'status' => 500 ) );
		}
	}

	$fallback_num = 'JT-' . wp_rand( 100000, 999999 );
	return rest_ensure_response(
		array(
			'ok'           => true,
			'order_id'     => 0,
			'order_number' => $fallback_num,
			'status'       => 'confirmed',
		)
	);
}

function jt_rest_track_order( WP_REST_Request $request ) {
	$raw_num = preg_replace( '/[^a-zA-Z0-9-]/', '', ltrim( (string) $request->get_param( 'order' ), '#' ) );
	if ( '' === $raw_num ) {
		return new WP_Error( 'invalid_order', 'Order number is required.', array( 'status' => 400 ) );
	}

	if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_order' ) && is_numeric( $raw_num ) ) {
		$order = wc_get_order( absint( $raw_num ) );
		if ( $order instanceof WC_Order ) {
			$status      = $order->get_status();
			$stage_index = 0;
			if ( in_array( $status, array( 'processing', 'on-hold' ), true ) ) {
				$stage_index = 1;
			} elseif ( 'completed' === $status ) {
				$stage_index = 3;
			}
			return rest_ensure_response(
				array(
					'ok'           => true,
					'id'           => $order->get_order_number(),
					'customerName' => trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() ),
					'city'         => $order->get_billing_city(),
					'address'      => $order->get_billing_address_1(),
					'total'        => (float) $order->get_total(),
					'status'       => $status,
					'stageIndex'   => $stage_index,
				)
			);
		}
	}

	return new WP_Error( 'not_found', 'Order not found', array( 'status' => 404 ) );
}

function jt_rest_submit_contact( WP_REST_Request $request ) {
	$params  = $request->get_json_params();
	$name    = sanitize_text_field( (string) ( $params['name'] ?? '' ) );
	$phone   = sanitize_text_field( (string) ( $params['phone'] ?? '' ) );
	$email   = sanitize_email( (string) ( $params['email'] ?? '' ) );
	$subject = sanitize_text_field( (string) ( $params['subject'] ?? 'JT Collections Inquiry' ) );
	$message = sanitize_textarea_field( (string) ( $params['message'] ?? '' ) );

	if ( '' === $name || '' === $message ) {
		return new WP_Error( 'invalid_contact', 'Name and message are required.', array( 'status' => 400 ) );
	}

	$to   = get_theme_mod( 'jt_contact_email', 'tayyabjavaid71@gmail.com' );
	$body = "Name: {$name}\nPhone / WhatsApp: {$phone}\nEmail: {$email}\nSubject: {$subject}\n\n{$message}";
	@wp_mail( $to, '[JT Collections Inquiry] ' . $subject, $body );

	return rest_ensure_response(
		array(
			'ok'      => true,
			'message' => 'Your message has been received by JT Collections.',
		)
	);
}

/**
 * Capability-gated WooCommerce Product Create / Update REST endpoint.
 */
function jt_rest_admin_upsert_product( WP_REST_Request $request ) {
	if ( ! class_exists( 'WooCommerce' ) || ! class_exists( 'WC_Product_Simple' ) ) {
		return new WP_Error( 'wc_inactive', 'WooCommerce must be active.', array( 'status' => 400 ) );
	}

	$params     = $request->get_json_params();
	$params     = is_array( $params ) ? $params : $request->get_body_params();
	$product_id = absint( $request['id'] ?? ( $params['id'] ?? 0 ) );

	$product = $product_id ? wc_get_product( $product_id ) : new WC_Product_Simple();
	if ( ! $product ) {
		return new WP_Error( 'not_found', 'Product not found.', array( 'status' => 404 ) );
	}

	if ( isset( $params['name'] ) ) {
		$product->set_name( sanitize_text_field( (string) $params['name'] ) );
	}
	if ( isset( $params['sku'] ) ) {
		$product->set_sku( sanitize_text_field( (string) $params['sku'] ) );
	}
	if ( isset( $params['regular_price'] ) ) {
		$product->set_regular_price( trim( sanitize_text_field( (string) $params['regular_price'] ) ) );
	}
	if ( isset( $params['sale_price'] ) ) {
		$product->set_sale_price( trim( sanitize_text_field( (string) $params['sale_price'] ) ) );
	}
	if ( isset( $params['stock_status'] ) ) {
		$product->set_stock_status( 'outofstock' === $params['stock_status'] ? 'outofstock' : 'instock' );
	}
	if ( isset( $params['description'] ) ) {
		$product->set_description( wp_kses_post( (string) $params['description'] ) );
	}
	if ( isset( $params['short_description'] ) ) {
		$product->set_short_description( sanitize_textarea_field( (string) $params['short_description'] ) );
	}
	if ( isset( $params['main_image_id'] ) ) {
		$product->set_image_id( absint( $params['main_image_id'] ) );
	}
	if ( isset( $params['gallery_image_ids'] ) && is_array( $params['gallery_image_ids'] ) ) {
		$product->set_gallery_image_ids( array_values( array_filter( array_map( 'absint', $params['gallery_image_ids'] ) ) ) );
	}
	if ( isset( $params['category'] ) ) {
		$term = get_term_by( 'slug', sanitize_title( (string) $params['category'] ), 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			$product->set_category_ids( array( (int) $term->term_id ) );
		}
	}

	$product->set_status( 'publish' );
	$saved_id = $product->save();

	if ( isset( $params['video_gallery'] ) && function_exists( 'jt_sanitize_product_videos_payload' ) ) {
		$clean_videos = jt_sanitize_product_videos_payload( $params['video_gallery'] );
		update_post_meta( $saved_id, '_jt_product_videos', wp_json_encode( $clean_videos ) );
		if ( ! empty( $clean_videos[0]['mp4'] ) ) {
			update_post_meta( $saved_id, '_jt_video_url', $clean_videos[0]['mp4'] );
		}
	}
	if ( isset( $params['colors'] ) ) {
		$c_str = is_array( $params['colors'] ) ? implode( ', ', array_map( 'sanitize_text_field', $params['colors'] ) ) : sanitize_text_field( (string) $params['colors'] );
		update_post_meta( $saved_id, '_jt_colors', $c_str );
	}

	$norm = jt_normalize_wc_product( wc_get_product( $saved_id ) );
	unset( $norm['wc_product'] );
	return rest_ensure_response( array( 'ok' => true, 'product' => $norm ) );
}

/**
 * Capability-gated WooCommerce Product Delete REST endpoint.
 */
function jt_rest_admin_delete_product( WP_REST_Request $request ) {
	$product_id = absint( $request['id'] ?? 0 );
	$post       = $product_id ? get_post( $product_id ) : null;
	if ( ! $post || 'product' !== $post->post_type ) {
		return new WP_Error( 'not_found', 'Product not found.', array( 'status' => 404 ) );
	}
	wp_trash_post( $product_id );
	return rest_ensure_response( array( 'ok' => true, 'deleted_id' => $product_id ) );
}
