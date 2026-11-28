<?php
/**
 * Theme Setup, Menu Registration, Customizer Settings, and Fallbacks
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'jt_collections_setup' ) ) {
	function jt_collections_setup() {
		load_theme_textdomain( 'jt-collections', JT_THEME_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'menus' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'customize-selective-refresh-widgets' );

		add_theme_support(
			'custom-logo',
			array(
				'height'      => 120,
				'width'       => 320,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// WooCommerce compatibility & product gallery features.
		add_theme_support(
			'woocommerce',
			array(
				'thumbnail_image_width' => 600,
				'single_image_width'    => 900,
				'product_grid'          => array(
					'default_rows'    => 3,
					'min_rows'        => 1,
					'default_columns' => 4,
					'min_columns'     => 2,
					'max_columns'     => 4,
				),
			)
		);
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );

		// Register Appearance -> Menus locations.
		register_nav_menus(
			array(
				'primary'           => esc_html__( 'Primary Header Menu (Desktop & Dropdowns)', 'jt-collections' ),
				'mobile'            => esc_html__( 'Mobile Navigation Menu', 'jt-collections' ),
				'footer_categories' => esc_html__( 'Footer — Category Navigation', 'jt-collections' ),
				'footer_company'    => esc_html__( 'Footer — Company Menu', 'jt-collections' ),
				'footer_support'    => esc_html__( 'Footer — Customer Support Menu', 'jt-collections' ),
			)
		);

		add_image_size( 'jt-category-card', 800, 960, true );
		add_image_size( 'jt-product-card', 700, 880, true );
	}
}
add_action( 'after_setup_theme', 'jt_collections_setup' );

/**
 * Register Widget Areas (Appearance -> Widgets).
 */
function jt_collections_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Shop Filter Sidebar', 'jt-collections' ),
			'id'            => 'jt-shop-sidebar',
			'description'   => esc_html__( 'Widgets displayed on the Shop and Category pages.', 'jt-collections' ),
			'before_widget' => '<section id="%1$s" class="jt-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="jt-widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer Brand Column', 'jt-collections' ),
			'id'            => 'jt-footer-brand',
			'description'   => esc_html__( 'Optional widget area inside the footer brand section.', 'jt-collections' ),
			'before_widget' => '<div id="%1$s" class="jt-footer-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="jt-footer-heading">',
			'after_title'   => '</h4>',
		)
	);
}
add_action( 'widgets_init', 'jt_collections_widgets_init' );

/**
 * Register Appearance -> Customize Options.
 */
function jt_collections_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'jt_branding_section',
		array(
			'title'    => __( 'JT Collections — Branding & Hero', 'jt-collections' ),
			'priority' => 25,
		)
	);

	$settings = array(
		'jt_announcement_text' => array(
			'default' => 'Free Nationwide Delivery Above PKR 5,000 • New Khadar, Lelan & Dhank Luxury Suits Live Now',
			'label'   => __( 'Top Announcement Bar Text', 'jt-collections' ),
			'type'    => 'text',
		),
		'jt_hero_eyebrow'      => array(
			'default' => 'Luxury Pakistani Couture',
			'label'   => __( 'Hero Eyebrow Badge', 'jt-collections' ),
			'type'    => 'text',
		),
		'jt_hero_title'        => array(
			'default' => 'Your Identity, Our Design',
			'label'   => __( 'Hero Headline', 'jt-collections' ),
			'type'    => 'text',
		),
		'jt_hero_subtitle'     => array(
			'default' => 'Premium clothing collections crafted in signature Khadar, Lelan, and Dhank fabrics for modern elegance.',
			'label'   => __( 'Hero Subtitle', 'jt-collections' ),
			'type'    => 'textarea',
		),
		'jt_hero_cta_text'     => array(
			'default' => 'Explore Collections',
			'label'   => __( 'Hero Primary CTA Label', 'jt-collections' ),
			'type'    => 'text',
		),
		'jt_contact_phone'     => array(
			'default' => '+92 300 1234567',
			'label'   => __( 'Contact Phone / WhatsApp', 'jt-collections' ),
			'type'    => 'text',
		),
		'jt_contact_email'     => array(
			'default' => 'concierge@jtcolections.com',
			'label'   => __( 'Contact Email', 'jt-collections' ),
			'type'    => 'text',
		),
	);

	foreach ( $settings as $key => $cfg ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $cfg['default'],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $cfg['label'],
				'section' => 'jt_branding_section',
				'type'    => $cfg['type'],
			)
		);
	}

	// Theme Accent Colors.
	$wp_customize->add_setting(
		'jt_primary_color',
		array(
			'default'           => '#5B21B6',
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'jt_primary_color',
			array(
				'label'   => __( 'Brand Primary Color', 'jt-collections' ),
				'section' => 'colors',
			)
		)
	);

	$wp_customize->add_setting(
		'jt_gold_color',
		array(
			'default'           => '#C59B27',
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'jt_gold_color',
			array(
				'label'   => __( 'Luxury Gold Accent Color', 'jt-collections' ),
				'section' => 'colors',
			)
		)
	);
}
add_action( 'customize_register', 'jt_collections_customize_register' );

/**
 * Helper to return structured fallback navigation links matching JT Collections IA.
 */
function jt_get_default_nav_structure() {
	$shop_url = function_exists( 'wc_get_page_permalink' ) && wc_get_page_id( 'shop' ) > 0
		? get_permalink( wc_get_page_id( 'shop' ) )
		: home_url( '/shop/' );

	return array(
		array(
			'label' => 'Home',
			'url'   => home_url( '/' ),
		),
		array(
			'label'    => 'Shop',
			'url'      => $shop_url,
			'children' => array(
				array( 'label' => 'All Products', 'url' => $shop_url ),
				array( 'label' => 'Khadar', 'url' => home_url( '/product-category/khadar/' ) ),
				array( 'label' => 'Lelan', 'url' => home_url( '/product-category/lelan/' ) ),
				array( 'label' => 'Dhank', 'url' => home_url( '/product-category/dhank/' ) ),
				array( 'label' => 'New Arrivals', 'url' => home_url( '/new-arrivals/' ) ),
				array( 'label' => 'Best Sellers', 'url' => home_url( '/best-sellers/' ) ),
			),
		),
		array(
			'label' => 'Khadar',
			'url'   => home_url( '/product-category/khadar/' ),
		),
		array(
			'label' => 'Lelan',
			'url'   => home_url( '/product-category/lelan/' ),
		),
		array(
			'label' => 'Dhank',
			'url'   => home_url( '/product-category/dhank/' ),
		),
		array(
			'label'    => 'Company',
			'url'      => home_url( '/about-us/' ),
			'children' => array(
				array( 'label' => 'About Us', 'url' => home_url( '/about-us/' ) ),
				array( 'label' => 'Contact Us', 'url' => home_url( '/contact-us/' ) ),
				array( 'label' => 'Our Story', 'url' => home_url( '/our-story/' ) ),
			),
		),
		array(
			'label'    => 'Customer Support',
			'url'      => home_url( '/faqs/' ),
			'children' => array(
				array( 'label' => 'Shipping Policy', 'url' => home_url( '/shipping-policy/' ) ),
				array( 'label' => 'Return Policy', 'url' => home_url( '/return-policy/' ) ),
				array( 'label' => 'Privacy Policy', 'url' => home_url( '/privacy-policy/' ) ),
				array( 'label' => 'FAQs', 'url' => home_url( '/faqs/' ) ),
			),
		),
		array(
			'label' => 'About',
			'url'   => home_url( '/about-us/' ),
		),
		array(
			'label' => 'Contact',
			'url'   => home_url( '/contact-us/' ),
		),
	);
}

/**
 * Fallback Desktop Menu (used if no WordPress menu is assigned to 'primary').
 */
function jt_primary_menu_fallback() {
	$items = jt_get_default_nav_structure();
	echo '<ul class="jt-nav-menu" role="menubar">';
	foreach ( $items as $item ) {
		$has_children = ! empty( $item['children'] );
		echo '<li class="jt-nav-item ' . ( $has_children ? 'has-dropdown' : '' ) . '" role="none">';
		echo '<a href="' . esc_url( $item['url'] ) . '" class="jt-nav-link" role="menuitem"' . ( $has_children ? ' aria-haspopup="true" aria-expanded="false"' : '' ) . '>';
		echo esc_html( $item['label'] );
		if ( $has_children ) {
			echo ' <svg class="jt-chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>';
		}
		echo '</a>';
		if ( $has_children ) {
			echo '<ul class="jt-dropdown-menu" role="menu">';
			foreach ( $item['children'] as $child ) {
				echo '<li class="jt-nav-item" role="none"><a href="' . esc_url( $child['url'] ) . '" class="jt-dropdown-link" role="menuitem">' . esc_html( $child['label'] ) . '</a></li>';
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Fallback Mobile Menu (with expandable dropdowns).
 */
function jt_mobile_menu_fallback() {
	$items = jt_get_default_nav_structure();
	echo '<ul class="jt-mobile-menu">';
	foreach ( $items as $item ) {
		$has_children = ! empty( $item['children'] );
		echo '<li class="jt-mobile-item ' . ( $has_children ? 'has-mobile-dropdown' : '' ) . '">';
		echo '<div class="jt-mobile-row">';
		echo '<a href="' . esc_url( $item['url'] ) . '" class="jt-mobile-link">' . esc_html( $item['label'] ) . '</a>';
		if ( $has_children ) {
			echo '<button type="button" class="jt-mobile-submenu-toggle" aria-expanded="false" aria-label="Toggle submenu"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"></polyline></svg></button>';
		}
		echo '</div>';
		if ( $has_children ) {
			echo '<ul class="jt-mobile-submenu" hidden>';
			foreach ( $item['children'] as $child ) {
				echo '<li class="jt-mobile-item"><div class="jt-mobile-row"><a href="' . esc_url( $child['url'] ) . '" class="jt-mobile-sublink">' . esc_html( $child['label'] ) . '</a></div></li>';
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}
