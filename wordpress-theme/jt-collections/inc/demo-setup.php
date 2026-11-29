<?php
/**
 * Automatic Theme Activation Bootstrapper & Appearance -> JT Theme Setup Panel
 *
 * Provisions lightweight pages, WordPress Appearance -> Menus, and
 * Dhanak / Khaddar / Linen / Karandi WooCommerce categories.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jt_provision_theme_defaults( $force = false ) {
	$pages = array(
		'home'     => array( 'title' => 'Home', 'content' => '' ),
		'shop'     => array( 'title' => 'Shop', 'content' => '' ),
		'cart'     => array( 'title' => 'Cart', 'content' => '[woocommerce_cart]' ),
		'checkout' => array( 'title' => 'Checkout', 'content' => '[woocommerce_checkout]' ),
		'contact'  => array( 'title' => 'Contact', 'content' => 'Order unstitched Dhanak, Khaddar, Linen & Karandi suits via WhatsApp +92 300 1234567 or email concierge@jtcolections.com.' ),
	);

	$page_ids = array();
	foreach ( $pages as $slug => $data ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$page_ids[ $slug ] = $existing->ID;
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

				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'  => 'Home',
					'menu-item-url'    => home_url( '/' ),
					'menu-item-status' => 'publish',
				) );

				$shop_parent = wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'  => 'Shop',
					'menu-item-url'    => $shop_url,
					'menu-item-status' => 'publish',
				) );
				foreach ( array(
					'All Unstitched Suits' => $shop_url,
					'Dhanak'               => home_url( '/product-category/dhanak/' ),
					'Khaddar'              => home_url( '/product-category/khaddar/' ),
					'Linen'                => home_url( '/product-category/linen/' ),
					'Karandi & Winter'     => home_url( '/product-category/karandi/' ),
				) as $label => $url ) {
					wp_update_nav_menu_item( $menu_id, 0, array(
						'menu-item-title'     => $label,
						'menu-item-url'       => $url,
						'menu-item-parent-id' => $shop_parent,
						'menu-item-status'    => 'publish',
					) );
				}

				foreach ( array(
					'Dhanak'  => home_url( '/product-category/dhanak/' ),
					'Khaddar' => home_url( '/product-category/khaddar/' ),
					'Linen'   => home_url( '/product-category/linen/' ),
					'Karandi' => home_url( '/product-category/karandi/' ),
					'Contact' => home_url( '/contact/' ),
				) as $label => $url ) {
					wp_update_nav_menu_item( $menu_id, 0, array(
						'menu-item-title'  => $label,
						'menu-item-url'    => $url,
						'menu-item-status' => 'publish',
					) );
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
			'name'  => 'JT Footer Collections',
			'items' => array(
				'All Unstitched Suits' => home_url( '/shop/' ),
				'Dhanak'               => home_url( '/product-category/dhanak/' ),
				'Khaddar'              => home_url( '/product-category/khaddar/' ),
				'Linen'                => home_url( '/product-category/linen/' ),
				'Karandi & Winter'     => home_url( '/product-category/karandi/' ),
			),
		),
		'footer_company'    => array(
			'name'  => 'JT Footer Store',
			'items' => array(
				'Home'     => home_url( '/' ),
				'Shop'     => home_url( '/shop/' ),
				'Cart'     => home_url( '/cart/' ),
				'Checkout' => home_url( '/checkout/' ),
				'Contact'  => home_url( '/contact/' ),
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
					foreach ( $cfg['items'] as $label => $url ) {
						wp_update_nav_menu_item( $fid, 0, array(
							'menu-item-title'  => $label,
							'menu-item-url'    => $url,
							'menu-item-status' => 'publish',
						) );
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
	if ( class_exists( 'WooCommerce' ) && function_exists( 'jt_import_all_products_to_woocommerce' ) ) {
		jt_import_all_products_to_woocommerce( $force );
	}
	flush_rewrite_rules();
}

function jt_on_theme_switch() {
	jt_provision_theme_defaults( false );
}
add_action( 'after_switch_theme', 'jt_on_theme_switch' );

function jt_add_theme_setup_page() {
	add_theme_page(
		__( 'JT Theme Setup', 'jt-collections' ),
		__( 'JT Theme Setup', 'jt-collections' ),
		'manage_options',
		'jt-theme-setup',
		'jt_render_theme_setup_page'
	);
}
add_action( 'admin_menu', 'jt_add_theme_setup_page' );

function jt_render_theme_setup_page() {
	if ( isset( $_POST['jt_resync_defaults'] ) && check_admin_referer( 'jt_resync_action', 'jt_resync_nonce' ) ) {
		jt_provision_theme_defaults( true );
		echo '<div class="notice notice-success is-dismissible"><p><strong>JT Collections:</strong> Pages, Appearance Menus, Unstitched WooCommerce categories, and all 34 catalog products synced!</p></div>';
	}
	if ( isset( $_POST['jt_import_wc_only'] ) && check_admin_referer( 'jt_resync_action', 'jt_resync_nonce' ) ) {
		$res = function_exists( 'jt_import_all_products_to_woocommerce' ) ? jt_import_all_products_to_woocommerce( true ) : array( 'ok' => false, 'message' => 'Importer unavailable' );
		$cls = ! empty( $res['ok'] ) ? 'notice-success' : 'notice-warning';
		echo '<div class="notice ' . esc_attr( $cls ) . ' is-dismissible"><p><strong>JT Collections:</strong> ' . esc_html( $res['message'] ) . '</p></div>';
	}
	$locations   = get_nav_menu_locations();
	$wc_active   = class_exists( 'WooCommerce' );
	$wc_count    = $wc_active && function_exists( 'wc_get_products' ) ? count( wc_get_products( array( 'status' => 'publish', 'limit' => -1, 'return' => 'ids' ) ) ) : 0;
	?>
	<div class="wrap">
		<h1>JT Collections — Unstitched Store WordPress &amp; WooCommerce Setup</h1>
		<div style="background:#fff;border:1px solid #ddd;border-radius:8px;padding:20px;max-width:820px;margin-top:16px;">
			<table class="widefat striped" style="margin-bottom:20px;">
				<tbody>
					<tr><td><strong>Appearance &rarr; Menus Support</strong></td><td><?php echo current_theme_supports( 'menus' ) ? '✅ Enabled' : '❌ Missing'; ?></td></tr>
					<tr><td><strong>Primary Header Menu</strong></td><td><?php echo ! empty( $locations['primary'] ) ? '✅ Assigned' : '⚠️ Fallback active'; ?></td></tr>
					<tr><td><strong>WooCommerce Plugin</strong></td><td><?php echo $wc_active ? '✅ Active' : '⚠️ Not Installed / Inactive'; ?></td></tr>
					<tr><td><strong>Published WooCommerce Products</strong></td><td><strong><?php echo esc_html( $wc_count ); ?></strong> / 34 Unstitched Designs</td></tr>
					<tr><td><strong>WooCommerce Categories</strong></td><td>Dhanak (<code>/product-category/dhanak/</code>), Khaddar, Linen, Karandi</td></tr>
					<tr><td><strong>Product Showcase Video Asset</strong></td><td><code><?php echo esc_html( JT_THEME_URI . '/assets/videos/jt-fashion-showcase.mp4' ); ?></code></td></tr>
					<tr><td><strong>Headless React REST API</strong></td><td><code><?php echo esc_html( rest_url( 'jt/v1/catalog' ) ); ?></code></td></tr>
				</tbody>
			</table>
			<form method="post" style="display:flex;flex-wrap:wrap;gap:10px;">
				<?php wp_nonce_field( 'jt_resync_action', 'jt_resync_nonce' ); ?>
				<button type="submit" name="jt_import_wc_only" value="1" class="button button-primary button-hero">Import / Update All 34 Unstitched Suits into WooCommerce</button>
				<button type="submit" name="jt_resync_defaults" value="1" class="button button-secondary button-hero">Sync Menus, Pages, Categories &amp; Products</button>
				<a href="<?php echo esc_url( admin_url( 'themes.php?page=jt-catalog-manager' ) ); ?>" class="button button-secondary button-hero">Manage Suit Prices &amp; Multiple Pictures</a>
				<a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>" class="button button-secondary button-hero">Open Appearance &rarr; Menus</a>
			</form>
		</div>
	</div>
	<?php
}
