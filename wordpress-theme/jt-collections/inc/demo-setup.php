<?php
/**
 * Automatic Theme Activation Bootstrapper & Appearance -> JT Theme Setup Panel
 *
 * Provisions pages across all 15 storefront screens, WordPress Appearance -> Menus,
 * and Dhanak / Khaddar / Linen / Karandi WooCommerce categories.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Single source of truth for all provisioned JT Collections storefront & policy pages.
 */
function jt_get_storefront_pages_config() {
	return array(
		'home'            => array( 'title' => 'Home', 'content' => '', 'template' => '' ),
		'shop'            => array( 'title' => 'Shop', 'content' => '', 'template' => '' ),
		'cart'            => array( 'title' => 'Cart', 'content' => '[woocommerce_cart]', 'template' => '' ),
		'checkout'        => array( 'title' => 'Checkout', 'content' => '[woocommerce_checkout]', 'template' => '' ),
		'about-us'        => array( 'title' => 'About Us', 'content' => 'JT Collections — Unstitched luxury fabrics across Dhanak, Khaddar, Linen & Karandi.', 'template' => 'page-templates/template-about.php' ),
		'wishlist'        => array( 'title' => 'Wishlist', 'content' => '', 'template' => 'page-templates/template-wishlist.php' ),
		'track-order'     => array( 'title' => 'Track Order', 'content' => '', 'template' => 'page-templates/template-track-order.php' ),
		'blog'            => array( 'title' => 'Blog', 'content' => '', 'template' => 'page-templates/template-blog.php' ),
		'contact'         => array( 'title' => 'Contact', 'content' => 'Order unstitched Dhanak, Khaddar, Linen & Karandi suits via WhatsApp +92 334 8829157 or email tayyabjavaid71@gmail.com.', 'template' => 'page-templates/template-contact.php' ),
		'my-account'      => array( 'title' => 'My Account', 'content' => '[woocommerce_my_account]', 'template' => 'page-templates/template-my-account.php' ),
		'login'           => array( 'title' => 'Login', 'content' => '', 'template' => 'page-templates/template-login.php' ),
		'forgot-password' => array( 'title' => 'Forgot Password', 'content' => '', 'template' => 'page-templates/template-forgot-password.php' ),
		'faq'             => array( 'title' => 'FAQ', 'content' => '', 'template' => 'page-templates/template-policy.php' ),
		'shipping-policy' => array( 'title' => 'Shipping Policy', 'content' => '', 'template' => 'page-templates/template-policy.php' ),
		'returns-policy'  => array( 'title' => 'Returns Policy', 'content' => '', 'template' => 'page-templates/template-policy.php' ),
		'privacy-policy'  => array( 'title' => 'Privacy Policy', 'content' => '', 'template' => 'page-templates/template-policy.php' ),
	);
}

/**
 * Import/update a bundled theme brand image (logo.png or favicon.png) into the WordPress Media Library.
 */
function jt_import_brand_file_to_media_library( $src_path, $dest_filename, $asset_tag, $title ) {
	if ( ! file_exists( $src_path ) ) {
		return 0;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_jt_brand_asset',
			'meta_value'     => $asset_tag,
		)
	);

	if ( ! empty( $existing ) ) {
		$att_id   = (int) $existing[0];
		$att_file = function_exists( 'get_attached_file' ) ? get_attached_file( $att_id ) : '';
		if (
			$att_file &&
			file_exists( $att_file ) &&
			( @filesize( $src_path ) !== @filesize( $att_file ) || @md5_file( $src_path ) !== @md5_file( $att_file ) )
		) {
			@copy( $src_path, $att_file );
			if ( ! function_exists( 'wp_generate_attachment_metadata' ) ) {
				require_once ABSPATH . 'wp-admin/includes/file.php';
				require_once ABSPATH . 'wp-admin/includes/image.php';
				require_once ABSPATH . 'wp-admin/includes/media.php';
			}
			$regen = wp_generate_attachment_metadata( $att_id, $att_file );
			if ( ! is_wp_error( $regen ) && ! empty( $regen ) ) {
				wp_update_attachment_metadata( $att_id, $regen );
			}
		}
		return $att_id;
	}

	$upload_dir = wp_upload_dir();
	if ( ! empty( $upload_dir['error'] ) ) {
		return 0;
	}

	$target_dir = trailingslashit( $upload_dir['basedir'] ) . 'jt-branding';
	if ( ! file_exists( $target_dir ) ) {
		wp_mkdir_p( $target_dir );
	}

	$dest_file = trailingslashit( $target_dir ) . $dest_filename;
	@copy( $src_path, $dest_file );
	if ( ! file_exists( $dest_file ) ) {
		return 0;
	}

	$filetype  = wp_check_filetype( $dest_file, null );
	$attach_id = wp_insert_attachment(
		array(
			'guid'           => trailingslashit( $upload_dir['baseurl'] ) . 'jt-branding/' . $dest_filename,
			'post_mime_type' => $filetype['type'] ? $filetype['type'] : 'image/png',
			'post_title'     => sanitize_text_field( $title ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$dest_file
	);

	if ( ! $attach_id || is_wp_error( $attach_id ) ) {
		return 0;
	}

	if ( ! function_exists( 'wp_generate_attachment_metadata' ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
	}
	$attach_data = wp_generate_attachment_metadata( $attach_id, $dest_file );
	if ( ! is_wp_error( $attach_data ) && ! empty( $attach_data ) ) {
		wp_update_attachment_metadata( $attach_id, $attach_data );
	}
	update_post_meta( $attach_id, '_jt_brand_asset', $asset_tag );
	update_post_meta( $attach_id, '_wp_attachment_image_alt', sanitize_text_field( $title ) );

	return (int) $attach_id;
}

/**
 * Automatically import transparent HD logo.png and shield favicon.png into WP Media Library,
 * Appearance -> Customize -> Site Identity (custom_logo) and Site Icon.
 */
function jt_sync_bundled_brand_assets_to_wp( $force = false ) {
	$logo_id = jt_import_brand_file_to_media_library(
		JT_THEME_DIR . '/assets/images/logo.png',
		'jt-collections-logo-hd.png',
		'hd-logo-v2',
		'JT Collections — Your Identity, Our Design'
	);
	$fav_id  = jt_import_brand_file_to_media_library(
		JT_THEME_DIR . '/assets/images/favicon.png',
		'jt-collections-favicon-hd.png',
		'hd-favicon-v2',
		'JT Collections Shield Emblem'
	);

	$asset_sync_ver = get_option( 'jt_brand_asset_sync_ver', '' );
	$cur_custom     = (int) get_theme_mod( 'custom_logo', 0 );
	if ( $logo_id && ( $force || ! $cur_custom || '2.9.4' !== $asset_sync_ver ) ) {
		set_theme_mod( 'custom_logo', $logo_id );
		set_theme_mod( 'jt_prefer_bundled_logo', false );
	}

	$cur_icon = (int) get_option( 'site_icon', 0 );
	if ( $fav_id && ( $force || ! $cur_icon || '2.9.4' !== $asset_sync_ver ) ) {
		update_option( 'site_icon', $fav_id );
	}

	update_option( 'jt_brand_asset_sync_ver', '2.9.4' );
	return array(
		'logo_id' => $logo_id,
		'fav_id'  => $fav_id,
	);
}

/**
 * Helper: insert a WordPress nav menu item linked to an actual Page or Product Category (with URL fallback).
 */
function jt_add_nav_menu_item_smart( $menu_id, $title, $url, $parent_id = 0, $page_id = 0, $tax_slug = '' ) {
	if ( $tax_slug && taxonomy_exists( 'product_cat' ) ) {
		$term = get_term_by( 'slug', $tax_slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			return wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => $title,
					'menu-item-object'    => 'product_cat',
					'menu-item-object-id' => (int) $term->term_id,
					'menu-item-type'      => 'taxonomy',
					'menu-item-parent-id' => (int) $parent_id,
					'menu-item-status'    => 'publish',
				)
			);
		}
	}
	if ( $page_id > 0 ) {
		return wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => $title,
				'menu-item-object'    => 'page',
				'menu-item-object-id' => (int) $page_id,
				'menu-item-type'      => 'post_type',
				'menu-item-parent-id' => (int) $parent_id,
				'menu-item-status'    => 'publish',
			)
		);
	}
	return wp_update_nav_menu_item(
		$menu_id,
		0,
		array(
			'menu-item-title'     => $title,
			'menu-item-url'       => $url,
			'menu-item-parent-id' => (int) $parent_id,
			'menu-item-status'    => 'publish',
		)
	);
}
function jt_provision_theme_defaults( $force = false ) {
	$pages = jt_get_storefront_pages_config();

	$page_ids = array();
	foreach ( $pages as $slug => $data ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$page_ids[ $slug ] = $existing->ID;
			if ( ! empty( $data['template'] ) && '' === get_post_meta( $existing->ID, '_wp_page_template', true ) ) {
				update_post_meta( $existing->ID, '_wp_page_template', $data['template'] );
			}
		} else {
			$new_id = wp_insert_post(
				array(
					'post_title'   => $data['title'],
					'post_name'    => $slug,
					'post_content' => $data['content'],
					'post_status'  => 'publish',
					'post_type'    => 'page',
				)
			);
			if ( $new_id && ! is_wp_error( $new_id ) ) {
				$page_ids[ $slug ] = $new_id;
				if ( ! empty( $data['template'] ) ) {
					update_post_meta( $new_id, '_wp_page_template', $data['template'] );
				}
			}
		}
	}

	if ( ! empty( $page_ids['home'] ) && ( $force || 'posts' === get_option( 'show_on_front' ) ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
	}

	if ( taxonomy_exists( 'product_cat' ) ) {
		$blueprints = jt_get_primary_category_blueprints();
		foreach ( $blueprints as $slug => $cat ) {
			if ( ! term_exists( $slug, 'product_cat' ) ) {
				wp_insert_term(
					$cat['name'],
					'product_cat',
					array(
						'slug'        => $slug,
						'description' => $cat['description'],
					)
				);
			}
		}
	}

	$locations = get_theme_mod( 'nav_menu_locations', array() );

	if ( $force || empty( $locations['primary'] ) ) {
		$menu_name = 'JT Primary Navigation';
		$menu_obj  = wp_get_nav_menu_object( $menu_name );
		if ( $menu_obj && $force ) {
			wp_delete_nav_menu( $menu_obj->term_id );
			$menu_obj = false;
		}

		$menu_id = $menu_obj ? $menu_obj->term_id : wp_create_nav_menu( $menu_name );

		if ( $menu_id && ! is_wp_error( $menu_id ) ) {
			if ( empty( wp_get_nav_menu_items( $menu_id ) ) ) {
				$shop_url = home_url( '/shop/' );

				jt_add_nav_menu_item_smart( $menu_id, 'Home', home_url( '/' ), 0, (int) ( $page_ids['home'] ?? 0 ) );

				$shop_parent = jt_add_nav_menu_item_smart( $menu_id, 'Shop', $shop_url, 0, (int) ( $page_ids['shop'] ?? 0 ) );
				foreach ( array(
					'All Unstitched Suits' => array( 'url' => $shop_url, 'page' => 'shop', 'tax' => '' ),
					'Dhanak Collection'    => array( 'url' => home_url( '/product-category/dhanak/' ), 'page' => '', 'tax' => 'dhanak' ),
					'Khaddar Collection'   => array( 'url' => home_url( '/product-category/khaddar/' ), 'page' => '', 'tax' => 'khaddar' ),
					'Linen Collection'     => array( 'url' => home_url( '/product-category/linen/' ), 'page' => '', 'tax' => 'linen' ),
					'Karandi & Winter'     => array( 'url' => home_url( '/product-category/karandi/' ), 'page' => '', 'tax' => 'karandi' ),
				) as $label => $cfg ) {
					jt_add_nav_menu_item_smart( $menu_id, $label, $cfg['url'], (int) $shop_parent, (int) ( $cfg['page'] ? ( $page_ids[ $cfg['page'] ] ?? 0 ) : 0 ), $cfg['tax'] );
				}

				foreach ( array(
					'Dhanak'   => array( 'url' => home_url( '/product-category/dhanak/' ), 'page' => '', 'tax' => 'dhanak' ),
					'Khaddar'  => array( 'url' => home_url( '/product-category/khaddar/' ), 'page' => '', 'tax' => 'khaddar' ),
					'Linen'    => array( 'url' => home_url( '/product-category/linen/' ), 'page' => '', 'tax' => 'linen' ),
					'Karandi'  => array( 'url' => home_url( '/product-category/karandi/' ), 'page' => '', 'tax' => 'karandi' ),
					'About Us' => array( 'url' => home_url( '/about-us/' ), 'page' => 'about-us', 'tax' => '' ),
					'Blog'     => array( 'url' => home_url( '/blog/' ), 'page' => 'blog', 'tax' => '' ),
					'Contact'  => array( 'url' => home_url( '/contact/' ), 'page' => 'contact', 'tax' => '' ),
				) as $label => $cfg ) {
					jt_add_nav_menu_item_smart( $menu_id, $label, $cfg['url'], 0, (int) ( $cfg['page'] ? ( $page_ids[ $cfg['page'] ] ?? 0 ) : 0 ), $cfg['tax'] );
				}
			}

			$locations['primary'] = $menu_id;
			if ( empty( $locations['mobile'] ) ) {
				$locations['mobile'] = $menu_id;
			}
		}
	}

	$footer_defs = array(
		'footer_categories' => array(
			'name'  => 'JT Quick Links',
			'items' => array(
				'Home'     => array( 'url' => home_url( '/' ), 'page' => 'home' ),
				'Shop'     => array( 'url' => home_url( '/shop/' ), 'page' => 'shop' ),
				'About Us' => array( 'url' => home_url( '/about-us/' ), 'page' => 'about-us' ),
				'Blog'     => array( 'url' => home_url( '/blog/' ), 'page' => 'blog' ),
				'Contact'  => array( 'url' => home_url( '/contact/' ), 'page' => 'contact' ),
			),
		),
		'footer_company'    => array(
			'name'  => 'JT Customer Care',
			'items' => array(
				'Track Order'     => array( 'url' => home_url( '/track-order/' ), 'page' => 'track-order' ),
				'My Wishlist'     => array( 'url' => home_url( '/wishlist/' ), 'page' => 'wishlist' ),
				'My Account'      => array( 'url' => home_url( '/my-account/' ), 'page' => 'my-account' ),
				'FAQ'             => array( 'url' => home_url( '/faq/' ), 'page' => 'faq' ),
				'Shipping Policy' => array( 'url' => home_url( '/shipping-policy/' ), 'page' => 'shipping-policy' ),
				'Returns Policy'  => array( 'url' => home_url( '/returns-policy/' ), 'page' => 'returns-policy' ),
				'Privacy Policy'  => array( 'url' => home_url( '/privacy-policy/' ), 'page' => 'privacy-policy' ),
			),
		),
	);

	foreach ( $footer_defs as $loc => $cfg ) {
		if ( $force || empty( $locations[ $loc ] ) ) {
			$fmenu = wp_get_nav_menu_object( $cfg['name'] );
			if ( $fmenu && $force ) {
				wp_delete_nav_menu( $fmenu->term_id );
				$fmenu = false;
			}
			$fid = $fmenu ? $fmenu->term_id : wp_create_nav_menu( $cfg['name'] );
			if ( $fid && ! is_wp_error( $fid ) ) {
				if ( empty( wp_get_nav_menu_items( $fid ) ) ) {
					foreach ( $cfg['items'] as $label => $item_cfg ) {
						jt_add_nav_menu_item_smart( $fid, $label, $item_cfg['url'], 0, (int) ( $page_ids[ $item_cfg['page'] ] ?? 0 ) );
					}
				}
				$locations[ $loc ] = $fid;
			}
		}
	}

	set_theme_mod( 'nav_menu_locations', $locations );
	if ( function_exists( 'jt_ensure_overrides_table' ) ) {
		jt_ensure_overrides_table();
	}
	flush_rewrite_rules();
}

function jt_on_theme_switch() {
	jt_provision_theme_defaults( false );
	jt_sync_bundled_brand_assets_to_wp( true );
}
add_action( 'after_switch_theme', 'jt_on_theme_switch' );

/**
 * Automatic lightweight post-upload upgrade sync (runs once per theme version).
 */
function jt_maybe_auto_upgrade_theme() {
	if ( defined( 'DOING_AJAX' ) && DOING_AJAX ) {
		return;
	}
	$synced_ver = get_option( 'jt_synced_theme_version', '' );
	if ( JT_THEME_VERSION === $synced_ver ) {
		return;
	}

	update_option( 'jt_synced_theme_version', JT_THEME_VERSION );

	// Upgrade Customizer palette from legacy plum -> Navy #071F35 & Gold #C99A45.
	$cur_primary = strtoupper( (string) get_theme_mod( 'jt_primary_color', '' ) );
	if ( empty( $cur_primary ) || '#5B21B6' === $cur_primary ) {
		set_theme_mod( 'jt_primary_color', '#071F35' );
	}
	$cur_gold = strtoupper( (string) get_theme_mod( 'jt_gold_color', '' ) );
	if ( empty( $cur_gold ) || '#C59B27' === $cur_gold ) {
		set_theme_mod( 'jt_gold_color', '#C99A45' );
	}

	$cur_phone = get_theme_mod( 'jt_contact_phone', '' );
	if ( empty( $cur_phone ) || '+92 300 1234567' === $cur_phone ) {
		set_theme_mod( 'jt_contact_phone', '+92 334 8829157' );
	}
	$cur_email = get_theme_mod( 'jt_contact_email', '' );
	if ( empty( $cur_email ) || 'concierge@jtcolections.com' === $cur_email || 'info@jtcollections.com' === $cur_email ) {
		set_theme_mod( 'jt_contact_email', 'tayyabjavaid71@gmail.com' );
	}
	$contact_page = get_page_by_path( 'contact' );
	if ( $contact_page && ( false !== strpos( $contact_page->post_content, '1234567' ) || false !== strpos( $contact_page->post_content, 'concierge@jtcolections.com' ) ) ) {
		wp_update_post(
			array(
				'ID'           => $contact_page->ID,
				'post_content' => 'Order unstitched Dhanak, Khaddar, Linen & Karandi suits via WhatsApp +92 334 8829157 or email tayyabjavaid71@gmail.com.',
			)
		);
	}

	jt_provision_theme_defaults( false );
	jt_sync_bundled_brand_assets_to_wp( false );

	if ( function_exists( 'jt_attach_theme_product_image' ) ) {
		foreach ( array( 'd-6717-khaddar-sage-coral-1.jpg', 'd-6717-khaddar-sage-coral-2.jpg', 'd-6848-khaddar-black-red.jpg' ) as $fname ) {
			jt_attach_theme_product_image( JT_THEME_URI . '/assets/images/products/' . $fname );
		}
	}

	if ( class_exists( 'WooCommerce' ) && function_exists( 'jt_cleanup_duplicate_wc_products' ) ) {
		jt_cleanup_duplicate_wc_products( false );
	}

	flush_rewrite_rules( false );
	do_action( 'litespeed_purge_all' );
}
add_action( 'init', 'jt_maybe_auto_upgrade_theme', 20 );

function jt_admin_setup_notice() {
	if ( ! current_user_can( 'manage_options' ) || ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && false !== strpos( (string) $screen->id, 'jt-theme-setup' ) ) {
		return;
	}
	$counts = wp_count_posts( 'product' );
	$pub    = isset( $counts->publish ) ? (int) $counts->publish : 0;
	if ( $pub < 34 ) {
		echo '<div class="notice notice-info is-dismissible"><p><strong>JT Collections:</strong> Currently <strong>' . esc_html( $pub ) . '</strong> products published in WooCommerce (starter pack: <strong>34</strong> unstitched suits). Open <a href="' . esc_url( admin_url( 'themes.php?page=jt-theme-setup' ) ) . '"><strong>Appearance &rarr; JT Theme Setup</strong></a> to batch-sync all suits cleanly.</p></div>';
	}
}
add_action( 'admin_notices', 'jt_admin_setup_notice' );

/**
 * Ensure Pages, Products & Product Categories panels remain visible in Appearance -> Menus.
 */
function jt_show_pages_under_appearance_menus( $hidden ) {
	if ( ! is_array( $hidden ) ) {
		return $hidden;
	}
	return array_values(
		array_diff(
			$hidden,
			array( 'add-page', 'add-post-type-page', 'add-product', 'add-post-type-product', 'add-product_cat' )
		)
	);
}
add_filter( 'get_user_option_metaboxhidden_nav-menus', 'jt_show_pages_under_appearance_menus' );

function jt_add_theme_setup_page() {
	add_theme_page(
		__( 'JT Theme Setup', 'jt-collections' ),
		__( 'JT Theme Setup', 'jt-collections' ),
		'manage_options',
		'jt-theme-setup',
		'jt_render_theme_setup_page'
	);

	add_theme_page(
		__( 'JT Store Pages', 'jt-collections' ),
		__( 'JT Store Pages', 'jt-collections' ),
		'manage_options',
		'jt-store-pages',
		'jt_render_store_pages_admin_page'
	);

	if ( function_exists( 'jt_render_slider_manager_page' ) ) {
		add_theme_page(
			__( 'Slider Manager', 'jt-collections' ),
			__( 'JT Slider Manager', 'jt-collections' ),
			'manage_options',
			'jt-appearance-slider-manager',
			'jt_render_slider_manager_page'
		);
	}

	if ( function_exists( 'jt_render_page_media_manager_page' ) ) {
		add_theme_page(
			__( 'Page Media & Banners', 'jt-collections' ),
			__( 'JT Page Media', 'jt-collections' ),
			'manage_options',
			'jt-appearance-page-media',
			'jt_render_page_media_manager_page'
		);
	}

	if ( function_exists( 'jt_render_image_settings_page' ) ) {
		add_theme_page(
			__( 'Image Settings', 'jt-collections' ),
			__( 'JT Image Settings', 'jt-collections' ),
			'manage_options',
			'jt-appearance-image-settings',
			'jt_render_image_settings_page'
		);
	}
}
add_action( 'admin_menu', 'jt_add_theme_setup_page' );

/**
 * Shared table renderer listing all storefront & policy pages (reused in Setup & Appearance -> Store Pages).
 */
function jt_render_store_pages_table() {
	$store_pages = jt_get_storefront_pages_config();
	?>
	<h2 style="margin:0 0 10px;">Storefront &amp; Policy Pages Under Appearance (<?php echo esc_html( count( $store_pages ) ); ?> Pages)</h2>
	<p class="description" style="margin-bottom:12px;">All theme pages are provisioned automatically and appear under WordPress <strong>Pages</strong> and <strong>Appearance &rarr; Menus</strong>. Use the links below to edit or preview any page directly.</p>
	<table class="widefat striped">
		<thead>
			<tr>
				<th>Page Title</th>
				<th>Route Slug</th>
				<th>Assigned Template</th>
				<th>Status</th>
				<th>Actions</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $store_pages as $slug => $cfg ) : ?>
				<?php
				$page_obj = get_page_by_path( $slug );
				$view_url = $page_obj ? get_permalink( $page_obj->ID ) : home_url( '/' . ( 'home' === $slug ? '' : $slug . '/' ) );
				$edit_url = $page_obj ? get_edit_post_link( $page_obj->ID ) : '';
				?>
				<tr>
					<td><strong><?php echo esc_html( $cfg['title'] ); ?></strong></td>
					<td><code>/<?php echo esc_html( 'home' === $slug ? '' : $slug . '/' ); ?></code></td>
					<td><code><?php echo esc_html( $cfg['template'] ? $cfg['template'] : 'Theme / WooCommerce Default' ); ?></code></td>
					<td><?php echo $page_obj ? '✅ Published' : '⚠️ Missing (click Sync All Pages)'; ?></td>
					<td style="display:flex;gap:6px;flex-wrap:wrap;">
						<?php if ( $edit_url ) : ?>
							<a href="<?php echo esc_url( $edit_url ); ?>" class="button button-small">Edit Page</a>
						<?php endif; ?>
						<a href="<?php echo esc_url( $view_url ); ?>" target="_blank" rel="noreferrer" class="button button-small">View Live</a>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}

/**
 * Dedicated Appearance -> JT Store Pages admin screen.
 */
function jt_render_store_pages_admin_page() {
	if ( isset( $_POST['jt_resync_defaults'] ) && check_admin_referer( 'jt_resync_action', 'jt_resync_nonce' ) ) {
		jt_provision_theme_defaults( true );
		echo '<div class="notice notice-success is-dismissible"><p><strong>JT Collections:</strong> All Storefront Pages &amp; Menus synced cleanly!</p></div>';
	}
	?>
	<div class="wrap">
		<h1>JT Collections — Appearance &rarr; Storefront Pages Directory</h1>
		<div style="background:#fff;border:1px solid #ddd;border-radius:8px;padding:20px;max-width:980px;margin-top:16px;">
			<form method="post" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px;">
				<?php wp_nonce_field( 'jt_resync_action', 'jt_resync_nonce' ); ?>
				<button type="submit" name="jt_resync_defaults" value="1" class="button button-primary">Sync Missing Storefront Pages &amp; Menus</button>
				<a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>" class="button button-secondary">Open Appearance &rarr; Menus</a>
				<a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" class="button button-secondary">Open Appearance &rarr; Customize</a>
				<a href="<?php echo esc_url( admin_url( 'themes.php?page=jt-appearance-page-media' ) ); ?>" class="button button-secondary">Edit Page Banners &amp; Images</a>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>" class="button button-secondary">WordPress Pages Editor</a>
			</form>
			<?php jt_render_store_pages_table(); ?>
		</div>
	</div>
	<?php
}

function jt_render_theme_setup_page() {
	if ( isset( $_POST['jt_reset_hd_logo'] ) && check_admin_referer( 'jt_resync_action', 'jt_resync_nonce' ) ) {
		jt_sync_bundled_brand_assets_to_wp( true );
		echo '<div class="notice notice-success is-dismissible"><p><strong>JT Collections:</strong> Bundled transparent HD <code>logo.png</code> &amp; shield favicon imported into Media Library and assigned under Appearance &rarr; Customize!</p></div>';
	}
	if ( isset( $_POST['jt_resync_defaults'] ) && check_admin_referer( 'jt_resync_action', 'jt_resync_nonce' ) ) {
		jt_provision_theme_defaults( true );
		jt_sync_bundled_brand_assets_to_wp( true );
		echo '<div class="notice notice-success is-dismissible"><p><strong>JT Collections:</strong> All Storefront Pages, Appearance Menus, HD Logo, and Unstitched Categories synced cleanly!</p></div>';
	}
	$locations   = get_nav_menu_locations();
	$wc_active   = class_exists( 'WooCommerce' );
	$counts      = $wc_active ? wp_count_posts( 'product' ) : null;
	$wc_count    = ( $counts && isset( $counts->publish ) ) ? (int) $counts->publish : 0;
	$batch_nonce = wp_create_nonce( 'jt_setup_batch_nonce' );
	$active_logo = function_exists( 'jt_get_brand_logo_url' ) ? jt_get_brand_logo_url() : ( JT_THEME_URI . '/assets/images/logo.png' );
	?>
	<div class="wrap">
		<h1>JT Collections — WordPress &amp; WooCommerce Complete Store Setup</h1>
		<div style="background:#fff;border:1px solid #ddd;border-radius:8px;padding:20px;max-width:960px;margin-top:16px;">
			<table class="widefat striped" style="margin-bottom:20px;">
				<tbody>
					<tr>
						<td><strong>Active Header Brand Logo</strong></td>
						<td style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
							<img src="<?php echo esc_url( $active_logo ); ?>" alt="JT Collections Logo" style="height:40px;width:auto;object-fit:contain;background:#fff;padding:4px 8px;border:1px solid #E5DDD0;border-radius:6px;" />
							<span class="description">Synced with <strong>Appearance &rarr; Customize &rarr; Site Identity</strong></span>
						</td>
					</tr>
					<tr><td><strong>Appearance &rarr; Menus Support</strong></td><td><?php echo current_theme_supports( 'menus' ) ? '✅ Enabled' : '❌ Missing'; ?></td></tr>
					<tr><td><strong>Primary Header Menu</strong></td><td><?php echo ! empty( $locations['primary'] ) ? '✅ Assigned' : '⚠️ Fallback active'; ?></td></tr>
					<tr><td><strong>WooCommerce Plugin</strong></td><td><?php echo $wc_active ? '✅ Active' : '⚠️ Not Installed / Inactive'; ?></td></tr>
					<tr><td><strong>Published WooCommerce Products</strong></td><td><strong id="jt-setup-wc-count"><?php echo esc_html( $wc_count ); ?></strong> / 34 Unstitched Designs</td></tr>
					<tr><td><strong>WooCommerce Categories</strong></td><td>Dhanak (<code>/product-category/dhanak/</code>), Khaddar, Linen, Karandi</td></tr>
					<tr><td><strong>Product Showcase Video Asset</strong></td><td><code><?php echo esc_html( JT_THEME_URI . '/assets/videos/jt-fashion-showcase.mp4' ); ?></code></td></tr>
					<tr><td><strong>Headless React REST API</strong></td><td><code><?php echo esc_html( rest_url( 'jt/v1/catalog' ) ); ?></code></td></tr>
				</tbody>
			</table>

			<div style="padding:14px;background:#F8F3EA;border:1px solid #E5DDD0;border-radius:8px;margin-bottom:18px;">
				<h3 style="margin-top:0;">One-Click Timeout-Safe Catalog Tools</h3>
				<div style="display:flex;flex-wrap:wrap;gap:10px;">
					<button type="button" id="jt-batch-import-btn" class="button button-primary button-hero">Import / Update All 34 Unstitched Suits (Batch AJAX)</button>
					<button type="button" id="jt-dedup-clean-btn" class="button button-secondary button-hero">Remove Duplicates &rarr; Keep Exact 34 Suits Only</button>
				</div>
				<div id="jt-batch-progress" style="margin-top:12px;font-weight:600;color:#071F35;"></div>
			</div>

			<form method="post" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:24px;">
				<?php wp_nonce_field( 'jt_resync_action', 'jt_resync_nonce' ); ?>
				<button type="submit" name="jt_resync_defaults" value="1" class="button button-secondary button-hero">Sync All Pages, Menus &amp; Categories</button>
				<button type="submit" name="jt_reset_hd_logo" value="1" class="button button-secondary button-hero">Use Bundled HD Transparent Logo</button>
				<a href="<?php echo esc_url( admin_url( 'themes.php?page=jt-catalog-manager' ) ); ?>" class="button button-secondary button-hero">Manage Suit Prices, Images &amp; Videos</a>
				<a href="<?php echo esc_url( admin_url( 'themes.php?page=jt-appearance-slider-manager' ) ); ?>" class="button button-secondary button-hero">Homepage Slider Manager</a>
				<a href="<?php echo esc_url( admin_url( 'themes.php?page=jt-appearance-page-media' ) ); ?>" class="button button-secondary button-hero">Page Banners &amp; Backgrounds</a>
				<a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>" class="button button-secondary button-hero">Open Appearance &rarr; Menus</a>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>" class="button button-secondary button-hero">All WordPress Pages</a>
			</form>

			<?php jt_render_store_pages_table(); ?>
		</div>
	</div>

	<script>
	(function($){
		var nonce = <?php echo wp_json_encode( $batch_nonce ); ?>;
		var ajaxUrl = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
		var $prog = $('#jt-batch-progress');

		function runBatch(offset) {
			$.post(ajaxUrl, {
				action: 'jt_import_batch',
				nonce: nonce,
				offset: offset,
				force: 1
			}).done(function(res){
				if (!res || !res.success || !res.data || !res.data.ok) {
					$prog.css('color', '#dc2626').text((res && res.data && res.data.message) ? res.data.message : 'Batch error.');
					$('#jt-batch-import-btn').prop('disabled', false);
					return;
				}
				var d = res.data;
				$prog.css('color', '#071F35').text('Synced ' + d.nextOffset + ' of ' + d.total + ' unstitched suits...');
				if (!d.done) {
					runBatch(d.nextOffset);
				} else {
					$('#jt-batch-import-btn').prop('disabled', false);
					$prog.css('color', '#047857').text('All ' + d.total + ' unstitched suits & images synced into WooCommerce! Running cleanup check...');
					runDedup();
				}
			}).fail(function(){
				$('#jt-batch-import-btn').prop('disabled', false);
				$prog.css('color', '#dc2626').text('Request failed — please retry.');
			});
		}

		function runDedup() {
			$.post(ajaxUrl, {
				action: 'jt_cleanup_duplicates',
				nonce: nonce
			}).done(function(res){
				$('#jt-dedup-clean-btn').prop('disabled', false);
				if (res && res.success && res.data) {
					$('#jt-setup-wc-count').text(res.data.remaining);
					$prog.css('color', '#047857').text(res.data.message);
				}
			}).fail(function(){
				$('#jt-dedup-clean-btn').prop('disabled', false);
			});
		}

		$('#jt-batch-import-btn').on('click', function(){
			$(this).prop('disabled', true);
			$prog.css('color', '#071F35').text('Starting batch import (5 suits at a time)...');
			runBatch(0);
		});

		$('#jt-dedup-clean-btn').on('click', function(){
			$(this).prop('disabled', true);
			$prog.css('color', '#071F35').text('Removing duplicate and extra non-catalog items...');
			runDedup();
		});
	})(jQuery);
	</script>
	<?php
}
