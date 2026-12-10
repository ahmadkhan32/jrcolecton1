<?php
/**
 * Homepage Hero Slider Custom Post Type, Settings & Normalized Retrieval
 *
 * Manages unified Image, Video, and Mixed hero slides directly inside WordPress
 * without duplicating the hero section.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom post type for Homepage Hero Slides.
 */
function jt_register_slider_post_type() {
	register_post_type(
		'jt_hero_slide',
		array(
			'labels'       => array(
				'name'          => __( 'Hero Slides', 'jt-collections' ),
				'singular_name' => __( 'Hero Slide', 'jt-collections' ),
			),
			'public'       => false,
			'show_ui'      => false,
			'show_in_rest' => false,
			'supports'     => array( 'title', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'jt_register_slider_post_type' );

/**
 * Return global slider playback configuration.
 */
function jt_get_slider_settings() {
	$defaults = array(
		'mode'         => 'mixed', // 'image' | 'video' | 'mixed'
		'autoplay'     => true,
		'interval'     => 6000,
		'pauseOnHover' => true,
		'showArrows'   => true,
		'showDots'     => true,
	);
	$saved    = get_option( 'jt_slider_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$merged            = wp_parse_args( $saved, $defaults );
	$merged['mode']    = in_array( $merged['mode'], array( 'image', 'video', 'mixed' ), true ) ? $merged['mode'] : 'mixed';
	$merged['interval'] = max( 2500, min( 20000, (int) $merged['interval'] ) );
	$merged['autoplay'] = ! empty( $merged['autoplay'] );
	$merged['pauseOnHover'] = ! empty( $merged['pauseOnHover'] );
	$merged['showArrows']   = ! empty( $merged['showArrows'] );
	$merged['showDots']     = ! empty( $merged['showDots'] );
	return $merged;
}

/**
 * Starter slide blueprints used on first activation / empty DB state.
 */
function jt_get_default_hero_slides() {
	$img   = JT_THEME_URI . '/assets/images/products/';
	$video = JT_THEME_URI . '/assets/videos/jt-fashion-showcase.mp4';
	$phone = get_theme_mod( 'jt_contact_phone', '+92 334 8829157' );
	$wa    = 'https://wa.me/' . ( preg_replace( '/\D+/', '', $phone ) ?: '923348829157' );

	return array(
		array(
			'title'           => 'Winter Elegance, Woven for You',
			'mediaType'       => 'image',
			'desktopImage'    => $img . 'jt-hero-exclusive-collection.jpg',
			'mobileImage'     => $img . 'jt-hero-exclusive-collection.jpg',
			'mp4Url'          => '',
			'webmUrl'         => '',
			'posterUrl'       => $img . 'jt-hero-exclusive-collection.jpg',
			'eyebrow'         => 'JT Collections — Your Identity, Our Design',
			'heading'         => 'Winter Elegance, Woven for You',
			'subheading'      => 'Unstitched Luxury Collections',
			'description'     => 'Authentic unstitched 2-piece & 3-piece embroidered suits across Dhanak, Khaddar, Linen, and Digital Karandi — ready for custom tailoring across Pakistan.',
			'primaryLabel'    => 'Shop Winter Collection',
			'primaryUrl'      => home_url( '/shop/' ),
			'secondaryLabel'  => 'WhatsApp ' . $phone,
			'secondaryUrl'    => $wa,
			'bgColor'         => '#071F35',
			'overlayColor'    => 'rgba(7, 31, 53, 0.55)',
			'textAlign'       => 'left',
			'focalPosition'   => 'center top',
			'order'           => 1,
			'active'          => true,
			'startDate'       => '',
			'endDate'         => '',
		),
		array(
			'title'           => 'Winter Collection 2026 Runway Showcase',
			'mediaType'       => 'video',
			'desktopImage'    => $img . 'ap-1512-dhanak-ivory-blue.jpg',
			'mobileImage'     => $img . 'ap-1512-dhanak-ivory-blue.jpg',
			'mp4Url'          => $video,
			'webmUrl'         => '',
			'posterUrl'       => $img . 'ap-1512-dhanak-ivory-blue.jpg',
			'eyebrow'         => 'Runway Motion — Muted Autoplay',
			'heading'         => 'Intricate Embroidery in Every Thread',
			'subheading'      => 'Premium Embroidered Suits',
			'description'     => 'Laser-cut boring daman, wool shawls, and signature winter weaves crafted in limited seasonal editions with nationwide Cash on Delivery.',
			'primaryLabel'    => 'Explore Dhanak',
			'primaryUrl'      => home_url( '/product-category/dhanak/' ),
			'secondaryLabel'  => 'View All Designs',
			'secondaryUrl'    => home_url( '/shop/' ),
			'bgColor'         => '#071F35',
			'overlayColor'    => 'rgba(7, 31, 53, 0.45)',
			'textAlign'       => 'left',
			'focalPosition'   => 'center center',
			'order'           => 2,
			'active'          => true,
			'startDate'       => '',
			'endDate'         => '',
		),
		array(
			'title'           => 'Pure Woven Khaddar & Karandi 3PC',
			'mediaType'       => 'image',
			'desktopImage'    => $img . 'd-6739-khaddar-olive-gold.jpg',
			'mobileImage'     => $img . 'd-6739-khaddar-olive-gold.jpg',
			'mp4Url'          => '',
			'webmUrl'         => '',
			'posterUrl'       => $img . 'd-6739-khaddar-olive-gold.jpg',
			'eyebrow'         => 'New Seasonal Arrivals',
			'heading'         => 'Timeless Pakistani Khaddar & Karandi',
			'subheading'      => 'Crafted for Winter Festivities',
			'description'     => 'Rich olive, maroon, emerald, and ivory palettes with embroidered necklines and pure karandi/khaddar shawls.',
			'primaryLabel'    => 'Shop Khaddar Collection',
			'primaryUrl'      => home_url( '/product-category/khaddar/' ),
			'secondaryLabel'  => 'Contact Studio',
			'secondaryUrl'    => home_url( '/contact/' ),
			'bgColor'         => '#09233D',
			'overlayColor'    => 'rgba(7, 31, 53, 0.5)',
			'textAlign'       => 'left',
			'focalPosition'   => 'center top',
			'order'           => 3,
			'active'          => true,
			'startDate'       => '',
			'endDate'         => '',
		),
	);
}

/**
 * Save a single jt_hero_slide post + meta cleanly.
 */
function jt_save_hero_slide_post( $data, $slide_id = 0 ) {
	$title      = sanitize_text_field( (string) ( $data['heading'] ?? $data['title'] ?? 'Hero Slide' ) );
	$menu_order = max( 0, (int) ( $data['order'] ?? 1 ) );

	$post_args = array(
		'post_title'  => $title ? $title : 'Hero Slide',
		'post_type'   => 'jt_hero_slide',
		'post_status' => 'publish',
		'menu_order'  => $menu_order,
	);
	if ( $slide_id > 0 ) {
		$post_args['ID'] = $slide_id;
		$saved_id        = wp_update_post( $post_args, true );
	} else {
		$saved_id = wp_insert_post( $post_args, true );
	}
	if ( is_wp_error( $saved_id ) || ! $saved_id ) {
		return $saved_id;
	}

	$meta_map = array(
		'_jt_slide_media_type'     => in_array( ( $data['mediaType'] ?? 'image' ), array( 'image', 'video' ), true ) ? $data['mediaType'] : 'image',
		'_jt_slide_desktop_image'  => esc_url_raw( (string) ( $data['desktopImage'] ?? '' ) ),
		'_jt_slide_mobile_image'   => esc_url_raw( (string) ( $data['mobileImage'] ?? '' ) ),
		'_jt_slide_mp4_url'        => esc_url_raw( (string) ( $data['mp4Url'] ?? '' ) ),
		'_jt_slide_webm_url'       => esc_url_raw( (string) ( $data['webmUrl'] ?? '' ) ),
		'_jt_slide_poster_url'     => esc_url_raw( (string) ( $data['posterUrl'] ?? '' ) ),
		'_jt_slide_eyebrow'        => sanitize_text_field( (string) ( $data['eyebrow'] ?? '' ) ),
		'_jt_slide_heading'        => sanitize_text_field( (string) ( $data['heading'] ?? '' ) ),
		'_jt_slide_subheading'     => sanitize_text_field( (string) ( $data['subheading'] ?? '' ) ),
		'_jt_slide_description'    => sanitize_textarea_field( (string) ( $data['description'] ?? '' ) ),
		'_jt_slide_primary_label'  => sanitize_text_field( (string) ( $data['primaryLabel'] ?? 'Shop Now' ) ),
		'_jt_slide_primary_url'    => esc_url_raw( (string) ( $data['primaryUrl'] ?? home_url( '/shop/' ) ) ),
		'_jt_slide_secondary_label'=> sanitize_text_field( (string) ( $data['secondaryLabel'] ?? '' ) ),
		'_jt_slide_secondary_url'  => esc_url_raw( (string) ( $data['secondaryUrl'] ?? '' ) ),
		'_jt_slide_bg_color'       => jt_sanitize_color_value( $data['bgColor'] ?? '#071F35' ),
		'_jt_slide_overlay_color'  => jt_sanitize_color_value( $data['overlayColor'] ?? 'rgba(7, 31, 53, 0.5)' ),
		'_jt_slide_text_align'     => jt_sanitize_text_align( $data['textAlign'] ?? 'left' ),
		'_jt_slide_focal_position' => jt_sanitize_media_position( $data['focalPosition'] ?? 'center top' ),
		'_jt_slide_active'         => ! empty( $data['active'] ) ? '1' : '0',
		'_jt_slide_start_date'     => sanitize_text_field( (string) ( $data['startDate'] ?? '' ) ),
		'_jt_slide_end_date'       => sanitize_text_field( (string) ( $data['endDate'] ?? '' ) ),
	);

	foreach ( $meta_map as $k => $v ) {
		update_post_meta( $saved_id, $k, $v );
	}

	return (int) $saved_id;
}

/**
 * Seed initial starter slides once so WP Slider Manager starts populated without hardcoded JSX dependency.
 */
function jt_seed_initial_hero_slides() {
	if ( '1' === get_option( 'jt_hero_slides_seeded_v1' ) ) {
		return;
	}
	$existing = get_posts(
		array(
			'post_type'      => 'jt_hero_slide',
			'posts_per_page' => 1,
			'post_status'    => 'any',
			'fields'         => 'ids',
		)
	);
	if ( empty( $existing ) ) {
		foreach ( jt_get_default_hero_slides() as $slide ) {
			jt_save_hero_slide_post( $slide );
		}
	}
	update_option( 'jt_hero_slides_seeded_v1', '1' );
}
add_action( 'init', 'jt_seed_initial_hero_slides', 20 );

/**
 * Normalize a jt_hero_slide WP_Post to frontend/REST structure.
 */
function jt_normalize_hero_slide( $post ) {
	$id = (int) $post->ID;
	return array(
		'id'             => $id,
		'title'          => $post->post_title,
		'mediaType'      => get_post_meta( $id, '_jt_slide_media_type', true ) ?: 'image',
		'desktopImage'   => (string) get_post_meta( $id, '_jt_slide_desktop_image', true ),
		'mobileImage'    => (string) get_post_meta( $id, '_jt_slide_mobile_image', true ),
		'mp4Url'         => (string) get_post_meta( $id, '_jt_slide_mp4_url', true ),
		'webmUrl'        => (string) get_post_meta( $id, '_jt_slide_webm_url', true ),
		'posterUrl'      => (string) get_post_meta( $id, '_jt_slide_poster_url', true ),
		'eyebrow'        => (string) get_post_meta( $id, '_jt_slide_eyebrow', true ),
		'heading'        => (string) ( get_post_meta( $id, '_jt_slide_heading', true ) ?: $post->post_title ),
		'subheading'     => (string) get_post_meta( $id, '_jt_slide_subheading', true ),
		'description'    => (string) get_post_meta( $id, '_jt_slide_description', true ),
		'primaryLabel'   => (string) get_post_meta( $id, '_jt_slide_primary_label', true ),
		'primaryUrl'     => (string) get_post_meta( $id, '_jt_slide_primary_url', true ),
		'secondaryLabel' => (string) get_post_meta( $id, '_jt_slide_secondary_label', true ),
		'secondaryUrl'   => (string) get_post_meta( $id, '_jt_slide_secondary_url', true ),
		'bgColor'        => (string) ( get_post_meta( $id, '_jt_slide_bg_color', true ) ?: '#071F35' ),
		'overlayColor'   => (string) ( get_post_meta( $id, '_jt_slide_overlay_color', true ) ?: 'rgba(7, 31, 53, 0.5)' ),
		'textAlign'      => (string) ( get_post_meta( $id, '_jt_slide_text_align', true ) ?: 'left' ),
		'focalPosition'  => (string) ( get_post_meta( $id, '_jt_slide_focal_position', true ) ?: 'center top' ),
		'order'          => (int) $post->menu_order,
		'active'         => '0' !== get_post_meta( $id, '_jt_slide_active', true ),
		'startDate'      => (string) get_post_meta( $id, '_jt_slide_start_date', true ),
		'endDate'        => (string) get_post_meta( $id, '_jt_slide_end_date', true ),
	);
}

/**
 * Fetch normalized hero slides for Admin (all) or Storefront (active + scheduled + mode-filtered).
 */
function jt_get_hero_slides( $args = array() ) {
	$only_active  = ! empty( $args['only_active'] );
	$respect_mode = ! empty( $args['respect_mode'] );
	$settings     = jt_get_slider_settings();
	$today        = current_time( 'Y-m-d' );

	$posts = get_posts(
		array(
			'post_type'      => 'jt_hero_slide',
			'posts_per_page' => 50,
			'post_status'    => 'publish',
			'orderby'        => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
		)
	);

	$slides = array_map( 'jt_normalize_hero_slide', $posts );
	if ( empty( $slides ) ) {
		$slides = jt_get_default_hero_slides();
		foreach ( $slides as $idx => &$d ) {
			$d['id'] = 'default-' . ( $idx + 1 );
		}
		unset( $d );
	}

	if ( $only_active ) {
		$slides = array_values(
			array_filter(
				$slides,
				function ( $s ) use ( $today ) {
					if ( empty( $s['active'] ) ) {
						return false;
					}
					if ( ! empty( $s['startDate'] ) && $today < $s['startDate'] ) {
						return false;
					}
					if ( ! empty( $s['endDate'] ) && $today > $s['endDate'] ) {
						return false;
					}
					return true;
				}
			)
		);
	}

	if ( $respect_mode && 'mixed' !== $settings['mode'] && ! empty( $slides ) ) {
		$typed = array_values(
			array_filter(
				$slides,
				function ( $s ) use ( $settings ) {
					return $s['mediaType'] === $settings['mode'];
				}
			)
		);
		if ( ! empty( $typed ) ) {
			$slides = $typed;
		}
	}

	return $slides;
}
