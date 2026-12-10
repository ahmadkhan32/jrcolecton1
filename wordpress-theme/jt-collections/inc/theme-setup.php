<?php
/**
 * Theme Setup, Menu Registration, Customizer Settings, Botanical Ornament Helpers & Fallbacks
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

		add_theme_support(
			'woocommerce',
			array(
				'thumbnail_image_width' => 600,
				'single_image_width'    => 900,
				'product_grid'          => array(
					'default_rows'    => 4,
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

		register_nav_menus(
			array(
				'primary'           => esc_html__( 'Primary Header Menu (Desktop & Dropdowns)', 'jt-collections' ),
				'mobile'            => esc_html__( 'Mobile Navigation Menu', 'jt-collections' ),
				'footer_categories' => esc_html__( 'Footer — Quick Links Menu', 'jt-collections' ),
				'footer_company'    => esc_html__( 'Footer — Customer Care Menu', 'jt-collections' ),
			)
		);

		add_image_size( 'jt-category-card', 750, 1000, false );
		add_image_size( 'jt-product-card', 750, 1000, false );
	}
}
add_action( 'after_setup_theme', 'jt_collections_setup' );

function jt_botanical_corner_svg( $position = 'top-left', $dark = false ) {
	$stroke = $dark ? 'rgba(201,154,69,0.22)' : 'rgba(201,154,69,0.28)';
	$fill   = $dark ? 'rgba(201,154,69,0.06)' : 'rgba(201,154,69,0.09)';
	return '<svg aria-hidden="true" viewBox="0 0 180 140" class="jt-botanical-corner jt-corner-' . esc_attr( $position ) . '" fill="none">'
		. '<path d="M8 8C42 18 68 42 82 78M14 4C54 10 92 26 122 52M4 34C32 48 52 72 64 108" stroke="' . esc_attr( $stroke ) . '" stroke-width="1.4" stroke-linecap="round"/>'
		. '<path d="M44 26C56 18 68 20 72 28C60 34 50 32 44 26ZM76 46C88 38 100 40 104 48C92 54 82 52 76 46ZM24 58C36 52 46 56 48 66C36 70 28 66 24 58ZM56 76C66 72 74 78 74 88C64 90 56 84 56 76Z" stroke="' . esc_attr( $stroke ) . '" stroke-width="1.2" fill="' . esc_attr( $fill ) . '"/>'
		. '</svg>';
}

function jt_collections_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Shop Filter Sidebar', 'jt-collections' ),
			'id'            => 'jt-shop-sidebar',
			'description'   => esc_html__( 'Widgets displayed on Shop and Category pages.', 'jt-collections' ),
			'before_widget' => '<section id="%1$s" class="jt-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="jt-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'jt_collections_widgets_init' );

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
			'default' => 'Free Delivery All Over Pakistan (Orders Rs. 5,000+)  |  14-Day Unstitched Fabric Exchange',
			'label'   => __( 'Top Announcement Bar Text', 'jt-collections' ),
			'type'    => 'text',
		),
		'jt_hero_eyebrow'      => array(
			'default' => 'JT Collections — Your Identity, Our Design',
			'label'   => __( 'Hero Eyebrow Badge', 'jt-collections' ),
			'type'    => 'text',
		),
		'jt_hero_title'        => array(
			'default' => 'Winter Elegance, Woven for You',
			'label'   => __( 'Hero Headline', 'jt-collections' ),
			'type'    => 'text',
		),
		'jt_hero_subtitle'     => array(
			'default' => 'Authentic unstitched 2-piece & 3-piece embroidered suits across Dhanak, Khaddar, Linen, and Digital Karandi — ready for custom tailoring.',
			'label'   => __( 'Hero Subtitle', 'jt-collections' ),
			'type'    => 'textarea',
		),
		'jt_contact_phone'     => array(
			'default' => '+92 334 8829157',
			'label'   => __( 'WhatsApp / Contact Number', 'jt-collections' ),
			'type'    => 'text',
		),
		'jt_contact_email'     => array(
			'default' => 'tayyabjavaid71@gmail.com',
			'label'   => __( 'Contact Email', 'jt-collections' ),
			'type'    => 'text',
		),
		'jt_primary_color'     => array(
			'default' => '#071F35',
			'label'   => __( 'Primary Brand Color (Navy)', 'jt-collections' ),
			'type'    => 'text',
		),
		'jt_gold_color'        => array(
			'default' => '#C99A45',
			'label'   => __( 'Accent Gold Color', 'jt-collections' ),
			'type'    => 'text',
		),
		'jt_mobile_per_page'   => array(
			'default' => '6',
			'label'   => __( 'Mobile Shop Products Per Page', 'jt-collections' ),
			'type'    => 'number',
		),
	);

	foreach ( $settings as $key => $cfg ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $cfg['default'],
				'sanitize_callback' => 'number' === $cfg['type'] ? 'absint' : 'sanitize_text_field',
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

	$wp_customize->add_setting(
		'jt_prefer_bundled_logo',
		array(
			'default'           => false,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'jt_prefer_bundled_logo',
		array(
			'label'   => __( 'Always Use Theme HD Transparent Logo (logo.png)', 'jt-collections' ),
			'section' => 'jt_branding_section',
			'type'    => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'jt_collections_customize_register' );

/**
 * Return active brand logo URL (WordPress Customizer Custom Logo or bundled HD transparent logo.png).
 */
function jt_get_brand_logo_url() {
	if ( ! get_theme_mod( 'jt_prefer_bundled_logo', false ) && has_custom_logo() ) {
		$logo_id  = (int) get_theme_mod( 'custom_logo' );
		$logo_src = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
		if ( $logo_src ) {
			return $logo_src;
		}
	}
	return JT_THEME_URI . '/assets/images/logo.png';
}

/**
 * Fallback Site Icon to bundled transparent JT shield favicon.png when Customizer icon is unset.
 */
function jt_site_icon_fallback( $url ) {
	if ( empty( $url ) ) {
		return JT_THEME_URI . '/assets/images/favicon.png';
	}
	return $url;
}
add_filter( 'get_site_icon_url', 'jt_site_icon_fallback' );

/**
 * Brand WordPress wp-login.php with JT Collections HD transparent logo & navy/gold styling.
 */
function jt_custom_login_branding() {
	$logo_url = esc_url( jt_get_brand_logo_url() );
	$icon_url = esc_url( JT_THEME_URI . '/assets/images/favicon.png' );
	echo '<link rel="icon" type="image/png" href="' . $icon_url . '" />';
	echo '<style>
		body.login { background: #F8F3EA; }
		#login h1 a, .login h1 a {
			background-image: url("' . $logo_url . '");
			background-size: contain;
			background-repeat: no-repeat;
			background-position: center;
			width: 240px;
			height: 84px;
			margin-bottom: 16px;
		}
		.login form { border-radius: 14px; border: 1px solid #E5DDD0; box-shadow: 0 12px 32px rgba(7,31,53,0.08); }
		.wp-core-ui .button-primary { background: #071F35; border-color: #071F35; color: #FFFFFF; border-radius: 8px; }
		.wp-core-ui .button-primary:hover { background: #C99A45; border-color: #C99A45; color: #071F35; }
	</style>';
}
add_action( 'login_enqueue_scripts', 'jt_custom_login_branding' );
add_filter( 'login_headerurl', function () { return home_url( '/' ); } );
add_filter( 'login_headertext', function () { return 'JT Collections — Your Identity, Our Design'; } );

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
				array( 'label' => 'All Unstitched Suits', 'url' => $shop_url ),
				array( 'label' => 'Dhanak Collection', 'url' => home_url( '/product-category/dhanak/' ) ),
				array( 'label' => 'Khaddar Collection', 'url' => home_url( '/product-category/khaddar/' ) ),
				array( 'label' => 'Linen Collection', 'url' => home_url( '/product-category/linen/' ) ),
				array( 'label' => 'Karandi & Winter', 'url' => home_url( '/product-category/karandi/' ) ),
			),
		),
		array(
			'label' => 'Dhanak',
			'url'   => home_url( '/product-category/dhanak/' ),
		),
		array(
			'label' => 'Khaddar',
			'url'   => home_url( '/product-category/khaddar/' ),
		),
		array(
			'label' => 'Linen',
			'url'   => home_url( '/product-category/linen/' ),
		),
		array(
			'label' => 'Karandi',
			'url'   => home_url( '/product-category/karandi/' ),
		),
		array(
			'label' => 'About Us',
			'url'   => home_url( '/about-us/' ),
		),
		array(
			'label' => 'Blog',
			'url'   => home_url( '/blog/' ),
		),
		array(
			'label' => 'Contact',
			'url'   => home_url( '/contact/' ),
		),
	);
}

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
