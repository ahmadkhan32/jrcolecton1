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
		$main_url = wp_get_attachment_image_url( $main_img_id, 'large' );
		if ( $main_url ) {
			$image_urls[] = $main_url;
		}
	}
	foreach ( (array) $gallery_ids as $gid ) {
		$url = wp_get_attachment_image_url( $gid, 'large' );
		if ( $url ) {
			$image_urls[] = $url;
		}
	}
	if ( empty( $image_urls ) ) {
		$image_urls[] = JT_THEME_URI . '/assets/images/products/ap-1512-dhanak-ivory-blue.jpg';
	}
	$image_urls = array_values( array_unique( $image_urls ) );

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
	$video_list = function_exists( 'jt_get_product_videos_array' )
		? jt_get_product_videos_array( $product->get_id(), $video_url, $image_urls[0] ?? '' )
		: array(
			array(
				'title'     => 'Product Showcase',
				'mp4'       => $video_url,
				'webm'      => '',
				'poster'    => $image_urls[0] ?? '',
				'sortOrder' => 1,
			),
		);
	if ( ! empty( $video_list[0]['mp4'] ) ) {
		$video_url = $video_list[0]['mp4'];
	}
	$care       = $product->get_meta( '_jt_care_instructions' ) ? $product->get_meta( '_jt_care_instructions' ) : 'Do not use bleach. Wash colored fabric separately from white. Iron at moderate temperature. Soak unstitched fabric in lukewarm water for 2 hours before stitching.';
	$regular    = $product->get_regular_price();
	$active     = $product->get_price();
	$short_desc = wp_strip_all_tags( $product->get_short_description() );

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
		'short_description'  => $short_desc,
		'description'        => wp_strip_all_tags( $product->get_description() ? $product->get_description() : $short_desc ),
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
		'video_gallery'      => $video_list,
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
			'limit'   => max( 150, (int) $args['limit'] ),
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
		$seen_slugs  = array();
		$seen_skus   = array();
		$seen_names  = array();
		foreach ( $wc_products as $p ) {
			if ( ! ( $p instanceof WC_Product ) ) {
				continue;
			}
			$item    = jt_normalize_wc_product( $p );
			$sku_key = ! empty( $item['sku'] ) ? strtolower( trim( (string) $item['sku'] ) ) : '';
			$nm_key  = strtolower( trim( (string) $item['name'] ) );
			if ( isset( $seen_slugs[ $item['slug'] ] ) || ( $sku_key && isset( $seen_skus[ $sku_key ] ) ) || ( $nm_key && isset( $seen_names[ $nm_key ] ) ) ) {
				continue;
			}
			$seen_slugs[ $item['slug'] ] = true;
			if ( $sku_key ) {
				$seen_skus[ $sku_key ] = true;
			}
			if ( $nm_key ) {
				$seen_names[ $nm_key ] = true;
			}
			$normalized[] = $item;
		}
		if ( (int) $args['limit'] > 0 ) {
			$normalized = array_slice( $normalized, 0, (int) $args['limit'] );
		}
		return $normalized;
	}

	$items = jt_get_starter_products();
	if ( function_exists( 'jt_get_all_product_db_overrides' ) && function_exists( 'jt_apply_db_override_to_item' ) ) {
		$overrides_map = jt_get_all_product_db_overrides();
		if ( ! empty( $overrides_map ) ) {
			$items = array_map(
				function ( $item ) use ( $overrides_map ) {
					return jt_apply_db_override_to_item( $item, $overrides_map );
				},
				$items
			);
		}
	}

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
	$overrides_map = function_exists( 'jt_get_all_product_db_overrides' ) ? jt_get_all_product_db_overrides() : array();
	foreach ( jt_get_starter_products() as $item ) {
		if ( $item['slug'] === $slug ) {
			return ( ! empty( $overrides_map ) && function_exists( 'jt_apply_db_override_to_item' ) )
				? jt_apply_db_override_to_item( $item, $overrides_map )
				: $item;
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
	$count = ( function_exists( 'WC' ) && WC() && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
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

	add_rewrite_rule( '^about-us/?$', 'index.php?jt_route=about', 'top' );
	add_rewrite_rule( '^wishlist/?$', 'index.php?jt_route=wishlist', 'top' );
	add_rewrite_rule( '^track-order/?$', 'index.php?jt_route=track-order', 'top' );
	add_rewrite_rule( '^login/?$', 'index.php?jt_route=login', 'top' );
	add_rewrite_rule( '^forgot-password/?$', 'index.php?jt_route=forgot-password', 'top' );
	add_rewrite_rule( '^faq/?$', 'index.php?jt_route=faq', 'top' );
	add_rewrite_rule( '^shipping-policy/?$', 'index.php?jt_route=shipping-policy', 'top' );
	add_rewrite_rule( '^returns-policy/?$', 'index.php?jt_route=returns-policy', 'top' );
	add_rewrite_rule( '^refund-policy/?$', 'index.php?jt_route=returns-policy', 'top' );
	add_rewrite_rule( '^privacy-policy/?$', 'index.php?jt_route=privacy-policy', 'top' );

	if ( ! class_exists( 'WooCommerce' ) ) {
		add_rewrite_rule( '^shop/?$', 'index.php?jt_route=shop', 'top' );
		add_rewrite_rule( '^product-category/([^/]+)/?$', 'index.php?jt_route=category&jt_cat=$matches[1]', 'top' );
		add_rewrite_rule( '^product/([^/]+)/?$', 'index.php?jt_route=product&jt_product=$matches[1]', 'top' );
		add_rewrite_rule( '^my-account/?$', 'index.php?jt_route=my-account', 'top' );
		add_rewrite_rule( '^blog/?$', 'index.php?jt_route=blog', 'top' );
	}
}
add_action( 'init', 'jt_register_virtual_routes' );

function jt_virtual_template_include( $template ) {
	$route = get_query_var( 'jt_route' );
	if ( ! $route ) return $template;
	$map = array(
		'shop'            => 'archive-product.php',
		'category'        => 'taxonomy-product_cat.php',
		'product'         => 'single-product.php',
		'about'           => 'page-templates/template-about.php',
		'wishlist'        => 'page-templates/template-wishlist.php',
		'track-order'     => 'page-templates/template-track-order.php',
		'blog'            => 'page-templates/template-blog.php',
		'my-account'      => 'page-templates/template-my-account.php',
		'login'           => 'page-templates/template-login.php',
		'forgot-password' => 'page-templates/template-forgot-password.php',
		'faq'             => 'page-templates/template-policy.php',
		'shipping-policy' => 'page-templates/template-policy.php',
		'returns-policy'  => 'page-templates/template-policy.php',
		'privacy-policy'  => 'page-templates/template-policy.php',
	);
	if ( isset( $map[ $route ] ) ) {
		return locate_template( $map[ $route ] ) ?: $template;
	}
	return $template;
}
add_filter( 'template_include', 'jt_virtual_template_include', 99 );

/**
 * Guarantee JT Collections exact design templates override default WooCommerce/Block templates automatically.
 */
function jt_enforce_theme_woocommerce_templates( $template ) {
	if ( function_exists( 'is_singular' ) && is_singular( 'product' ) ) {
		$custom = JT_THEME_DIR . '/single-product.php';
		if ( file_exists( $custom ) ) {
			return $custom;
		}
	}
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		$custom = JT_THEME_DIR . '/archive-product.php';
		if ( file_exists( $custom ) ) {
			return $custom;
		}
	}
	if ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
		$custom = JT_THEME_DIR . '/taxonomy-product_cat.php';
		if ( file_exists( $custom ) ) {
			return $custom;
		}
	}
	return $template;
}
add_filter( 'template_include', 'jt_enforce_theme_woocommerce_templates', 999 );

/**
 * Detect mobile viewport for 6-per-page mobile archive pagination.
 * Respects synced client viewport cookie (`jt_is_mobile`) with wp_is_mobile() fallback.
 */
function jt_is_mobile_pagination() {
	if ( isset( $_GET['mobile'] ) ) {
		return '1' === sanitize_text_field( wp_unslash( $_GET['mobile'] ) );
	}
	if ( isset( $_COOKIE['jt_is_mobile'] ) ) {
		return '1' === sanitize_text_field( wp_unslash( $_COOKIE['jt_is_mobile'] ) );
	}
	return function_exists( 'wp_is_mobile' ) ? wp_is_mobile() : false;
}

/**
 * Products per page: strictly 6 on mobile (3 rows x 2 cards), full catalog (48) on desktop.
 */
function jt_get_archive_per_page() {
	if ( jt_is_mobile_pagination() ) {
		$mob_per_page = absint( get_theme_mod( 'jt_mobile_per_page', 6 ) );
		return $mob_per_page >= 2 ? $mob_per_page : 6;
	}
	return 48;
}

/**
 * Align native WooCommerce loop page size with mobile (6) vs desktop (48) pagination.
 */
function jt_wc_loop_shop_per_page( $cols ) {
	return jt_get_archive_per_page();
}
add_filter( 'loop_shop_per_page', 'jt_wc_loop_shop_per_page', 30 );

/**
 * Set server-side WooCommerce main archive / taxonomy / search queries to mobile (6) or desktop (48).
 */
function jt_wc_show_all_products_on_archive( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	$is_wc_archive = ( function_exists( 'is_shop' ) && is_shop() )
		|| ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() )
		|| ( $query->is_search() && 'product' === $query->get( 'post_type' ) );
	if ( $is_wc_archive ) {
		$query->set( 'posts_per_page', jt_get_archive_per_page() );
	}
}
add_action( 'pre_get_posts', 'jt_wc_show_all_products_on_archive' );

/**
 * Preserve accurate SEO canonical URLs on paginated Shop and Category pages.
 */
function jt_pagination_canonical_url( $canonical_url, $post ) {
	$paged = max( 1, absint( get_query_var( 'paged' ) ? get_query_var( 'paged' ) : ( isset( $_GET['paged'] ) ? wp_unslash( $_GET['paged'] ) : 1 ) ) );
	if ( $paged > 1 && $canonical_url ) {
		return add_query_arg( 'paged', $paged, strtok( $canonical_url, '?' ) );
	}
	return $canonical_url;
}
add_filter( 'get_canonical_url', 'jt_pagination_canonical_url', 20, 2 );

/**
 * Render clean numbered pagination preserving category, search, pieces, color, price & sort params.
 */
function jt_render_product_pagination( $total_items, $per_page, $current_page, $base_url, $query_args = array() ) {
	$total_items  = max( 0, (int) $total_items );
	$per_page     = max( 1, (int) $per_page );
	$total_pages  = (int) ceil( $total_items / $per_page );
	$current_page = max( 1, min( $total_pages > 0 ? $total_pages : 1, (int) $current_page ) );

	if ( $total_pages <= 1 ) {
		return;
	}

	$clean_args = array();
	foreach ( (array) $query_args as $k => $v ) {
		if ( '' !== $v && null !== $v && 0 !== $v && '0' !== $v ) {
			$clean_args[ $k ] = $v;
		}
	}

	$page_url = function ( $page_num ) use ( $base_url, $clean_args ) {
		$args = $clean_args;
		if ( $page_num > 1 ) {
			$args['paged'] = $page_num;
		}
		$url = empty( $args ) ? $base_url : add_query_arg( $args, $base_url );
		return $url . '#jt-products-grid';
	};

	$start_item = ( $current_page - 1 ) * $per_page + 1;
	$end_item   = min( $total_items, $start_item + $per_page - 1 );

	$pages = array();
	if ( $total_pages <= 5 ) {
		$pages = range( 1, $total_pages );
	} else {
		$pages[] = 1;
		$start   = max( 2, $current_page - 1 );
		$end     = min( $total_pages - 1, $current_page + 1 );
		if ( $start > 2 ) {
			$pages[] = '...';
		}
		for ( $i = $start; $i <= $end; $i++ ) {
			$pages[] = $i;
		}
		if ( $end < $total_pages - 1 ) {
			$pages[] = '...';
		}
		$pages[] = $total_pages;
	}
	?>
	<div class="jt-pagination-wrap">
		<p class="jt-pagination-summary">
			Page <strong><?php echo esc_html( $current_page ); ?></strong> of <strong><?php echo esc_html( $total_pages ); ?></strong>
			&middot; Showing <?php echo esc_html( $start_item ); ?>&ndash;<?php echo esc_html( $end_item ); ?> of <?php echo esc_html( $total_items ); ?> suits
		</p>
		<nav class="jt-pagination-nav" aria-label="<?php esc_attr_e( 'Product Pagination', 'jt-collections' ); ?>">
			<?php if ( $current_page > 1 ) : ?>
				<a class="jt-page-btn" href="<?php echo esc_url( $page_url( $current_page - 1 ) ); ?>" aria-label="<?php esc_attr_e( 'Previous page', 'jt-collections' ); ?>">&larr; Prev</a>
			<?php else : ?>
				<span class="jt-page-btn is-disabled" aria-disabled="true">&larr; Prev</span>
			<?php endif; ?>

			<?php foreach ( $pages as $p ) : ?>
				<?php if ( '...' === $p ) : ?>
					<span class="jt-page-ellipsis" aria-hidden="true">&hellip;</span>
				<?php elseif ( (int) $p === $current_page ) : ?>
					<span class="jt-page-btn is-active" aria-current="page"><?php echo esc_html( $p ); ?></span>
				<?php else : ?>
					<a class="jt-page-btn" href="<?php echo esc_url( $page_url( (int) $p ) ); ?>"><?php echo esc_html( $p ); ?></a>
				<?php endif; ?>
			<?php endforeach; ?>

			<?php if ( $current_page < $total_pages ) : ?>
				<a class="jt-page-btn" href="<?php echo esc_url( $page_url( $current_page + 1 ) ); ?>" aria-label="<?php esc_attr_e( 'Next page', 'jt-collections' ); ?>">Next &rarr;</a>
			<?php else : ?>
				<span class="jt-page-btn is-disabled" aria-disabled="true">Next &rarr;</span>
			<?php endif; ?>
		</nav>
	</div>
	<?php
}

/**
 * Complete Pakistan States / Provinces and City lists for Quick Buy & WooCommerce Checkout.
 */
function jt_get_pakistan_states_cities() {
	return array(
		'PB' => array(
			'name'   => 'Punjab',
			'cities' => array(
				'Attock', 'Bahawalnagar', 'Bahawalpur', 'Bhakkar', 'Chakwal', 'Chiniot',
				'Dera Ghazi Khan', 'Faisalabad', 'Gujranwala', 'Gujrat', 'Hafizabad', 'Jhang',
				'Jhelum', 'Kamoke', 'Kasur', 'Khanewal', 'Khushab', 'Lahore', 'Layyah',
				'Lodhran', 'Mandi Bahauddin', 'Mianwali', 'Multan', 'Murree', 'Muzaffargarh',
				'Nankana Sahib', 'Narowal', 'Okara', 'Pakpattan', 'Rahim Yar Khan', 'Rajanpur',
				'Rawalpindi', 'Sahiwal', 'Sargodha', 'Sheikhupura', 'Sialkot', 'Taxila',
				'Toba Tek Singh', 'Vehari', 'Wah Cantt', 'Wazirabad',
			),
		),
		'SD' => array(
			'name'   => 'Sindh',
			'cities' => array(
				'Badin', 'Dadu', 'Ghotki', 'Hyderabad', 'Jacobabad', 'Jamshoro', 'Kandhkot',
				'Karachi', 'Khairpur', 'Larkana', 'Matiari', 'Mirpur Khas', 'Moro',
				'Nawabshah (Shaheed Benazirabad)', 'Sanghar', 'Shikarpur', 'Sukkur',
				'Tando Adam', 'Tando Allahyar', 'Thatta', 'Umerkot',
			),
		),
		'KP' => array(
			'name'   => 'Khyber Pakhtunkhwa',
			'cities' => array(
				'Abbottabad', 'Bannu', 'Batkhela', 'Charsadda', 'Chitral', 'Dera Ismail Khan',
				'Hangu', 'Haripur', 'Karak', 'Kohat', 'Lakki Marwat', 'Mansehra', 'Mardan',
				'Mingora (Swat)', 'Nowshera', 'Peshawar', 'Swabi', 'Tank', 'Timergara',
			),
		),
		'IS' => array(
			'name'   => 'Islamabad Capital Territory (ICT)',
			'cities' => array( 'Islamabad' ),
		),
		'BA' => array(
			'name'   => 'Balochistan',
			'cities' => array(
				'Chaman', 'Dera Murad Jamali', 'Gwadar', 'Hub', 'Khuzdar', 'Loralai',
				'Nasirabad', 'Pishin', 'Quetta', 'Sibi', 'Turbat', 'Zhob',
			),
		),
		'JK' => array(
			'name'   => 'Azad Jammu & Kashmir',
			'cities' => array(
				'Bagh', 'Bhimber', 'Hattian Bala', 'Kotli', 'Mirpur', 'Muzaffarabad',
				'Pallandri', 'Rawalakot',
			),
		),
		'GB' => array(
			'name'   => 'Gilgit-Baltistan',
			'cities' => array(
				'Astore', 'Chilas', 'Ghizer', 'Gilgit', 'Hunza', 'Khaplu', 'Nagar', 'Skardu',
			),
		),
	);
}

function jt_wc_pakistan_default_country() {
	return 'PK';
}
add_filter( 'default_checkout_billing_country', 'jt_wc_pakistan_default_country' );
add_filter( 'default_checkout_shipping_country', 'jt_wc_pakistan_default_country' );

function jt_wc_pakistan_states( $states ) {
	$pk = array();
	foreach ( jt_get_pakistan_states_cities() as $code => $info ) {
		$pk[ $code ] = $info['name'];
	}
	$states['PK'] = $pk;
	return $states;
}
add_filter( 'woocommerce_states', 'jt_wc_pakistan_states' );

function jt_wc_minimal_pakistan_checkout_fields( $fields ) {
	if ( empty( $fields['billing'] ) ) {
		return $fields;
	}

	unset(
		$fields['billing']['billing_last_name'],
		$fields['billing']['billing_company'],
		$fields['billing']['billing_address_2'],
		$fields['billing']['billing_postcode'],
		$fields['billing']['billing_email'],
		$fields['shipping']['shipping_last_name'],
		$fields['shipping']['shipping_company'],
		$fields['shipping']['shipping_address_2'],
		$fields['shipping']['shipping_postcode']
	);

	if ( isset( $fields['billing']['billing_first_name'] ) ) {
		$fields['billing']['billing_first_name']['label']       = __( 'Full Name', 'jt-collections' );
		$fields['billing']['billing_first_name']['placeholder'] = 'Ayesha Khan';
		$fields['billing']['billing_first_name']['priority']    = 10;
		$fields['billing']['billing_first_name']['class']       = array( 'form-row-first' );
	}
	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['label']       = __( 'Pakistani Phone Number', 'jt-collections' );
		$fields['billing']['billing_phone']['placeholder'] = '0334-8829157 or +92 334 8829157';
		$fields['billing']['billing_phone']['required']    = true;
		$fields['billing']['billing_phone']['priority']    = 20;
		$fields['billing']['billing_phone']['class']       = array( 'form-row-last' );
	}
	if ( isset( $fields['billing']['billing_country'] ) ) {
		$fields['billing']['billing_country']['default']  = 'PK';
		$fields['billing']['billing_country']['class']    = array( 'jt-hidden-country-field' );
		$fields['billing']['billing_country']['priority'] = 25;
	}
	if ( isset( $fields['billing']['billing_state'] ) ) {
		$fields['billing']['billing_state']['label']    = __( 'Select State / Province (Pakistan)', 'jt-collections' );
		$fields['billing']['billing_state']['required'] = true;
		$fields['billing']['billing_state']['priority'] = 30;
		$fields['billing']['billing_state']['class']    = array( 'form-row-first', 'address-field', 'update_totals_on_change' );
	}
	if ( isset( $fields['billing']['billing_city'] ) ) {
		$fields['billing']['billing_city']['label']    = __( 'Select City', 'jt-collections' );
		$fields['billing']['billing_city']['required'] = true;
		$fields['billing']['billing_city']['priority'] = 40;
		$fields['billing']['billing_city']['class']    = array( 'form-row-last', 'address-field' );
	}
	if ( isset( $fields['billing']['billing_address_1'] ) ) {
		$fields['billing']['billing_address_1']['label']       = __( 'Complete Delivery Address', 'jt-collections' );
		$fields['billing']['billing_address_1']['placeholder'] = 'House No, Street, Block / Sector, Landmark';
		$fields['billing']['billing_address_1']['required']    = true;
		$fields['billing']['billing_address_1']['priority']    = 50;
		$fields['billing']['billing_address_1']['class']       = array( 'form-row-wide', 'address-field' );
	}

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'jt_wc_minimal_pakistan_checkout_fields' );

function jt_wc_autofill_guest_email( $data ) {
	if ( empty( $data['billing_country'] ) ) {
		$data['billing_country'] = 'PK';
	}
	if ( empty( $data['billing_email'] ) ) {
		$digits                = preg_replace( '/\D+/', '', (string) ( $data['billing_phone'] ?? '03000000000' ) );
		$data['billing_email'] = 'orders+' . ( $digits ? $digits : wp_rand( 1000, 9999 ) ) . '@jtcolections.com';
	}
	return $data;
}
add_filter( 'woocommerce_checkout_posted_data', 'jt_wc_autofill_guest_email' );

function jt_wc_validate_pakistan_phone_checkout() {
	$raw    = isset( $_POST['billing_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['billing_phone'] ) ) : '';
	$clean  = preg_replace( '/[^\d+]/', '', $raw );
	if ( ! preg_match( '/^(\+92|92|0)?3\d{9}$/', $clean ) ) {
		wc_add_notice( __( 'Please enter a valid Pakistani mobile number (e.g. 0334-8829157 or +92 334 8829157).', 'jt-collections' ), 'error' );
	}
}
add_action( 'woocommerce_checkout_process', 'jt_wc_validate_pakistan_phone_checkout' );

/**
 * Display and persist custom selected color attribute on WooCommerce Cart & Order Line Items.
 */
function jt_wc_display_cart_color_meta( $item_data, $cart_item ) {
	if ( ! empty( $cart_item['jt_color'] ) ) {
		$item_data[] = array(
			'key'   => __( 'Color', 'jt-collections' ),
			'value' => sanitize_text_field( $cart_item['jt_color'] ),
		);
	}
	return $item_data;
}
add_filter( 'woocommerce_get_item_data', 'jt_wc_display_cart_color_meta', 10, 2 );

function jt_wc_save_order_item_color_meta( $item, $cart_item_key, $values ) {
	if ( ! empty( $values['jt_color'] ) ) {
		$item->add_meta_data( 'Color', sanitize_text_field( $values['jt_color'] ), true );
	}
}
add_action( 'woocommerce_checkout_create_order_line_item', 'jt_wc_save_order_item_color_meta', 10, 3 );

/**
 * Build normalized JSON payload of current WooCommerce cart for Slide-Over Cart Drawer.
 */
function jt_wc_cart_payload() {
	$items    = array();
	$count    = 0;
	$subtotal = 0.0;

	if ( function_exists( 'WC' ) && WC() && WC()->cart ) {
		foreach ( WC()->cart->get_cart() as $cart_key => $row ) {
			$prod = $row['data'] ?? null;
			if ( ! ( $prod instanceof WC_Product ) ) {
				continue;
			}
			$pid   = (int) ( $row['product_id'] ?? $prod->get_id() );
			$qty   = max( 1, (int) ( $row['quantity'] ?? 1 ) );
			$price = (float) $prod->get_price();
			$thumb = $prod->get_image_id() ? wp_get_attachment_image_url( $prod->get_image_id(), 'medium' ) : '';
			if ( ! $thumb ) {
				$thumb = JT_THEME_URI . '/assets/images/products/ap-1512-dhanak-ivory-blue.jpg';
			}
			$pieces = get_post_meta( $pid, '_jt_pieces', true );
			$color  = ! empty( $row['jt_color'] ) ? (string) $row['jt_color'] : 'As Shown';

			$items[] = array(
				'cartKey'   => (string) $cart_key,
				'productId' => $pid,
				'code'      => $prod->get_sku() ? $prod->get_sku() : strtoupper( $prod->get_slug() ),
				'slug'      => $prod->get_slug(),
				'name'      => $prod->get_name(),
				'pieces'    => $pieces ? $pieces : '3-Piece Unstitched',
				'color'     => $color,
				'price'     => $price,
				'qty'       => $qty,
				'lineTotal' => $price * $qty,
				'image'     => $thumb,
				'url'       => get_permalink( $pid ),
			);
			$count    += $qty;
			$subtotal += ( $price * $qty );
		}
	}

	$shipping = ( $subtotal >= 5000 || $subtotal <= 0 ) ? 0 : 250;
	return array(
		'ok'       => true,
		'wcActive' => ( function_exists( 'WC' ) && WC() && WC()->cart ),
		'count'    => $count,
		'subtotal' => $subtotal,
		'shipping' => $shipping,
		'total'    => $subtotal + $shipping,
		'items'    => $items,
	);
}

/**
 * AJAX Cart CRUD (add / get / update / remove / clear) for WooCommerce Slide-Over Cart Drawer.
 */
function jt_ajax_wc_cart_crud() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		wp_send_json_success( array( 'ok' => true, 'fallback' => true, 'count' => 0, 'subtotal' => 0, 'shipping' => 0, 'total' => 0, 'items' => array() ) );
	}

	if ( function_exists( 'wc_load_cart' ) && ( ! WC() || null === WC()->cart ) ) {
		wc_load_cart();
	}

	if ( ! WC() || ! WC()->cart ) {
		wp_send_json_success( array( 'ok' => true, 'fallback' => true, 'count' => 0, 'subtotal' => 0, 'shipping' => 0, 'total' => 0, 'items' => array() ) );
	}

	$op = isset( $_POST['op'] ) ? sanitize_key( wp_unslash( $_POST['op'] ) ) : 'get';

	if ( 'add' === $op ) {
		$wc_id = absint( $_POST['wc_id'] ?? $_POST['product_id'] ?? 0 );
		$slug  = sanitize_title( (string) ( $_POST['slug'] ?? '' ) );
		$code  = sanitize_text_field( (string) ( $_POST['code'] ?? '' ) );
		$qty   = max( 1, absint( $_POST['quantity'] ?? 1 ) );
		$color = sanitize_text_field( (string) ( $_POST['color'] ?? 'As Shown' ) );

		if ( ! $wc_id && $code ) {
			$wc_id = (int) wc_get_product_id_by_sku( $code );
		}
		if ( ! $wc_id && $slug ) {
			$by_slug = get_page_by_path( $slug, OBJECT, 'product' );
			if ( $by_slug ) {
				$wc_id = (int) $by_slug->ID;
			}
		}

		$prod = $wc_id ? wc_get_product( $wc_id ) : null;
		if ( ! ( $prod instanceof WC_Product ) || ! $prod->is_purchasable() ) {
			wp_send_json_success( array( 'ok' => true, 'fallback' => true ) + jt_wc_cart_payload() );
		}

		WC()->cart->add_to_cart( $wc_id, $qty, 0, array(), array( 'jt_color' => $color ) );
		WC()->cart->calculate_totals();
	} elseif ( 'update' === $op ) {
		$key = sanitize_text_field( (string) ( $_POST['cart_key'] ?? '' ) );
		$qty = intval( $_POST['quantity'] ?? 1 );
		if ( $key ) {
			if ( $qty <= 0 ) {
				WC()->cart->remove_cart_item( $key );
			} else {
				WC()->cart->set_quantity( $key, $qty, true );
			}
			WC()->cart->calculate_totals();
		}
	} elseif ( 'remove' === $op ) {
		$key = sanitize_text_field( (string) ( $_POST['cart_key'] ?? '' ) );
		if ( $key ) {
			WC()->cart->remove_cart_item( $key );
			WC()->cart->calculate_totals();
		}
	} elseif ( 'clear' === $op ) {
		WC()->cart->empty_cart();
	}

	if ( WC()->session && method_exists( WC()->session, 'set_customer_session_cookie' ) ) {
		WC()->session->set_customer_session_cookie( true );
	}

	wp_send_json_success( jt_wc_cart_payload() );
}
add_action( 'wp_ajax_jt_cart_crud', 'jt_ajax_wc_cart_crud' );
add_action( 'wp_ajax_nopriv_jt_cart_crud', 'jt_ajax_wc_cart_crud' );
