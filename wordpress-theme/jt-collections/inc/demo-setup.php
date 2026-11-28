<?php
/**
 * Automatic Theme Activation Bootstrapper & Appearance -> JT Theme Setup Panel
 *
 * Ensures WordPress pages, Appearance -> Menus (with Shop / Company / Customer Support dropdowns),
 * and Khadar / Lelan / Dhank WooCommerce categories are provisioned cleanly on activation.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Provision starter pages, Appearance menus, and WooCommerce categories safely.
 */
function jt_provision_theme_defaults( $force = false ) {
	// 1. Create required pages if missing.
	$pages = array(
		'home'            => array( 'title' => 'Home', 'content' => '' ),
		'shop'            => array( 'title' => 'Shop', 'content' => '' ),
		'new-arrivals'    => array( 'title' => 'New Arrivals', 'content' => 'Explore the newest Khadar, Lelan, and Dhank seasonal releases from JT Collections.' ),
		'best-sellers'    => array( 'title' => 'Best Sellers', 'content' => 'Our most-loved luxury 3-piece ensembles curated across Khadar, Lelan, and Dhank.' ),
		'about-us'        => array( 'title' => 'About Us', 'content' => 'JT Collections brings heritage Pakistani craftsmanship together with modern tailored silhouettes. Every Khadar, Lelan, and Dhank release is woven for enduring comfort and presence.' ),
		'contact-us'      => array( 'title' => 'Contact Us', 'content' => 'Reach our client concierge at concierge@jtcolections.com or +92 300 1234567 for sizing advice, bespoke tailoring, or order assistance.' ),
		'our-story'       => array( 'title' => 'Our Story', 'content' => 'Guided by our motto — Your Identity, Our Design — JT Collections elevates traditional seasonal textiles into refined wardrobe statements.' ),
		'shipping-policy' => array( 'title' => 'Shipping Policy', 'content' => 'Orders are dispatched within 24–48 hours nationwide. Free shipping applies on orders above PKR 5,000; standard flat shipping is PKR 250.' ),
		'return-policy'   => array( 'title' => 'Return Policy', 'content' => 'We offer a 14-day hassle-free exchange and return policy on unworn, unwashed suits with original tags and packaging intact.' ),
		'privacy-policy'  => array( 'title' => 'Privacy Policy', 'content' => 'JT Collections respects your privacy. Personal contact and delivery information is used solely to fulfill orders and provide concierge support.' ),
		'faqs'            => array( 'title' => 'FAQs', 'content' => 'Find answers regarding Khadar, Lelan, and Dhank fabric care, stitched vs. unstitched sizing, COD payment, and nationwide delivery timelines.' ),
		'cart'            => array( 'title' => 'Cart', 'content' => '[woocommerce_cart]' ),
		'checkout'        => array( 'title' => 'Checkout', 'content' => '[woocommerce_checkout]' ),
		'my-account'      => array( 'title' => 'My Account', 'content' => '[woocommerce_my_account]' ),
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

	// Set static homepage if still using default blog posts front page.
	if ( ! empty( $page_ids['home'] ) && ( $force || 'posts' === get_option( 'show_on_front' ) ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
	}

	// 2. Create WooCommerce Khadar, Lelan, Dhank categories if WooCommerce is active.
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

	// 3. Provision WordPress Appearance -> Menus so Menus page & Header/Footer always populate!
	$locations = get_theme_mod( 'nav_menu_locations', array() );

	if ( $force || empty( $locations['primary'] ) ) {
		$menu_name = 'JT Primary Navigation';
		$menu_obj  = wp_get_nav_menu_object( $menu_name );
		if ( $menu_obj && $force ) {
			wp_delete_nav_menu( $menu_obj->term_id );
			$menu_obj = false;
		}

		if ( ! $menu_obj ) {
			$menu_id = wp_create_nav_menu( $menu_name );
		} else {
			$menu_id = $menu_obj->term_id;
		}

		if ( $menu_id && ! is_wp_error( $menu_id ) ) {
			$existing_items = wp_get_nav_menu_items( $menu_id );
			if ( empty( $existing_items ) ) {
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
				$shop_children = array(
					'All Products' => $shop_url,
					'Khadar'       => home_url( '/product-category/khadar/' ),
					'Lelan'        => home_url( '/product-category/lelan/' ),
					'Dhank'        => home_url( '/product-category/dhank/' ),
					'New Arrivals' => home_url( '/new-arrivals/' ),
					'Best Sellers' => home_url( '/best-sellers/' ),
				);
				foreach ( $shop_children as $label => $url ) {
					wp_update_nav_menu_item( $menu_id, 0, array(
						'menu-item-title'     => $label,
						'menu-item-url'       => $url,
						'menu-item-parent-id' => $shop_parent,
						'menu-item-status'    => 'publish',
					) );
				}

				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'  => 'Khadar',
					'menu-item-url'    => home_url( '/product-category/khadar/' ),
					'menu-item-status' => 'publish',
				) );
				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'  => 'Lelan',
					'menu-item-url'    => home_url( '/product-category/lelan/' ),
					'menu-item-status' => 'publish',
				) );
				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'  => 'Dhank',
					'menu-item-url'    => home_url( '/product-category/dhank/' ),
					'menu-item-status' => 'publish',
				) );

				$company_parent = wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'  => 'Company',
					'menu-item-url'    => home_url( '/about-us/' ),
					'menu-item-status' => 'publish',
				) );
				foreach ( array(
					'About Us'   => home_url( '/about-us/' ),
					'Contact Us' => home_url( '/contact-us/' ),
					'Our Story'  => home_url( '/our-story/' ),
				) as $label => $url ) {
					wp_update_nav_menu_item( $menu_id, 0, array(
						'menu-item-title'     => $label,
						'menu-item-url'       => $url,
						'menu-item-parent-id' => $company_parent,
						'menu-item-status'    => 'publish',
					) );
				}

				$support_parent = wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'  => 'Customer Support',
					'menu-item-url'    => home_url( '/faqs/' ),
					'menu-item-status' => 'publish',
				) );
				foreach ( array(
					'Shipping Policy' => home_url( '/shipping-policy/' ),
					'Return Policy'   => home_url( '/return-policy/' ),
					'Privacy Policy'  => home_url( '/privacy-policy/' ),
					'FAQs'            => home_url( '/faqs/' ),
				) as $label => $url ) {
					wp_update_nav_menu_item( $menu_id, 0, array(
						'menu-item-title'     => $label,
						'menu-item-url'       => $url,
						'menu-item-parent-id' => $support_parent,
						'menu-item-status'    => 'publish',
					) );
				}
			}

			$locations['primary'] = $menu_id;
			if ( empty( $locations['mobile'] ) ) {
				$locations['mobile'] = $menu_id;
			}
		}
	}

	// Provision footer menus cleanly if unassigned.
	$footer_defs = array(
		'footer_categories' => array(
			'name'  => 'JT Footer Categories',
			'items' => array(
				'Shop All'     => home_url( '/shop/' ),
				'Khadar'       => home_url( '/product-category/khadar/' ),
				'Lelan'        => home_url( '/product-category/lelan/' ),
				'Dhank'        => home_url( '/product-category/dhank/' ),
				'New Arrivals' => home_url( '/new-arrivals/' ),
				'Best Sellers' => home_url( '/best-sellers/' ),
			),
		),
		'footer_company'    => array(
			'name'  => 'JT Footer Company',
			'items' => array(
				'About Us'   => home_url( '/about-us/' ),
				'Our Story'  => home_url( '/our-story/' ),
				'Contact Us' => home_url( '/contact-us/' ),
				'My Account' => home_url( '/my-account/' ),
			),
		),
		'footer_support'    => array(
			'name'  => 'JT Footer Support',
			'items' => array(
				'Shipping Policy' => home_url( '/shipping-policy/' ),
				'Return Policy'   => home_url( '/return-policy/' ),
				'Privacy Policy'  => home_url( '/privacy-policy/' ),
				'FAQs'            => home_url( '/faqs/' ),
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
	flush_rewrite_rules();
}

function jt_on_theme_switch() {
	jt_provision_theme_defaults( false );
}
add_action( 'after_switch_theme', 'jt_on_theme_switch' );

/**
 * Add Appearance -> JT Theme Setup admin page for easy menu & WooCommerce verification.
 */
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
		echo '<div class="notice notice-success is-dismissible"><p><strong>JT Collections:</strong> Default pages, Appearance Menus (Primary, Mobile, Footer), and Khadar/Lelan/Dhank categories have been synced!</p></div>';
	}

	$locations = get_nav_menu_locations();
	?>
	<div class="wrap">
		<h1>JT Collections — WordPress Theme &amp; Appearance Setup</h1>
		<p>Manage your JT Collections store structure, navigation menus, and Khadar / Lelan / Dhank WooCommerce categories.</p>

		<div style="background:#fff;border:1px solid #ddd;border-radius:8px;padding:20px;max-width:820px;margin-top:16px;">
			<h2>Menu &amp; WooCommerce Status</h2>
			<table class="widefat striped" style="margin-bottom:20px;">
				<tbody>
					<tr>
						<td><strong>Appearance &rarr; Menus Support</strong></td>
						<td><?php echo current_theme_supports( 'menus' ) ? '✅ Enabled' : '❌ Missing'; ?></td>
					</tr>
					<tr>
						<td><strong>Primary Header Menu Assigned</strong></td>
						<td><?php echo ! empty( $locations['primary'] ) ? '✅ Assigned (Menu ID ' . esc_html( $locations['primary'] ) . ')' : '⚠️ Using fallback until synced'; ?></td>
					</tr>
					<tr>
						<td><strong>WooCommerce Plugin</strong></td>
						<td><?php echo class_exists( 'WooCommerce' ) ? '✅ Active' : '⚠️ Not installed/active yet (theme fallback catalog is displaying)'; ?></td>
					</tr>
					<tr>
						<td><strong>Primary Categories</strong></td>
						<td>Khadar, Lelan, Dhank (<code>/product-category/khadar/</code>, <code>/product-category/lelan/</code>, <code>/product-category/dhank/</code>)</td>
					</tr>
					<tr>
						<td><strong>Headless React REST API</strong></td>
						<td><code><?php echo esc_html( rest_url( 'jt/v1/catalog' ) ); ?></code></td>
					</tr>
				</tbody>
			</table>

			<form method="post">
				<?php wp_nonce_field( 'jt_resync_action', 'jt_resync_nonce' ); ?>
				<button type="submit" name="jt_resync_defaults" value="1" class="button button-primary button-hero">
					Sync Default Menus, Pages &amp; Categories
				</button>
				<a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>" class="button button-secondary button-hero" style="margin-left:8px;">
					Open Appearance &rarr; Menus
				</a>
				<a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" class="button button-secondary button-hero" style="margin-left:8px;">
					Open Customize
				</a>
			</form>
		</div>
	</div>
	<?php
}
