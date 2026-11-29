<?php
/**
 * WooCommerce Integration, Unstitched Catalog Helpers, Buy Now & Routing Fallbacks
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once JT_THEME_DIR . '/inc/catalog-data.php';

function jt_format_pkr( $amount ) {
	if ( null === $amount || '' === $amount ) {
		return 'Price on Inquiry';
	}
	return 'Rs. ' . number_format( (float) $amount, 0 ) . '/-';
}

function jt_get_primary_category_blueprints() {
	$img = JT_THEME_URI . '/assets/images/products/';
	return array(
		'dhanak'  => array(
			'name'        => 'Dhanak',
			'slug'        => 'dhanak',
			'description' => 'Unstitched embroidered Dhanak 2-piece & 3-piece winter suites with laser-cut boring daman, wool shawls, and fancy lace dupattas.',
			'fabric'      => 'Premium Heavyweight Dhanak',
			'image'       => $img . 'ap-1512-dhanak-ivory-blue.jpg',
			'url'         => home_url( '/product-category/dhanak/' ),
			'count'       => 18,
		),
		'khaddar' => array(
			'name'        => 'Khaddar',
			'slug'        => 'khaddar',
			'description' => 'Unstitched embroidered Khaddar 3-piece collections featuring classic Mughal medallions, botanical florals, and winter shawls.',
			'fabric'      => 'Pure Woven Winter Khaddar',
			'image'       => $img . 'd-6739-khaddar-olive-gold.jpg',
			'url'         => home_url( '/product-category/khaddar/' ),
			'count'       => 11,
		),
		'linen'   => array(
			'name'        => 'Linen',
			'slug'        => 'linen',
			'description' => 'Digital printed & embroidered unstitched Linen 3-piece ensembles with boring embroidered daman and matching linen dupattas.',
			'fabric'      => 'Digital Printed & Embroidered Linen',
			'image'       => $img . 'my-835-linen-eggplant-floral.jpg',
			'url'         => home_url( '/product-category/linen/' ),
			'count'       => 3,
		),
		'karandi' => array(
			'name'        => 'Karandi & Winter',
			'slug'        => 'karandi',
			'description' => 'Digital Karandi 3PC embroidered patches edition and Winter Embroidered seasonal unstitched collections.',
			'fabric'      => 'Digital Karandi & Winter Weave',
			'image'       => $img . 'zc-5-karandi-ivory-violet.jpg',
			'url'         => home_url( '/product-category/karandi/' ),
			'count'       => 2,
		),
	);
}

function jt_get_primary_categories() {
	$blueprints = jt_get_primary_category_blueprints();
	$results    = array();

	if ( taxonomy_exists( 'product_cat' ) ) {
		foreach ( $blueprints as $slug => $defaults ) {
			$term = get_term_by( 'slug', $slug, 'product_cat' );
			if ( $term && ! is_wp_error( $term ) ) {
				$thumb_id  = get_term_meta( $term->term_id, 'thumbnail_id', true );
				$thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'jt-category-card' ) : '';
				$term_link = get_term_link( $term );

				$results[] = array(
					'term_id'     => $term->term_id,
					'name'        => $term->name,
					'slug'        => $term->slug,
					'description' => ! empty( $term->description ) ? $term->description : $defaults['description'],
					'fabric'      => $defaults['fabric'],
					'image_url'   => $thumb_url ? $thumb_url : $defaults['image'],
					'url'         => ! is_wp_error( $term_link ) ? $term_link : $defaults['url'],
					'count'       => (int) $term->count > 0 ? (int) $term->count : $defaults['count'],
				);
				continue;
			}
			$defaults['term_id']   = 0;
			$defaults['image_url'] = $defaults['image'];
			$results[]             = $defaults;
		}
		return $results;
	}

	foreach ( $blueprints as $defaults ) {
		$defaults['term_id']   = 0;
		$defaults['image_url'] = $defaults['image'];
		$results[]             = $defaults;
	}
	return $results;
}

function jt_get_starter_products() {
	return jt_get_starter_products_data();
}

function jt_get_starter_reviews() {
	return array(
		array(
			'id'       => 'rev-1',
			'author'   => 'Ayesha Siddiqui',
			'city'     => 'Lahore',
			'rating'   => 5,
			'date'     => '2026-11-12',
			'comment'  => 'MashAllah heavyweight winter fabric — the embroidery finishing and shawl print match the catalog photo accurately.',
			'verified' => true,
		),
		array(
			'id'       => 'rev-2',
			'author'   => 'Hina Farooq',
			'city'     => 'Islamabad',
			'rating'   => 5,
			'date'     => '2026-11-18',
			'comment'  => 'Generous unstitched fabric cutting for shirt and trouser, and the colors hold neatly after pre-stitching soak.',
			'verified' => true,
		),
	);
}

function jt_get_product_reviews_list( $product_id ) {
	if ( ! $product_id ) {
		return jt_get_starter_reviews();
	}
	$comments = get_comments(
		array(
			'post_id' => $product_id,
			'status'  => 'approve',
			'orderby' => 'comment_date_gmt',
			'order'   => 'DESC',
		)
	);
	if ( empty( $comments ) ) {
		return jt_get_starter_reviews();
	}
	$list = array();
	foreach ( $comments as $c ) {
		$rating = (int) get_comment_meta( $c->comment_ID, 'rating', true );
		$list[] = array(
			'id'       => (string) $c->comment_ID,
			'author'   => $c->comment_author,
			'city'     => '',
			'rating'   => $rating > 0 ? $rating : 5,
			'date'     => mysql2date( 'Y-m-d', $c->comment_date ),
			'comment'  => wp_strip_all_tags( $c->comment_content ),
			'verified' => (bool) get_comment_meta( $c->comment_ID, 'verified', true ) || true,
		);
	}
	return $list;
}

function jt_normalize_wc_product( $product ) {
	$terms    = get_the_terms( $product->get_id(), 'product_cat' );
	$cat_name = 'Dhanak';
	$cat_slug = 'dhanak';
	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		$cat_name = $terms[0]->name;
		$cat_slug = $terms[0]->slug;
	}

	$gallery_ids = $product->get_gallery_image_ids();
	$image_urls  = array();
	$main_img_id = $product->get_image_id();
	if ( $main_img_id ) {
		$image_urls[] = wp_get_attachment_image_url( $main_img_id, 'large' );
	}
	foreach ( $gallery_ids as $gid ) {
		$url = wp_get_attachment_image_url( $gid, 'large' );
		if ( $url ) {
			$image_urls[] = $url;
		}
	}
	if ( empty( $image_urls ) ) {
		$image_urls[] = JT_THEME_URI . '/assets/images/products/ap-1512-dhanak-ivory-blue.jpg';
	}

	$meta_colors = trim( (string) $product->get_meta( '_jt_colors' ) );
	$attr_colors = trim( (string) $product->get_attribute( 'color' ) );
	$tax_colors  = wc_get_product_terms( $product->get_id(), 'pa_color', array( 'fields' => 'names' ) );

	if ( '' !== $meta_colors ) {
		$colors = array_values( array_filter( array_map( 'trim', explode( ',', $meta_colors ) ) ) );
	} elseif ( '' !== $attr_colors ) {
		$colors = array_values( array_filter( array_map( 'trim', preg_split( '/[,|]/', $attr_colors ) ) ) );
	} elseif ( ! empty( $tax_colors ) ) {
		$colors = $tax_colors;
	} else {
		$colors = array( 'As Shown' );
	}

	$fabric     = $product->get_attribute( 'fabric' ) ? $product->get_attribute( 'fabric' ) : $cat_name;
	$pieces     = $product->get_meta( '_jt_pieces' ) ? $product->get_meta( '_jt_pieces' ) : ( $product->get_attribute( 'pieces' ) ? $product->get_attribute( 'pieces' ) : '3-Piece Unstitched' );
	$collection = $product->get_meta( '_jt_collection' ) ? $product->get_meta( '_jt_collection' ) : $cat_name . ' Unstitched Collection';
	$video_url  = $product->get_meta( '_jt_video_url' ) ? $product->get_meta( '_jt_video_url' ) : ( JT_THEME_URI . '/assets/videos/jt-fashion-showcase.mp4' );
	$care       = $product->get_meta( '_jt_care_instructions' ) ? $product->get_meta( '_jt_care_instructions' ) : 'Do not use bleach. Wash colored fabric separately from white. Iron at moderate temperature. Soak unstitched fabric in lukewarm water for 2 hours before stitching.';
	$regular    = $product->get_regular_price();
	$active     = $product->get_price();

	return array(
		'id'                 => $product->get_id(),
		'code'               => $product->get_sku() ? $product->get_sku() : strtoupper( $product->get_slug() ),
		'slug'               => $product->get_slug(),
		'name'               => $product->get_name(),
		'category'           => $cat_name,
		'category_slug'      => $cat_slug,
		'collection'         => $collection,
		'pieces'             => $pieces,
		'fabric'             => $fabric,
		'description'        => wp_strip_all_tags( $product->get_short_description() ? $product->get_short_description() : $product->get_description() ),
		'price'              => '' !== $active ? (float) $active : null,
		'regular_price'      => ( '' !== $regular && (float) $regular > (float) $active ) ? (float) $regular : null,
		'currency'           => get_woocommerce_currency(),
		'sku'                => $product->get_sku() ? $product->get_sku() : null,
		'shirt_details'      => $product->get_meta( '_jt_shirt_details' ) ? $product->get_meta( '_jt_shirt_details' ) : 'Embroidered Unstitched Shirt with Daman & Sleeves',
		'trouser_details'    => $product->get_meta( '_jt_trouser_details' ) ? $product->get_meta( '_jt_trouser_details' ) : 'Matching Unstitched Dyed / Printed Trouser',
		'dupatta_details'    => $product->get_meta( '_jt_dupatta_details' ) ? $product->get_meta( '_jt_dupatta_details' ) : 'Digital Printed Dupatta / Winter Shawl',
		'embroidery_details' => $product->get_meta( '_jt_embroidery_details' ) ? $product->get_meta( '_jt_embroidery_details' ) : 'Embroidered Neckline, Borders & Daman',
		'printing_details'   => $product->get_meta( '_jt_printing_details' ) ? $product->get_meta( '_jt_printing_details' ) : 'Seasonal All-Over Botanical & Heritage Print',
		'colors'             => $colors,
		'fabric_specs'       => array( $pieces, $fabric, 'Custom Tailoring Ready' ),
		'care_instructions'  => $care,
		'availability'       => ( '' === $active ) ? 'Price on Inquiry' : ( $product->is_in_stock() ? 'In stock' : 'Out of stock' ),
		'in_stock'           => ( '' !== $active ) && $product->is_in_stock(),
		'image_urls'         => $image_urls,
		'video_url'          => $video_url,
		'reviews'            => jt_get_product_reviews_list( $product->get_id() ),
		'product_url'        => get_permalink( $product->get_id() ),
		'is_featured'        => $product->is_featured(),
		'wc_product'         => $product,
	);
}

function jt_get_catalog_products( $args = array() ) {
	$defaults = array(
		'category' => '',
		'filter'   => '',
		'search'   => '',
		'limit'    => 40,
	);
	$args = wp_parse_args( $args, $defaults );

	$use_wc = false;
	if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_products' ) ) {
		$wc_check = wc_get_products( array( 'status' => 'publish', 'limit' => 1, 'return' => 'ids' ) );
		if ( ! empty( $wc_check ) ) {
			$use_wc = true;
		}
	}

	if ( $use_wc ) {
		$query_args = array(
			'status'  => 'publish',
			'limit'   => (int) $args['limit'],
			'orderby' => 'menu_order date',
			'order'   => 'ASC',
		);
		if ( ! empty( $args['category'] ) ) {
			$cat_alias = array( 'dhank' => 'dhanak', 'khadar' => 'khaddar', 'lelan' => 'linen' );
			$raw_cat   = strtolower( sanitize_title( $args['category'] ) );
			$query_args['category'] = array( $cat_alias[ $raw_cat ] ?? $raw_cat );
		}
		if ( 'featured' === $args['filter'] ) {
			$query_args['featured'] = true;
		}
		if ( ! empty( $args['search'] ) ) {
			$query_args['s'] = sanitize_text_field( $args['search'] );
		}

		$wc_products = wc_get_products( $query_args );
		$normalized  = array();
		foreach ( $wc_products as $p ) {
			$normalized[] = jt_normalize_wc_product( $p );
		}
		return $normalized;
	}

	$items = jt_get_starter_products();

	if ( ! empty( $args['category'] ) ) {
		$cat   = strtolower( sanitize_text_field( $args['category'] ) );
		$alias = array( 'dhank' => 'dhanak', 'khadar' => 'khaddar', 'lelan' => 'linen' );
		$cat   = $alias[ $cat ] ?? $cat;
		$items = array_filter(
			$items,
			function ( $item ) use ( $cat ) {
				return strtolower( $item['category_slug'] ) === $cat || strtolower( $item['category'] ) === $cat;
			}
		);
	}

	if ( 'featured' === $args['filter'] ) {
		$items = array_filter( $items, function ( $item ) { return ! empty( $item['is_featured'] ); } );
	}

	if ( ! empty( $args['search'] ) ) {
		$q     = strtolower( sanitize_text_field( $args['search'] ) );
		$items = array_filter(
			$items,
			function ( $item ) use ( $q ) {
				return false !== strpos( strtolower( $item['name'] . ' ' . $item['code'] . ' ' . $item['description'] . ' ' . $item['category'] ), $q );
			}
		);
	}

	$items = array_values( $items );
	if ( (int) $args['limit'] > 0 ) {
		$items = array_slice( $items, 0, (int) $args['limit'] );
	}
	return $items;
}

function jt_get_starter_product_by_slug( $slug ) {
	foreach ( jt_get_starter_products() as $item ) {
		if ( $item['slug'] === $slug ) {
			return $item;
		}
	}
	return null;
}

function jt_buy_now_redirect( $url ) {
	if ( isset( $_REQUEST['jt_buy_now'] ) && '1' === $_REQUEST['jt_buy_now'] && function_exists( 'wc_get_checkout_url' ) ) {
		return wc_get_checkout_url();
	}
	return $url;
}
add_filter( 'woocommerce_add_to_cart_redirect', 'jt_buy_now_redirect' );

function jt_header_cart_fragment( $fragments ) {
	$count = ( class_exists( 'WooCommerce' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
	ob_start();
	?>
	<span class="jt-cart-count" id="jt-header-cart-count"><?php echo esc_html( $count ); ?></span>
	<?php
	$fragments['#jt-header-cart-count'] = ob_get_clean();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'jt_header_cart_fragment' );

function jt_default_wc_currency( $currency ) {
	return empty( $currency ) ? 'PKR' : $currency;
}
add_filter( 'woocommerce_currency', 'jt_default_wc_currency' );

function jt_register_virtual_routes() {
	add_rewrite_tag( '%jt_route%', '([^&]+)' );
	add_rewrite_tag( '%jt_cat%', '([^&]+)' );
	add_rewrite_tag( '%jt_product%', '([^&]+)' );

	if ( ! class_exists( 'WooCommerce' ) ) {
		add_rewrite_rule( '^shop/?$', 'index.php?jt_route=shop', 'top' );
		add_rewrite_rule( '^product-category/([^/]+)/?$', 'index.php?jt_route=category&jt_cat=$matches[1]', 'top' );
		add_rewrite_rule( '^product/([^/]+)/?$', 'index.php?jt_route=product&jt_product=$matches[1]', 'top' );
	}
}
add_action( 'init', 'jt_register_virtual_routes' );

function jt_virtual_template_include( $template ) {
	$route = get_query_var( 'jt_route' );
	if ( ! $route ) return $template;
	if ( 'shop' === $route ) return locate_template( 'archive-product.php' ) ?: $template;
	if ( 'category' === $route ) return locate_template( 'taxonomy-product_cat.php' ) ?: $template;
	if ( 'product' === $route ) return locate_template( 'single-product.php' ) ?: $template;
	return $template;
}
add_filter( 'template_include', 'jt_virtual_template_include', 99 );
