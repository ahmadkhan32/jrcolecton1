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
		'contact'  => array( 'title' => 'Contact', 'content' => 'Order unstitched Dhanak, Khaddar, Linen & Karandi suits via WhatsApp +92 334 8829157 or email tayyabjavaid71@gmail.com.' ),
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
	// Do NOT run synchronous 34-image resizing inside theme switch (causes shared hosting timeouts).
	// Admins run fast 5-by-5 AJAX batch sync & duplicate cleanup right on Appearance -> JT Theme Setup.
	flush_rewrite_rules();
}

function jt_on_theme_switch() {
	jt_provision_theme_defaults( false );
}
add_action( 'after_switch_theme', 'jt_on_theme_switch' );

/**
 * Automatic lightweight post-upload upgrade sync (runs once per theme version).
 * Refreshes changed product attachments (e.g. fixed D-6717/D-6848) & deduplicates identical copies
 * while preserving any custom products created manually in WooCommerce Admin.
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

	// Upgrade contact details cleanly if older sample defaults were previously saved in Customizer or Contact page.
	$cur_phone = get_theme_mod( 'jt_contact_phone', '' );
	if ( empty( $cur_phone ) || '+92 300 1234567' === $cur_phone ) {
		set_theme_mod( 'jt_contact_phone', '+92 334 8829157' );
	}
	$cur_email = get_theme_mod( 'jt_contact_email', '' );
	if ( empty( $cur_email ) || 'concierge@jtcolections.com' === $cur_email ) {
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
		echo '<div class="notice notice-success is-dismissible"><p><strong>JT Collections:</strong> Pages, Appearance Menus, and Unstitched Categories synced cleanly!</p></div>';
	}
	$locations   = get_nav_menu_locations();
	$wc_active   = class_exists( 'WooCommerce' );
	$counts      = $wc_active ? wp_count_posts( 'product' ) : null;
	$wc_count    = ( $counts && isset( $counts->publish ) ) ? (int) $counts->publish : 0;
	$batch_nonce = wp_create_nonce( 'jt_setup_batch_nonce' );
	?>
	<div class="wrap">
		<h1>JT Collections — Unstitched Store WordPress &amp; WooCommerce Setup</h1>
		<div style="background:#fff;border:1px solid #ddd;border-radius:8px;padding:20px;max-width:860px;margin-top:16px;">
			<table class="widefat striped" style="margin-bottom:20px;">
				<tbody>
					<tr><td><strong>Appearance &rarr; Menus Support</strong></td><td><?php echo current_theme_supports( 'menus' ) ? '✅ Enabled' : '❌ Missing'; ?></td></tr>
					<tr><td><strong>Primary Header Menu</strong></td><td><?php echo ! empty( $locations['primary'] ) ? '✅ Assigned' : '⚠️ Fallback active'; ?></td></tr>
					<tr><td><strong>WooCommerce Plugin</strong></td><td><?php echo $wc_active ? '✅ Active' : '⚠️ Not Installed / Inactive'; ?></td></tr>
					<tr><td><strong>Published WooCommerce Products</strong></td><td><strong id="jt-setup-wc-count"><?php echo esc_html( $wc_count ); ?></strong> / 34 Unstitched Designs</td></tr>
					<tr><td><strong>WooCommerce Categories</strong></td><td>Dhanak (<code>/product-category/dhanak/</code>), Khaddar, Linen, Karandi</td></tr>
					<tr><td><strong>Product Showcase Video Asset</strong></td><td><code><?php echo esc_html( JT_THEME_URI . '/assets/videos/jt-fashion-showcase.mp4' ); ?></code></td></tr>
					<tr><td><strong>Headless React REST API</strong></td><td><code><?php echo esc_html( rest_url( 'jt/v1/catalog' ) ); ?></code></td></tr>
				</tbody>
			</table>

			<div style="padding:14px;background:#faf8f5;border:1px solid #e7e2da;border-radius:8px;margin-bottom:18px;">
				<h3 style="margin-top:0;">One-Click Timeout-Safe Catalog Tools</h3>
				<div style="display:flex;flex-wrap:wrap;gap:10px;">
					<button type="button" id="jt-batch-import-btn" class="button button-primary button-hero">Import / Update All 34 Unstitched Suits (Batch AJAX)</button>
					<button type="button" id="jt-dedup-clean-btn" class="button button-secondary button-hero">Remove Duplicates &rarr; Keep Exact 34 Suits Only</button>
				</div>
				<div id="jt-batch-progress" style="margin-top:12px;font-weight:600;color:#4c1d95;"></div>
			</div>

			<form method="post" style="display:flex;flex-wrap:wrap;gap:10px;">
				<?php wp_nonce_field( 'jt_resync_action', 'jt_resync_nonce' ); ?>
				<button type="submit" name="jt_resync_defaults" value="1" class="button button-secondary button-hero">Sync Header Menus, Pages &amp; Categories</button>
				<a href="<?php echo esc_url( admin_url( 'themes.php?page=jt-catalog-manager' ) ); ?>" class="button button-secondary button-hero">Manage Suit Prices &amp; Multiple Pictures</a>
				<a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>" class="button button-secondary button-hero">Open Appearance &rarr; Menus</a>
			</form>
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
				$prog.css('color', '#4c1d95').text('Synced ' + d.nextOffset + ' of ' + d.total + ' unstitched suits...');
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
			$prog.css('color', '#4c1d95').text('Starting batch import (5 suits at a time)...');
			runBatch(0);
		});

		$('#jt-dedup-clean-btn').on('click', function(){
			$(this).prop('disabled', true);
			$prog.css('color', '#4c1d95').text('Removing duplicate and extra non-catalog items...');
			runDedup();
		});
	})(jQuery);
	</script>
	<?php
}
