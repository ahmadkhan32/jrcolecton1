<?php
/**
 * WordPress Admin — Per-Suit Price, Multiple Pictures & Video Manager + Custom DB Table
 *
 * Lets the admin easily change each individual suit's price, sale price, main photo,
 * multiple gallery photos, stock status, and showcase video directly from wp-admin.
 * Saves straight to WooCommerce Product DB (_price, _regular_price, _sale_price,
 * _thumbnail_id, _product_image_gallery, _jt_video_url) AND mirrors to custom table
 * {$wpdb->prefix}jt_product_overrides so updates persist cleanly everywhere.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create / verify the custom database table for suit price & multi-picture overrides.
 */
function jt_ensure_overrides_table() {
	global $wpdb;
	$table_name = $wpdb->prefix . 'jt_product_overrides';
	if ( '1' === get_option( 'jt_overrides_table_v1' ) ) {
		return $table_name;
	}

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$charset_collate = $wpdb->get_charset_collate();
	$sql             = "CREATE TABLE {$table_name} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		slug varchar(190) NOT NULL,
		wc_product_id bigint(20) unsigned NOT NULL DEFAULT 0,
		regular_price varchar(40) NOT NULL DEFAULT '',
		sale_price varchar(40) NOT NULL DEFAULT '',
		stock_status varchar(30) NOT NULL DEFAULT 'instock',
		main_image_id bigint(20) unsigned NOT NULL DEFAULT 0,
		main_image_url text NOT NULL,
		gallery_image_ids text NOT NULL,
		gallery_image_urls longtext NOT NULL,
		video_url text NOT NULL,
		updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY  (id),
		UNIQUE KEY slug (slug)
	) {$charset_collate};";

	dbDelta( $sql );
	update_option( 'jt_overrides_table_v1', '1' );
	return $table_name;
}
add_action( 'admin_init', 'jt_ensure_overrides_table', 5 );

/**
 * Fetch saved database overrides keyed by product slug.
 */
function jt_get_all_product_db_overrides() {
	global $wpdb;
	$table_name = $wpdb->prefix . 'jt_product_overrides';
	$exists     = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) );
	if ( $exists !== $table_name ) {
		return array();
	}
	$rows = $wpdb->get_results( "SELECT * FROM {$table_name}", ARRAY_A );
	if ( empty( $rows ) ) {
		return array();
	}
	$map = array();
	foreach ( $rows as $row ) {
		$map[ $row['slug'] ] = $row;
	}
	return $map;
}

/**
 * Apply saved DB overrides onto a starter product item cleanly.
 */
function jt_apply_db_override_to_item( $item, $overrides_map ) {
	$slug = $item['slug'] ?? '';
	if ( ! $slug || empty( $overrides_map[ $slug ] ) ) {
		return $item;
	}
	$ov = $overrides_map[ $slug ];

	if ( '' !== $ov['sale_price'] && is_numeric( $ov['sale_price'] ) ) {
		$item['price']         = (float) $ov['sale_price'];
		$item['regular_price'] = ( '' !== $ov['regular_price'] && is_numeric( $ov['regular_price'] ) ) ? (float) $ov['regular_price'] : null;
	} elseif ( '' !== $ov['regular_price'] && is_numeric( $ov['regular_price'] ) ) {
		$item['price']         = (float) $ov['regular_price'];
		$item['regular_price'] = null;
	} elseif ( 'inquiry' === $ov['stock_status'] ) {
		$item['price']         = null;
		$item['regular_price'] = null;
	}

	if ( 'outofstock' === $ov['stock_status'] ) {
		$item['in_stock']     = false;
		$item['availability'] = 'Out of stock';
	} elseif ( 'inquiry' === $ov['stock_status'] ) {
		$item['in_stock']     = false;
		$item['availability'] = 'Price on Inquiry';
	} elseif ( 'instock' === $ov['stock_status'] && null !== $item['price'] ) {
		$item['in_stock']     = true;
		$item['availability'] = 'In stock';
	}

	$images = array();
	if ( ! empty( $ov['main_image_url'] ) ) {
		$images[] = $ov['main_image_url'];
	} elseif ( ! empty( $item['image_urls'][0] ) ) {
		$images[] = $item['image_urls'][0];
	}
	if ( ! empty( $ov['gallery_image_urls'] ) ) {
		$decoded = json_decode( $ov['gallery_image_urls'], true );
		if ( is_array( $decoded ) ) {
			foreach ( $decoded as $u ) {
				if ( $u && ! in_array( $u, $images, true ) ) {
					$images[] = $u;
				}
			}
		}
	}
	if ( ! empty( $images ) ) {
		$item['image_urls'] = $images;
	}
	if ( ! empty( $ov['video_url'] ) ) {
		$item['video_url'] = $ov['video_url'];
	}
	return $item;
}

/**
 * Register "JT Prices & Pictures" pages under Appearance and Products (when WooCommerce is active).
 */
function jt_register_catalog_manager_pages() {
	add_theme_page(
		__( 'JT Prices & Pictures', 'jt-collections' ),
		__( 'JT Prices & Pictures', 'jt-collections' ),
		'manage_options',
		'jt-catalog-manager',
		'jt_render_catalog_manager_page'
	);

	if ( post_type_exists( 'product' ) ) {
		add_submenu_page(
			'edit.php?post_type=product',
			__( 'JT Quick Prices & Pictures', 'jt-collections' ),
			__( 'Prices & Pictures', 'jt-collections' ),
			'manage_options',
			'jt-catalog-manager',
			'jt_render_catalog_manager_page'
		);
	}
}
add_action( 'admin_menu', 'jt_register_catalog_manager_pages' );

/**
 * Enqueue WP Media Uploader on JT Prices & Pictures manager and WooCommerce product edit screen.
 */
function jt_admin_enqueue_media_assets( $hook ) {
	global $post_type;
	$is_manager = ( false !== strpos( (string) $hook, 'jt-catalog-manager' ) );
	$is_product = ( ( 'post.php' === $hook || 'post-new.php' === $hook ) && 'product' === $post_type );
	if ( $is_manager || $is_product ) {
		wp_enqueue_media();
	}
}
add_action( 'admin_enqueue_scripts', 'jt_admin_enqueue_media_assets' );

/**
 * Persist price, stock, main picture, multiple gallery pictures & video for one suit into DB + WooCommerce.
 */
function jt_persist_suit_media_and_price( $data ) {
	global $wpdb;
	$table_name = jt_ensure_overrides_table();

	$slug          = sanitize_title( (string) ( $data['slug'] ?? '' ) );
	$wc_id         = absint( $data['wc_id'] ?? 0 );
	$reg_raw       = trim( sanitize_text_field( (string) ( $data['regular_price'] ?? '' ) ) );
	$sale_raw      = trim( sanitize_text_field( (string) ( $data['sale_price'] ?? '' ) ) );
	$stock_status  = sanitize_key( (string) ( $data['stock_status'] ?? 'instock' ) );
	$main_img_id   = absint( $data['main_image_id'] ?? 0 );
	$gallery_raw   = sanitize_text_field( (string) ( $data['gallery_image_ids'] ?? '' ) );
	$video_url     = esc_url_raw( (string) ( $data['video_url'] ?? '' ) );

	$gallery_ids = array_values(
		array_unique(
			array_filter(
				array_map( 'absint', explode( ',', $gallery_raw ) )
			)
		)
	);

	// Resolve URLs for custom DB table + REST API consistency.
	$main_img_url = $main_img_id ? (string) wp_get_attachment_image_url( $main_img_id, 'large' ) : esc_url_raw( (string) ( $data['main_image_url'] ?? '' ) );
	$gallery_urls = array();
	foreach ( $gallery_ids as $gid ) {
		$u = wp_get_attachment_image_url( $gid, 'large' );
		if ( $u ) {
			$gallery_urls[] = $u;
		}
	}

	// Find WC product if ID wasn't passed.
	if ( ! $wc_id && $slug && class_exists( 'WooCommerce' ) ) {
		$post_obj = get_page_by_path( $slug, OBJECT, 'product' );
		if ( $post_obj ) {
			$wc_id = (int) $post_obj->ID;
		}
	}

	// Update real WooCommerce product record if active.
	if ( $wc_id && class_exists( 'WooCommerce' ) && function_exists( 'wc_get_product' ) ) {
		$product = wc_get_product( $wc_id );
		if ( $product ) {
			if ( 'inquiry' === $stock_status ) {
				$product->set_regular_price( '' );
				$product->set_sale_price( '' );
				$product->set_price( '' );
				$product->set_stock_status( 'outofstock' );
			} else {
				$product->set_regular_price( $reg_raw );
				if ( '' !== $sale_raw && ( '' === $reg_raw || (float) $sale_raw < (float) $reg_raw ) ) {
					$product->set_sale_price( $sale_raw );
					$product->set_price( $sale_raw );
				} else {
					$product->set_sale_price( '' );
					$product->set_price( $reg_raw );
				}
				$product->set_stock_status( ( 'outofstock' === $stock_status ) ? 'outofstock' : 'instock' );
			}

			if ( $main_img_id ) {
				$product->set_image_id( $main_img_id );
				if ( ! $main_img_url ) {
					$main_img_url = (string) wp_get_attachment_image_url( $main_img_id, 'large' );
				}
			}
			$product->set_gallery_image_ids( $gallery_ids );
			$product->save();

			if ( '' !== $video_url ) {
				update_post_meta( $wc_id, '_jt_video_url', $video_url );
			} else {
				delete_post_meta( $wc_id, '_jt_video_url' );
			}
			if ( function_exists( 'wc_delete_product_transients' ) ) {
				wc_delete_product_transients( $wc_id );
			}
			$slug = $product->get_slug();
		}
	}

	if ( $slug ) {
		$wpdb->replace(
			$table_name,
			array(
				'slug'               => $slug,
				'wc_product_id'      => $wc_id,
				'regular_price'      => $reg_raw,
				'sale_price'         => $sale_raw,
				'stock_status'       => $stock_status,
				'main_image_id'      => $main_img_id,
				'main_image_url'     => $main_img_url,
				'gallery_image_ids'  => implode( ',', $gallery_ids ),
				'gallery_image_urls' => wp_json_encode( $gallery_urls ),
				'video_url'          => $video_url,
				'updated_at'         => current_time( 'mysql' ),
			),
			array( '%s', '%d', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%s' )
		);
	}

	return array(
		'ok'            => true,
		'slug'          => $slug,
		'wc_id'         => $wc_id,
		'main_image'    => $main_img_url,
		'gallery_count' => count( $gallery_ids ),
		'regular_price' => $reg_raw,
		'sale_price'    => $sale_raw,
	);
}

/**
 * AJAX Handler: Save a single suit row instantly from JT Prices & Multiple Pictures Manager.
 */
function jt_ajax_save_catalog_row() {
	check_ajax_referer( 'jt_catalog_manager_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => 'Permission denied' ), 403 );
	}
	$result = jt_persist_suit_media_and_price( wp_unslash( $_POST ) );
	wp_send_json_success( $result );
}
add_action( 'wp_ajax_jt_save_catalog_row', 'jt_ajax_save_catalog_row' );

/**
 * AJAX Handler: Upload a showcase video directly from the admin's computer into WP Media Library.
 */
function jt_ajax_upload_product_video() {
	check_ajax_referer( 'jt_catalog_manager_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) && ! current_user_can( 'edit_products' ) ) {
		wp_send_json_error( array( 'message' => 'Permission denied' ), 403 );
	}
	if ( empty( $_FILES['video_file'] ) || ! empty( $_FILES['video_file']['error'] ) ) {
		wp_send_json_error( array( 'message' => 'Please choose a valid MP4/WebM video file.' ), 400 );
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$post_id       = absint( $_POST['wc_id'] ?? 0 );
	$attachment_id = media_handle_upload( 'video_file', $post_id );
	if ( is_wp_error( $attachment_id ) ) {
		wp_send_json_error( array( 'message' => $attachment_id->get_error_message() ), 400 );
	}

	$url = wp_get_attachment_url( $attachment_id );
	wp_send_json_success(
		array(
			'id'  => (int) $attachment_id,
			'url' => (string) $url,
		)
	);
}
add_action( 'wp_ajax_jt_upload_product_video', 'jt_ajax_upload_product_video' );

/**
 * Render the WP Admin page displaying all 34 separate suits with Price + Multi-Picture + Video CRUD.
 */
function jt_render_catalog_manager_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$products      = jt_get_catalog_products( array( 'limit' => 80 ) );
	$overrides     = jt_get_all_product_db_overrides();
	$default_video = JT_THEME_URI . '/assets/videos/jt-fashion-showcase.mp4';
	$nonce         = wp_create_nonce( 'jt_catalog_manager_nonce' );
	?>
	<div class="wrap">
		<h1>JT Collections &mdash; Individual Suit Price, Multiple Pictures &amp; Video Manager</h1>
		<p>Change price, sale price, main photo, upload a <strong>showcase video from your computer</strong>, or add <strong>multiple gallery photos</strong> for each of your suits separately. Changes save straight into the WooCommerce database and appear on the website immediately.</p>

		<div style="margin:14px 0;display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
			<input type="search" id="jt-mgr-search" placeholder="Filter by code, name or category..." style="min-width:280px;padding:6px 12px;" />
			<span id="jt-mgr-count" style="font-weight:600;color:#071F35;">Showing <?php echo esc_html( count( $products ) ); ?> Separate Suits</span>
		</div>

		<table class="widefat fixed striped" id="jt-catalog-manager-table">
			<thead>
				<tr>
					<th style="width:17%;">Suit &amp; Code</th>
					<th style="width:15%;">Main Picture</th>
					<th style="width:24%;">Multiple Gallery Pictures</th>
					<th style="width:19%;">Price (PKR) &amp; Stock</th>
					<th style="width:25%;">Video Upload &amp; Action</th>
				</tr>
			</thead>
			<tbody>
				<?php
				foreach ( $products as $p ) :
					$ov          = $overrides[ $p['slug'] ] ?? array();
					$raw_wc      = $p['wc_product'] ?? null;
					$wc_obj      = ( class_exists( 'WC_Product' ) && $raw_wc instanceof WC_Product ) ? $raw_wc : null;
					$wc_id       = $wc_obj ? $wc_obj->get_id() : absint( $ov['wc_product_id'] ?? 0 );
					$main_img_id = $wc_obj ? $wc_obj->get_image_id() : absint( $ov['main_image_id'] ?? 0 );
					$gallery_ids = $wc_obj ? (array) $wc_obj->get_gallery_image_ids() : array_values( array_filter( array_map( 'absint', explode( ',', (string) ( $ov['gallery_image_ids'] ?? '' ) ) ) ) );
					$reg_price   = $wc_obj ? $wc_obj->get_regular_price() : ( $p['regular_price'] ? $p['regular_price'] : $p['price'] );
					$sale_price  = $wc_obj ? $wc_obj->get_sale_price() : ( ( $p['regular_price'] && $p['price'] ) ? $p['price'] : '' );
					$stock_val   = $wc_obj ? ( '' === $wc_obj->get_price() ? 'inquiry' : $wc_obj->get_stock_status() ) : ( $p['in_stock'] ? 'instock' : ( null === $p['price'] ? 'inquiry' : 'outofstock' ) );
					$video_val   = ! empty( $p['video_url'] ) ? $p['video_url'] : $default_video;
					$search_hay  = strtolower( ( $p['code'] ?? '' ) . ' ' . ( $p['name'] ?? '' ) . ' ' . ( $p['category'] ?? '' ) );
					?>
					<tr class="jt-mgr-row" data-search="<?php echo esc_attr( $search_hay ); ?>" data-slug="<?php echo esc_attr( $p['slug'] ); ?>" data-wc-id="<?php echo esc_attr( $wc_id ); ?>">
						<td>
							<strong><?php echo esc_html( $p['code'] ); ?></strong><br />
							<span><?php echo esc_html( $p['name'] ); ?></span><br />
							<small style="color:#071F35;font-weight:600;"><?php echo esc_html( $p['category'] ); ?></small>
							<?php if ( $wc_id ) : ?>
								&middot; <a href="<?php echo esc_url( get_edit_post_link( $wc_id ) ); ?>" target="_blank">Edit Full</a>
							<?php endif; ?>
						</td>
						<td>
							<div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
								<img class="jt-mgr-main-preview" src="<?php echo esc_url( $p['image_urls'][0] ); ?>" style="width:56px;height:72px;object-fit:contain;border:1px solid #ddd;border-radius:6px;background:#fff;" />
								<div>
									<input type="hidden" class="jt-mgr-main-id" value="<?php echo esc_attr( $main_img_id ); ?>" />
									<input type="hidden" class="jt-mgr-main-url" value="<?php echo esc_attr( $p['image_urls'][0] ); ?>" />
									<button type="button" class="button button-small jt-pick-main-btn">Change Photo</button>
								</div>
							</div>
						</td>
						<td>
							<div class="jt-mgr-gallery-thumbs" style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:6px;">
								<?php
								foreach ( $gallery_ids as $gid ) :
									$gurl = wp_get_attachment_image_url( $gid, 'thumbnail' );
									if ( ! $gurl ) {
										continue;
									}
									?>
									<span class="jt-g-chip" data-id="<?php echo esc_attr( $gid ); ?>" style="position:relative;display:inline-block;">
										<img src="<?php echo esc_url( $gurl ); ?>" style="width:44px;height:56px;object-fit:cover;border:1px solid #ccc;border-radius:4px;" />
										<button type="button" class="jt-remove-g-chip" title="Remove photo" style="position:absolute;top:-5px;right:-5px;background:#dc2626;color:#fff;border:none;border-radius:50%;width:16px;height:16px;font-size:11px;line-height:1;cursor:pointer;">&times;</button>
									</span>
								<?php endforeach; ?>
							</div>
							<input type="hidden" class="jt-mgr-gallery-ids" value="<?php echo esc_attr( implode( ',', $gallery_ids ) ); ?>" />
							<button type="button" class="button button-small jt-pick-gallery-btn">+ Add Multiple Pictures</button>
						</td>
						<td>
							<label style="display:block;margin-bottom:4px;font-size:11px;font-weight:600;">Regular Price (PKR)
								<input type="number" step="1" min="0" class="jt-mgr-reg regular-text" style="width:100%;" value="<?php echo esc_attr( (string) $reg_price ); ?>" placeholder="e.g. 8899" />
							</label>
							<label style="display:block;margin-bottom:4px;font-size:11px;font-weight:600;">Sale Price (Optional)
								<input type="number" step="1" min="0" class="jt-mgr-sale regular-text" style="width:100%;" value="<?php echo esc_attr( (string) $sale_price ); ?>" placeholder="Leave blank if none" />
							</label>
							<select class="jt-mgr-stock" style="width:100%;">
								<option value="instock" <?php selected( $stock_val, 'instock' ); ?>>In stock</option>
								<option value="outofstock" <?php selected( $stock_val, 'outofstock' ); ?>>Out of stock</option>
								<option value="inquiry" <?php selected( $stock_val, 'inquiry' ); ?>>Price on Inquiry (WhatsApp)</option>
							</select>
						</td>
						<td>
							<video class="jt-mgr-video-preview" src="<?php echo esc_url( $video_val ); ?>" controls muted playsinline preload="metadata" style="width:100%;max-height:86px;border-radius:6px;background:#071F35;margin-bottom:6px;object-fit:cover;"></video>
							<input type="url" class="jt-mgr-video regular-text" style="width:100%;margin-bottom:6px;" value="<?php echo esc_attr( $video_val ); ?>" placeholder="MP4 Video URL" />
							<input type="file" class="jt-mgr-video-file" accept="video/mp4,video/webm,video/quicktime" style="display:none;" />
							<div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">
								<button type="button" class="button button-small jt-upload-video-btn">Upload Video</button>
								<button type="button" class="button button-small jt-pick-video-btn">Media Library</button>
								<button type="button" class="button button-small jt-reset-video-btn" title="Reset to default theme showcase video">Reset</button>
								<button type="button" class="button button-primary jt-mgr-save-btn">Save Suit</button>
								<span class="jt-mgr-status" style="font-size:12px;font-weight:600;"></span>
							</div>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>

	<script>
	(function($){
		var nonce = <?php echo wp_json_encode( $nonce ); ?>;
		var ajaxUrl = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
		var defaultVideo = <?php echo wp_json_encode( $default_video ); ?>;

		$('#jt-mgr-search').on('input', function(){
			var q = $(this).val().trim().toLowerCase();
			var visible = 0;
			$('.jt-mgr-row').each(function(){
				var hay = $(this).attr('data-search') || '';
				var show = !q || hay.indexOf(q) !== -1;
				$(this).toggle(show);
				if (show) visible++;
			});
			$('#jt-mgr-count').text('Showing ' + visible + ' Separate Suits');
		});

		function syncGalleryInput($row) {
			var ids = [];
			$row.find('.jt-g-chip').each(function(){
				ids.push($(this).attr('data-id'));
			});
			$row.find('.jt-mgr-gallery-ids').val(ids.join(','));
		}

		$(document).on('click', '.jt-remove-g-chip', function(){
			var $row = $(this).closest('.jt-mgr-row');
			$(this).closest('.jt-g-chip').remove();
			syncGalleryInput($row);
		});

		$(document).on('click', '.jt-pick-main-btn', function(e){
			e.preventDefault();
			var $row = $(this).closest('.jt-mgr-row');
			var frame = wp.media({ title: 'Select Main Suit Picture', button: { text: 'Use as Main Picture' }, multiple: false, library: { type: 'image' } });
			frame.on('select', function(){
				var att = frame.state().get('selection').first().toJSON();
				$row.find('.jt-mgr-main-id').val(att.id);
				$row.find('.jt-mgr-main-url').val(att.url);
				$row.find('.jt-mgr-main-preview').attr('src', att.url);
			});
			frame.open();
		});

		$(document).on('click', '.jt-pick-gallery-btn', function(e){
			e.preventDefault();
			var $row = $(this).closest('.jt-mgr-row');
			var frame = wp.media({ title: 'Add Multiple Gallery Pictures for Suit', button: { text: 'Add Pictures to Suit' }, multiple: true, library: { type: 'image' } });
			frame.on('select', function(){
				var sel = frame.state().get('selection').toJSON();
				var $wrap = $row.find('.jt-mgr-gallery-thumbs');
				sel.forEach(function(att){
					if ($wrap.find('.jt-g-chip[data-id="' + att.id + '"]').length === 0) {
						var thumb = (att.sizes && att.sizes.thumbnail) ? att.sizes.thumbnail.url : att.url;
						$wrap.append(
							'<span class="jt-g-chip" data-id="' + att.id + '" style="position:relative;display:inline-block;">' +
							'<img src="' + thumb + '" style="width:44px;height:56px;object-fit:cover;border:1px solid #ccc;border-radius:4px;" />' +
							'<button type="button" class="jt-remove-g-chip" style="position:absolute;top:-5px;right:-5px;background:#dc2626;color:#fff;border:none;border-radius:50%;width:16px;height:16px;font-size:11px;line-height:1;cursor:pointer;">&times;</button>' +
							'</span>'
						);
					}
				});
				syncGalleryInput($row);
			});
			frame.open();
		});

		function updateVideoPreview($row, url) {
			var clean = url || defaultVideo;
			var $vid = $row.find('.jt-mgr-video-preview');
			if ($vid.length) {
				$vid.attr('src', clean);
				if ($vid[0] && typeof $vid[0].load === 'function') {
					$vid[0].load();
				}
			}
		}

		$(document).on('input change', '.jt-mgr-video', function(){
			updateVideoPreview($(this).closest('.jt-mgr-row'), $(this).val().trim());
		});

		$(document).on('click', '.jt-upload-video-btn', function(e){
			e.preventDefault();
			$(this).closest('.jt-mgr-row').find('.jt-mgr-video-file').trigger('click');
		});

		$(document).on('change', '.jt-mgr-video-file', function(){
			var input = this;
			if (!input.files || !input.files[0]) return;
			var $row = $(this).closest('.jt-mgr-row');
			var $status = $row.find('.jt-mgr-status');
			var $btn = $row.find('.jt-upload-video-btn');
			var fd = new FormData();
			fd.append('action', 'jt_upload_product_video');
			fd.append('nonce', nonce);
			fd.append('wc_id', $row.attr('data-wc-id') || '0');
			fd.append('video_file', input.files[0]);

			$btn.prop('disabled', true);
			$status.css('color', '#071F35').text('Uploading video...');

			$.ajax({
				url: ajaxUrl,
				type: 'POST',
				data: fd,
				processData: false,
				contentType: false
			}).done(function(res){
				$btn.prop('disabled', false);
				if (res && res.success && res.data && res.data.url) {
					$row.find('.jt-mgr-video').val(res.data.url);
					updateVideoPreview($row, res.data.url);
					$row.find('.jt-mgr-save-btn').trigger('click');
				} else {
					var msg = (res && res.data && res.data.message) ? res.data.message : 'Upload failed';
					$status.css('color', '#dc2626').text(msg);
				}
			}).fail(function(){
				$btn.prop('disabled', false);
				$status.css('color', '#dc2626').text('Upload error');
			}).always(function(){
				$(input).val('');
			});
		});

		$(document).on('click', '.jt-reset-video-btn', function(e){
			e.preventDefault();
			var $row = $(this).closest('.jt-mgr-row');
			$row.find('.jt-mgr-video').val(defaultVideo);
			updateVideoPreview($row, defaultVideo);
		});

		$(document).on('click', '.jt-pick-video-btn', function(e){
			e.preventDefault();
			var $row = $(this).closest('.jt-mgr-row');
			var frame = wp.media({ title: 'Select Product Showcase Video (.mp4)', button: { text: 'Use Video' }, multiple: false, library: { type: 'video' } });
			frame.on('select', function(){
				var att = frame.state().get('selection').first().toJSON();
				$row.find('.jt-mgr-video').val(att.url);
				updateVideoPreview($row, att.url);
			});
			frame.open();
		});

		$(document).on('click', '.jt-mgr-save-btn', function(){
			var $btn = $(this);
			var $row = $btn.closest('.jt-mgr-row');
			var $status = $row.find('.jt-mgr-status');
			$btn.prop('disabled', true);
			$status.css('color', '#071F35').text('Saving...');

			$.post(ajaxUrl, {
				action: 'jt_save_catalog_row',
				nonce: nonce,
				slug: $row.attr('data-slug'),
				wc_id: $row.attr('data-wc-id'),
				regular_price: $row.find('.jt-mgr-reg').val(),
				sale_price: $row.find('.jt-mgr-sale').val(),
				stock_status: $row.find('.jt-mgr-stock').val(),
				main_image_id: $row.find('.jt-mgr-main-id').val(),
				main_image_url: $row.find('.jt-mgr-main-url').val(),
				gallery_image_ids: $row.find('.jt-mgr-gallery-ids').val(),
				video_url: $row.find('.jt-mgr-video').val()
			}).done(function(res){
				$btn.prop('disabled', false);
				if (res && res.success) {
					$status.css('color', '#047857').text('Saved!');
				} else {
					$status.css('color', '#dc2626').text('Error');
				}
			}).fail(function(){
				$btn.prop('disabled', false);
				$status.css('color', '#dc2626').text('Save failed');
			});
		});
	})(jQuery);
	</script>
	<?php
}
