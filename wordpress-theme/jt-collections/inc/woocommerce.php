<?php
/**
 * WooCommerce Integration, Category & Catalog Helpers, Buy Now & Routing Fallbacks
 *
 * Uses live WooCommerce products & categories created under
 * Dashboard -> Products -> Categories whenever WooCommerce is active and populated,
 * and seamlessly falls back to starter catalog data so templates render immediately.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Format PKR price cleanly.
 */
function jt_format_pkr( $amount ) {
	if ( null === $amount || '' === $amount ) {
		return '';
	}
	return 'PKR ' . number_format( (float) $amount, 0 );
}

/**
 * Primary JT Collections category definitions (Khadar, Lelan, Dhank).
 */
function jt_get_primary_category_blueprints() {
	return array(
		'khadar' => array(
			'name'        => 'Khadar',
			'slug'        => 'khadar',
			'description' => 'Artisanal winter-weight woven Khadar 3-piece ensembles crafted with warm textured yarn, intricate neckline embroidery, and matching woven shawls.',
			'fabric'      => 'Pure Slub & Winter Khadar',
			'image'       => JT_THEME_URI . '/assets/images/khadar/khadar-category.jpg',
			'url'         => home_url( '/product-category/khadar/' ),
		),
		'lelan'  => array(
			'name'        => 'Lelan',
			'slug'        => 'lelan',
			'description' => 'Soft, fluid Lelan luxury suits featuring refined botanical prints, delicate zari accents, and effortless drape designed for timeless seasonal wear.',
			'fabric'      => 'Fine Soft Lelan Blend',
			'image'       => JT_THEME_URI . '/assets/images/lelan/lelan-category.jpg',
			'url'         => home_url( '/product-category/lelan/' ),
		),
		'dhank'  => array(
			'name'        => 'Dhank',
			'slug'        => 'dhank',
			'description' => 'Regal heavyweight Dhank couture suits enriched with zardozi-inspired threadwork, plush winter warmth, and bordered heritage shawls.',
			'fabric'      => 'Premium Heavyweight Dhank',
			'image'       => JT_THEME_URI . '/assets/images/dhank/dhank-category.jpg',
			'url'         => home_url( '/product-category/dhank/' ),
		),
	);
}

/**
 * Retrieve primary clothing categories (from WooCommerce product_cat when available).
 */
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
					'count'       => (int) $term->count > 0 ? (int) $term->count : 4,
				);
				continue;
			}
			$defaults['term_id'] = 0;
			$defaults['count']   = 4;
			$results[]           = $defaults;
		}
		return $results;
	}

	foreach ( $blueprints as $defaults ) {
		$defaults['term_id'] = 0;
		$defaults['count']   = 4;
		$results[]           = $defaults;
	}
	return $results;
}

/**
 * Starter catalog matching schema fields for immediate theme preview before WP products are added.
 */
function jt_get_starter_products() {
	$img = JT_THEME_URI . '/assets/images';
	return array(
		array(
			'id'           => 101,
			'slug'         => 'royal-rust-khadar-3-piece-suit',
			'name'         => 'Royal Rust Embroidered Khadar 3-Piece',
			'category'     => 'Khadar',
			'category_slug'=> 'khadar',
			'description'  => 'Hand-finished burnt rust slub Khadar shirt paired with ivory straight-cut trousers and a traditional patterned winter wool shawl.',
			'price'        => 6850,
			'regular_price'=> 7900,
			'currency'     => 'PKR',
			'sku'          => 'JT-KH-001',
			'fabric'       => 'Pure Slub Khadar (3-Piece)',
			'sizes'        => array( 'XS', 'S', 'M', 'L', 'XL', 'Unstitched' ),
			'colors'       => array( 'Burnt Rust', 'Ivory Cream' ),
			'availability' => 'In stock',
			'in_stock'     => true,
			'image_urls'   => array( "$img/khadar/khadar-category.jpg", "$img/khadar/khadar-ivory.jpg", "$img/khadar/khadar-emerald.jpg" ),
			'product_url'  => home_url( '/product/royal-rust-khadar-3-piece-suit/' ),
			'rating'       => 4.9,
			'review_count' => 42,
			'is_featured'  => true,
			'is_new'       => true,
			'is_bestseller'=> true,
			'is_offer'     => true,
		),
		array(
			'id'           => 102,
			'slug'         => 'emerald-heritage-khadar-suit',
			'name'         => 'Emerald Heritage Woven Khadar Suit',
			'category'     => 'Khadar',
			'category_slug'=> 'khadar',
			'description'  => 'Deep forest emerald Khadar kurta enriched with tonal Resham embroidery on the neckline and cuffs, complete with a warm woven shawl.',
			'price'        => 7450,
			'regular_price'=> null,
			'currency'     => 'PKR',
			'sku'          => 'JT-KH-002',
			'fabric'       => 'Heavyweight Khadar',
			'sizes'        => array( 'S', 'M', 'L', 'XL', 'Unstitched' ),
			'colors'       => array( 'Forest Emerald', 'Deep Olive' ),
			'availability' => 'In stock',
			'in_stock'     => true,
			'image_urls'   => array( "$img/khadar/khadar-emerald.jpg", "$img/khadar/khadar-category.jpg" ),
			'product_url'  => home_url( '/product/emerald-heritage-khadar-suit/' ),
			'rating'       => 4.8,
			'review_count' => 31,
			'is_featured'  => true,
			'is_new'       => true,
			'is_bestseller'=> false,
			'is_offer'     => false,
		),
		array(
			'id'           => 103,
			'slug'         => 'ivory-ochre-khadar-shawl-edition',
			'name'         => 'Ivory & Ochre Block-Print Khadar',
			'category'     => 'Khadar',
			'category_slug'=> 'khadar',
			'description'  => 'Sunlit ivory Khadar 3-piece featuring artisanal gold-ochre block motifs and a fringed pashmina-finish winter wrap.',
			'price'        => 5950,
			'regular_price'=> 6800,
			'currency'     => 'PKR',
			'sku'          => 'JT-KH-003',
			'fabric'       => 'Fine Loom Khadar',
			'sizes'        => array( 'XS', 'S', 'M', 'L', 'Unstitched' ),
			'colors'       => array( 'Ivory Gold', 'Sandstone' ),
			'availability' => 'In stock',
			'in_stock'     => true,
			'image_urls'   => array( "$img/khadar/khadar-ivory.jpg", "$img/khadar/khadar-category.jpg" ),
			'product_url'  => home_url( '/product/ivory-ochre-khadar-shawl-edition/' ),
			'rating'       => 4.9,
			'review_count' => 27,
			'is_featured'  => false,
			'is_new'       => false,
			'is_bestseller'=> true,
			'is_offer'     => true,
		),
		array(
			'id'           => 104,
			'slug'         => 'saffron-loom-khadar-ensemble',
			'name'         => 'Saffron Loom Artisan Khadar Ensemble',
			'category'     => 'Khadar',
			'category_slug'=> 'khadar',
			'description'  => 'Warm spiced-terracotta Khadar shirt accented with heritage daman borders and coordinated tailored shalwar.',
			'price'        => 6400,
			'regular_price'=> null,
			'currency'     => 'PKR',
			'sku'          => 'JT-KH-004',
			'fabric'       => 'Pure Winter Khadar',
			'sizes'        => array( 'S', 'M', 'L', 'XL' ),
			'colors'       => array( 'Terracotta', 'Rust Gold' ),
			'availability' => 'In stock',
			'in_stock'     => true,
			'image_urls'   => array( "$img/khadar/khadar-category.jpg", "$img/khadar/khadar-ivory.jpg" ),
			'product_url'  => home_url( '/product/saffron-loom-khadar-ensemble/' ),
			'rating'       => 4.7,
			'review_count' => 19,
			'is_featured'  => true,
			'is_new'       => false,
			'is_bestseller'=> false,
			'is_offer'     => false,
		),
		array(
			'id'           => 201,
			'slug'         => 'lavender-mist-lelan-3-piece-suit',
			'name'         => 'Lavender Mist Embroidered Lelan 3-Piece',
			'category'     => 'Lelan',
			'category_slug'=> 'lelan',
			'description'  => 'Signature dusty-lavender Lelan suit with champagne botanical print, finely embroidered placket, and airy bordered dupatta.',
			'price'        => 5650,
			'regular_price'=> 6400,
			'currency'     => 'PKR',
			'sku'          => 'JT-LE-001',
			'fabric'       => 'Soft Viscose Lelan',
			'sizes'        => array( 'XS', 'S', 'M', 'L', 'XL', 'Unstitched' ),
			'colors'       => array( 'Lavender Plum', 'Champagne' ),
			'availability' => 'In stock',
			'in_stock'     => true,
			'image_urls'   => array( "$img/lelan/lelan-category.jpg", "$img/lelan/lelan-rose.jpg", "$img/lelan/lelan-teal.jpg" ),
			'product_url'  => home_url( '/product/lavender-mist-lelan-3-piece-suit/' ),
			'rating'       => 5.0,
			'review_count' => 54,
			'is_featured'  => true,
			'is_new'       => true,
			'is_bestseller'=> true,
			'is_offer'     => true,
		),
		array(
			'id'           => 202,
			'slug'         => 'midnight-teal-floral-lelan-suit',
			'name'         => 'Midnight Teal Zari Lelan Suite',
			'category'     => 'Lelan',
			'category_slug'=> 'lelan',
			'description'  => 'Rich midnight teal Lelan silhouette adorned with antique gold floral threadwork and matching straight-cut trousers.',
			'price'        => 6250,
			'regular_price'=> null,
			'currency'     => 'PKR',
			'sku'          => 'JT-LE-002',
			'fabric'       => 'Premium Winter Lelan',
			'sizes'        => array( 'S', 'M', 'L', 'XL', 'Unstitched' ),
			'colors'       => array( 'Midnight Teal', 'Antique Gold' ),
			'availability' => 'In stock',
			'in_stock'     => true,
			'image_urls'   => array( "$img/lelan/lelan-teal.jpg", "$img/lelan/lelan-category.jpg" ),
			'product_url'  => home_url( '/product/midnight-teal-floral-lelan-suit/' ),
			'rating'       => 4.9,
			'review_count' => 38,
			'is_featured'  => true,
			'is_new'       => false,
			'is_bestseller'=> true,
			'is_offer'     => false,
		),
		array(
			'id'           => 203,
			'slug'         => 'dusty-rose-silver-lelan-edition',
			'name'         => 'Dusty Rose Silver-Work Lelan',
			'category'     => 'Lelan',
			'category_slug'=> 'lelan',
			'description'  => 'Graceful dusty-rose Lelan 3-piece embellished with delicate silver tilla work along the neckline and sleeve hems.',
			'price'        => 5850,
			'regular_price'=> 6600,
			'currency'     => 'PKR',
			'sku'          => 'JT-LE-003',
			'fabric'       => 'Brushed Lelan',
			'sizes'        => array( 'XS', 'S', 'M', 'L' ),
			'colors'       => array( 'Dusty Rose', 'Pearl Silver' ),
			'availability' => 'In stock',
			'in_stock'     => true,
			'image_urls'   => array( "$img/lelan/lelan-rose.jpg", "$img/lelan/lelan-category.jpg" ),
			'product_url'  => home_url( '/product/dusty-rose-silver-lelan-edition/' ),
			'rating'       => 4.8,
			'review_count' => 23,
			'is_featured'  => false,
			'is_new'       => true,
			'is_bestseller'=> false,
			'is_offer'     => true,
		),
		array(
			'id'           => 204,
			'slug'         => 'champagne-bloom-lelan-kurti-set',
			'name'         => 'Champagne Bloom Printed Lelan Set',
			'category'     => 'Lelan',
			'category_slug'=> 'lelan',
			'description'  => 'Limited-run archival floral Lelan ensemble with pleated sleeve detail and scalloped border dupatta.',
			'price'        => 4950,
			'regular_price'=> null,
			'currency'     => 'PKR',
			'sku'          => 'JT-LE-004',
			'fabric'       => 'Fine Printed Lelan',
			'sizes'        => array( 'S', 'M', 'L' ),
			'colors'       => array( 'Champagne', 'Mauve' ),
			'availability' => 'Out of stock',
			'in_stock'     => false,
			'image_urls'   => array( "$img/lelan/lelan-rose.jpg", "$img/lelan/lelan-teal.jpg" ),
			'product_url'  => home_url( '/product/champagne-bloom-lelan-kurti-set/' ),
			'rating'       => 4.9,
			'review_count' => 45,
			'is_featured'  => false,
			'is_new'       => false,
			'is_bestseller'=> true,
			'is_offer'     => false,
		),
		array(
			'id'           => 301,
			'slug'         => 'mahogany-zardozi-dhank-3-piece',
			'name'         => 'Mahogany Zardozi Dhank 3-Piece',
			'category'     => 'Dhank',
			'category_slug'=> 'dhank',
			'description'  => 'Opulent deep mahogany Dhank ensemble featuring antique gold zardozi-style embroidery and a full embroidered heirloom shawl.',
			'price'        => 8250,
			'regular_price'=> 9500,
			'currency'     => 'PKR',
			'sku'          => 'JT-DH-001',
			'fabric'       => 'Heavyweight Luxury Dhank',
			'sizes'        => array( 'XS', 'S', 'M', 'L', 'XL', 'Unstitched' ),
			'colors'       => array( 'Regal Maroon', 'Antique Gold' ),
			'availability' => 'In stock',
			'in_stock'     => true,
			'image_urls'   => array( "$img/dhank/dhank-category.jpg", "$img/dhank/dhank-plum.jpg", "$img/dhank/dhank-black.jpg" ),
			'product_url'  => home_url( '/product/mahogany-zardozi-dhank-3-piece/' ),
			'rating'       => 5.0,
			'review_count' => 61,
			'is_featured'  => true,
			'is_new'       => true,
			'is_bestseller'=> true,
			'is_offer'     => true,
		),
		array(
			'id'           => 302,
			'slug'         => 'charcoal-gold-dhank-velvet-shawl',
			'name'         => 'Charcoal & Gold Threadwork Dhank',
			'category'     => 'Dhank',
			'category_slug'=> 'dhank',
			'description'  => 'Statement charcoal black Dhank 3-piece finished with lustrous gold threadwork motifs and a bordered winter shawl.',
			'price'        => 7950,
			'regular_price'=> null,
			'currency'     => 'PKR',
			'sku'          => 'JT-DH-002',
			'fabric'       => 'Winter Loom Dhank',
			'sizes'        => array( 'S', 'M', 'L', 'XL', 'Unstitched' ),
			'colors'       => array( 'Charcoal Black', 'Champagne Gold' ),
			'availability' => 'In stock',
			'in_stock'     => true,
			'image_urls'   => array( "$img/dhank/dhank-black.jpg", "$img/dhank/dhank-category.jpg" ),
			'product_url'  => home_url( '/product/charcoal-gold-dhank-velvet-shawl/' ),
			'rating'       => 4.9,
			'review_count' => 48,
			'is_featured'  => true,
			'is_new'       => false,
			'is_bestseller'=> true,
			'is_offer'     => false,
		),
		array(
			'id'           => 303,
			'slug'         => 'royal-plum-paisley-dhank-suite',
			'name'         => 'Royal Plum Paisley Dhank Atelier',
			'category'     => 'Dhank',
			'category_slug'=> 'dhank',
			'description'  => 'Signature JT Collections aubergine-plum Dhank outfit finished with burnished bronze paisley embroidery across shirt and shawl.',
			'price'        => 8650,
			'regular_price'=> 9800,
			'currency'     => 'PKR',
			'sku'          => 'JT-DH-003',
			'fabric'       => 'Signature Couture Dhank',
			'sizes'        => array( 'S', 'M', 'L', 'XL', 'Unstitched' ),
			'colors'       => array( 'Royal Plum', 'Burnished Bronze' ),
			'availability' => 'In stock',
			'in_stock'     => true,
			'image_urls'   => array( "$img/dhank/dhank-plum.jpg", "$img/hero/hero-banner.jpg" ),
			'product_url'  => home_url( '/product/royal-plum-paisley-dhank-suite/' ),
			'rating'       => 5.0,
			'review_count' => 37,
			'is_featured'  => true,
			'is_new'       => true,
			'is_bestseller'=> false,
			'is_offer'     => true,
		),
		array(
			'id'           => 304,
			'slug'         => 'obsidian-embellished-dhank-coat-suit',
			'name'         => 'Obsidian Winter Loom Dhank Suit',
			'category'     => 'Dhank',
			'category_slug'=> 'dhank',
			'description'  => 'Structured evening Dhank kurta paired with crisp trousers and crimson-edged shawl for winter celebrations.',
			'price'        => 7250,
			'regular_price'=> null,
			'currency'     => 'PKR',
			'sku'          => 'JT-DH-004',
			'fabric'       => 'Warm Textured Dhank',
			'sizes'        => array( 'XS', 'S', 'M', 'L', 'XL' ),
			'colors'       => array( 'Obsidian', 'Deep Crimson' ),
			'availability' => 'In stock',
			'in_stock'     => true,
			'image_urls'   => array( "$img/dhank/dhank-black.jpg", "$img/dhank/dhank-plum.jpg" ),
			'product_url'  => home_url( '/product/obsidian-embellished-dhank-coat-suit/' ),
			'rating'       => 4.8,
			'review_count' => 22,
			'is_featured'  => false,
			'is_new'       => true,
			'is_bestseller'=> false,
			'is_offer'     => false,
		),
	);
}

/**
 * Convert a WC_Product into our normalized product array.
 */
function jt_normalize_wc_product( $product ) {
	$terms     = get_the_terms( $product->get_id(), 'product_cat' );
	$cat_name  = 'Khadar';
	$cat_slug  = 'khadar';
	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			if ( in_array( $term->slug, array( 'khadar', 'lelan', 'dhank' ), true ) ) {
				$cat_name = $term->name;
				$cat_slug = $term->slug;
				break;
			}
		}
		if ( 'khadar' === $cat_slug && ! empty( $terms[0] ) && ! in_array( $terms[0]->slug, array( 'khadar', 'lelan', 'dhank' ), true ) ) {
			$cat_name = $terms[0]->name;
			$cat_slug = $terms[0]->slug;
		}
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
		$blueprints   = jt_get_primary_category_blueprints();
		$image_urls[] = $blueprints[ $cat_slug ]['image'] ?? ( JT_THEME_URI . '/assets/images/khadar/khadar-category.jpg' );
	}

	$sizes  = wc_get_product_terms( $product->get_id(), 'pa_size', array( 'fields' => 'names' ) );
	$colors = wc_get_product_terms( $product->get_id(), 'pa_color', array( 'fields' => 'names' ) );
	$fabric = $product->get_attribute( 'fabric' );

	$regular = $product->get_regular_price();
	$active  = $product->get_price();

	return array(
		'id'            => $product->get_id(),
		'slug'          => $product->get_slug(),
		'name'          => $product->get_name(),
		'category'      => $cat_name,
		'category_slug' => $cat_slug,
		'description'   => wp_strip_all_tags( $product->get_short_description() ? $product->get_short_description() : $product->get_description() ),
		'price'         => '' !== $active ? (float) $active : null,
		'regular_price' => ( '' !== $regular && (float) $regular > (float) $active ) ? (float) $regular : null,
		'currency'      => get_woocommerce_currency(),
		'sku'           => $product->get_sku() ? $product->get_sku() : null,
		'fabric'        => $fabric ? $fabric : $cat_name,
		'sizes'         => ! empty( $sizes ) ? $sizes : array( 'S', 'M', 'L', 'XL' ),
		'colors'        => ! empty( $colors ) ? $colors : array(),
		'availability'  => $product->is_in_stock() ? 'In stock' : 'Out of stock',
		'in_stock'      => $product->is_in_stock(),
		'image_urls'    => $image_urls,
		'product_url'   => get_permalink( $product->get_id() ),
		'rating'        => (float) $product->get_average_rating() > 0 ? (float) $product->get_average_rating() : null,
		'review_count'  => (int) $product->get_review_count(),
		'is_featured'   => $product->is_featured(),
		'is_new'        => has_term( 'new-arrivals', 'product_tag', $product->get_id() ),
		'is_bestseller' => has_term( 'best-sellers', 'product_tag', $product->get_id() ),
		'is_offer'      => $product->is_on_sale(),
		'wc_product'    => $product,
	);
}

/**
 * Retrieve products from WooCommerce (if populated) or starter catalog fallback.
 */
function jt_get_catalog_products( $args = array() ) {
	$defaults = array(
		'category'   => '',
		'filter'     => '', // featured | new | bestseller | offer
		'search'     => '',
		'limit'      => 24,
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
			'status' => 'publish',
			'limit'  => (int) $args['limit'],
		);
		if ( ! empty( $args['category'] ) ) {
			$query_args['category'] = array( sanitize_title( $args['category'] ) );
		}
		if ( 'featured' === $args['filter'] ) {
			$query_args['featured'] = true;
		} elseif ( 'offer' === $args['filter'] ) {
			$sale_ids = wc_get_product_ids_on_sale();
			if ( ! empty( $sale_ids ) ) {
				$query_args['include'] = $sale_ids;
			}
		} elseif ( 'bestseller' === $args['filter'] ) {
			$query_args['orderby'] = 'popularity';
		} elseif ( 'new' === $args['filter'] ) {
			$query_args['orderby'] = 'date';
			$query_args['order']   = 'DESC';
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

	// Starter catalog fallback.
	$items = jt_get_starter_products();

	if ( ! empty( $args['category'] ) ) {
		$cat   = strtolower( sanitize_text_field( $args['category'] ) );
		$items = array_filter(
			$items,
			function ( $item ) use ( $cat ) {
				return strtolower( $item['category_slug'] ) === $cat || strtolower( $item['category'] ) === $cat;
			}
		);
	}

	if ( ! empty( $args['filter'] ) ) {
		$filter = $args['filter'];
		$items  = array_filter(
			$items,
			function ( $item ) use ( $filter ) {
				if ( 'featured' === $filter ) {
					return ! empty( $item['is_featured'] );
				}
				if ( 'new' === $filter ) {
					return ! empty( $item['is_new'] );
				}
				if ( 'bestseller' === $filter ) {
					return ! empty( $item['is_bestseller'] );
				}
				if ( 'offer' === $filter ) {
					return ! empty( $item['is_offer'] );
				}
				return true;
			}
		);
	}

	if ( ! empty( $args['search'] ) ) {
		$q     = strtolower( sanitize_text_field( $args['search'] ) );
		$items = array_filter(
			$items,
			function ( $item ) use ( $q ) {
				return false !== strpos( strtolower( $item['name'] . ' ' . $item['description'] . ' ' . $item['category'] ), $q );
			}
		);
	}

	$items = array_values( $items );
	if ( (int) $args['limit'] > 0 ) {
		$items = array_slice( $items, 0, (int) $args['limit'] );
	}
	return $items;
}

/**
 * Find single starter product by slug.
 */
function jt_get_starter_product_by_slug( $slug ) {
	foreach ( jt_get_starter_products() as $item ) {
		if ( $item['slug'] === $slug ) {
			return $item;
		}
	}
	return null;
}

/**
 * WooCommerce: Handle "Buy Now" parameter redirecting directly to Checkout after add-to-cart.
 */
function jt_buy_now_redirect( $url ) {
	if ( isset( $_REQUEST['jt_buy_now'] ) && '1' === $_REQUEST['jt_buy_now'] && function_exists( 'wc_get_checkout_url' ) ) {
		return wc_get_checkout_url();
	}
	return $url;
}
add_filter( 'woocommerce_add_to_cart_redirect', 'jt_buy_now_redirect' );

/**
 * WooCommerce: Update header cart badge count via AJAX fragments.
 */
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

/**
 * Default WooCommerce currency to PKR if not explicitly configured otherwise.
 */
function jt_default_wc_currency( $currency ) {
	if ( empty( $currency ) ) {
		return 'PKR';
	}
	return $currency;
}
add_filter( 'woocommerce_currency', 'jt_default_wc_currency' );

/**
 * Virtual Routing Support when WooCommerce is NOT active yet
 * Allows /shop/, /product-category/{slug}/, /product/{slug}/, /new-arrivals/, /best-sellers/
 * to resolve cleanly to theme templates immediately upon activation.
 */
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
	if ( ! $route ) {
		return $template;
	}
	if ( 'shop' === $route ) {
		$t = locate_template( 'archive-product.php' );
		return $t ? $t : $template;
	}
	if ( 'category' === $route ) {
		$t = locate_template( 'taxonomy-product_cat.php' );
		return $t ? $t : $template;
	}
	if ( 'product' === $route ) {
		$t = locate_template( 'single-product.php' );
		return $t ? $t : $template;
	}
	return $template;
}
add_filter( 'template_include', 'jt_virtual_template_include', 99 );
