<?php
/**
 * WooCommerce Unstitched Product Importer & Admin Specifications Meta Box
 *
 * 1. Adds a rich "JT Unstitched Suit Specifications & Video" meta box to WooCommerce Products
 *    so products added from the WP/WooCommerce backend automatically support video & details.
 * 2. Imports all 34 unstitched clothing designs + actual product photos into WooCommerce
 *    and Media Library so they render natively on /shop/ and /product-category/{slug}/.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return definition of custom unstitched meta fields editable in WooCommerce backend.
 */
function jt_get_unstitched_meta_fields() {
	return array(
		'_jt_video_url'          => array(
			'label' => __( 'Showcase Video URL (.mp4)', 'jt-collections' ),
			'type'  => 'url',
			'hint'  => __( 'Leave blank to use default JT Collections showcase video, or paste an MP4 URL from Media Library.', 'jt-collections' ),
		),
		'_jt_collection'         => array(
			'label' => __( 'Collection Name', 'jt-collections' ),
			'type'  => 'text',
			'hint'  => __( 'e.g. Dhanak Fancy Lace & Boring Collection', 'jt-collections' ),
		),
		'_jt_pieces'             => array(
			'label' => __( 'Pieces Configuration', 'jt-collections' ),
			'type'  => 'text',
			'hint'  => __( 'e.g. 3-Piece Unstitched or 2-Piece Unstitched', 'jt-collections' ),
		),
		'_jt_colors'             => array(
			'label' => __( 'Available Colors (comma separated)', 'jt-collections' ),
			'type'  => 'text',
			'hint'  => __( 'e.g. Ivory Cream, Slate Blue', 'jt-collections' ),
		),
		'_jt_shirt_details'      => array(
			'label' => __( 'Shirt Details (Unstitched)', 'jt-collections' ),
			'type'  => 'textarea',
		),
		'_jt_trouser_details'    => array(
			'label' => __( 'Trouser Details (Unstitched)', 'jt-collections' ),
			'type'  => 'textarea',
		),
		'_jt_dupatta_details'    => array(
			'label' => __( 'Dupatta / Shawl Details', 'jt-collections' ),
			'type'  => 'textarea',
		),
		'_jt_embroidery_details' => array(
			'label' => __( 'Embroidery Specifications', 'jt-collections' ),
			'type'  => 'textarea',
		),
		'_jt_printing_details'   => array(
			'label' => __( 'Printing / Motif Details', 'jt-collections' ),
			'type'  => 'textarea',
		),
		'_jt_care_instructions'  => array(
			'label' => __( 'Care Instructions', 'jt-collections' ),
			'type'  => 'textarea',
		),
	);
}

/**
 * Register meta box on WooCommerce product edit screen.
 */
function jt_register_product_specs_metabox() {
	add_meta_box(
		'jt_unstitched_specs_box',
		__( 'JT Collections — Unstitched Suit Specs & Product Video', 'jt-collections' ),
		'jt_render_product_specs_metabox',
		'product',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'jt_register_product_specs_metabox' );

/**
 * Render meta box fields inside wp-admin product editor (including multi-image gallery & video picker).
 */
function jt_render_product_specs_metabox( $post ) {
	wp_nonce_field( 'jt_save_product_specs', 'jt_product_specs_nonce' );
	$fields      = jt_get_unstitched_meta_fields();
	$thumb_id    = get_post_thumbnail_id( $post->ID );
	$thumb_url   = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'thumbnail' ) : '';
	$gallery_raw = (string) get_post_meta( $post->ID, '_product_image_gallery', true );
	$gallery_ids = array_values( array_filter( array_map( 'absint', explode( ',', $gallery_raw ) ) ) );

	echo '<p class="description" style="margin-bottom:12px;">' . esc_html__( 'Manage Main Picture, Multiple Gallery Pictures, Showcase Video, and Unstitched Fabric Specifications for this suit.', 'jt-collections' ) . '</p>';

	// Visual Main Image & Multiple Gallery Picker inside Meta Box
	echo '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px;padding:12px;background:#faf8f5;border:1px solid #e7e2da;border-radius:8px;margin-bottom:16px;">';
	echo '<div>';
	echo '<strong>' . esc_html__( 'Main Suit Picture', 'jt-collections' ) . '</strong><br />';
	echo '<div style="display:flex;align-items:center;gap:10px;margin-top:8px;">';
	echo '<img id="jt-single-main-img-preview" src="' . esc_url( $thumb_url ) . '" style="width:64px;height:80px;object-fit:contain;border:1px solid #ccc;border-radius:6px;background:#fff;' . ( $thumb_url ? '' : 'display:none;' ) . '" />';
	echo '<input type="hidden" id="jt-single-main-img-id" name="jt_single_main_image_id" value="' . esc_attr( (string) $thumb_id ) . '" />';
	echo '<button type="button" class="button" id="jt-single-pick-main">' . esc_html__( 'Select / Change Main Image', 'jt-collections' ) . '</button>';
	echo '</div>';
	echo '</div>';

	echo '<div>';
	echo '<strong>' . esc_html__( 'Multiple Gallery Pictures', 'jt-collections' ) . '</strong><br />';
	echo '<div id="jt-single-gallery-list" style="display:flex;gap:8px;flex-wrap:wrap;margin:8px 0;">';
	foreach ( $gallery_ids as $gid ) {
		$gurl = wp_get_attachment_image_url( $gid, 'thumbnail' );
		if ( ! $gurl ) {
			continue;
		}
		echo '<span class="jt-sg-chip" data-id="' . esc_attr( (string) $gid ) . '" style="position:relative;display:inline-block;">';
		echo '<img src="' . esc_url( $gurl ) . '" style="width:52px;height:66px;object-fit:cover;border:1px solid #ccc;border-radius:4px;" />';
		echo '<button type="button" class="jt-sg-remove" style="position:absolute;top:-5px;right:-5px;background:#dc2626;color:#fff;border:none;border-radius:50%;width:17px;height:17px;font-size:11px;line-height:1;cursor:pointer;">&times;</button>';
		echo '</span>';
	}
	echo '</div>';
	echo '<input type="hidden" id="jt-single-gallery-ids" name="jt_single_gallery_ids" value="' . esc_attr( implode( ',', $gallery_ids ) ) . '" />';
	echo '<button type="button" class="button" id="jt-single-pick-gallery">' . esc_html__( '+ Add Multiple Pictures', 'jt-collections' ) . '</button>';
	echo '</div>';
	echo '</div>';

	echo '<table class="form-table"><tbody>';
	foreach ( $fields as $key => $cfg ) {
		$value = get_post_meta( $post->ID, $key, true );
		if ( '_jt_care_instructions' === $key && '' === $value ) {
			$value = 'Do not use bleach. Wash colored fabric separately from white. Do not dry in direct sunlight. Iron at moderate temperature. Soak unstitched fabric in lukewarm water for 2 hours before stitching.';
		}
		if ( '_jt_video_url' === $key && '' === $value ) {
			$value = JT_THEME_URI . '/assets/videos/jt-fashion-showcase.mp4';
		}
		echo '<tr>';
		echo '<th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $cfg['label'] ) . '</label></th>';
		echo '<td>';
		if ( 'textarea' === $cfg['type'] ) {
			echo '<textarea id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" rows="2" class="large-text">' . esc_textarea( (string) $value ) . '</textarea>';
		} else {
			echo '<input type="' . esc_attr( $cfg['type'] ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( (string) $value ) . '" class="large-text" />';
			if ( '_jt_video_url' === $key ) {
				$preview_vid = ! empty( $value ) ? $value : ( JT_THEME_URI . '/assets/videos/jt-fashion-showcase.mp4' );
				echo '<div style="margin-top:8px;display:flex;gap:8px;align-items:center;flex-wrap:wrap;">';
				echo '<input type="file" id="jt-single-video-file" accept="video/mp4,video/webm,video/quicktime" style="display:none;" />';
				echo '<button type="button" class="button button-primary" id="jt-single-upload-video">' . esc_html__( 'Upload Video from Computer', 'jt-collections' ) . '</button>';
				echo '<button type="button" class="button" id="jt-single-pick-video">' . esc_html__( 'Select Video from Media Library', 'jt-collections' ) . '</button>';
				echo '<button type="button" class="button" id="jt-single-reset-video">' . esc_html__( 'Reset to Default', 'jt-collections' ) . '</button>';
				echo '<span id="jt-single-video-status" style="font-weight:600;color:#071F35;"></span>';
				echo '</div>';
				echo '<div style="margin-top:8px;">';
				echo '<video id="jt-single-video-preview" src="' . esc_url( $preview_vid ) . '" controls muted playsinline preload="metadata" style="max-width:300px;max-height:170px;border-radius:8px;background:#071F35;border:1px solid #d1d5db;display:block;"></video>';
				echo '</div>';
			}
		}
		if ( ! empty( $cfg['hint'] ) ) {
			echo '<p class="description">' . esc_html( $cfg['hint'] ) . '</p>';
		}
		echo '</td>';
		echo '</tr>';
	}
	echo '</tbody></table>';
	if ( function_exists( 'jt_render_product_video_gallery_ui' ) ) {
		jt_render_product_video_gallery_ui( $post->ID );
	}
	?>
	<script>
	(function($){
		$('#jt-single-pick-main').on('click', function(e){
			e.preventDefault();
			if (!wp || !wp.media) return;
			var f = wp.media({ title: 'Select Main Suit Picture', button: { text: 'Set Main Picture' }, multiple: false, library: { type: 'image' } });
			f.on('select', function(){
				var a = f.state().get('selection').first().toJSON();
				$('#jt-single-main-img-id').val(a.id);
				$('#jt-single-main-img-preview').attr('src', a.url).show();
			});
			f.open();
		});
		function syncSingleGallery(){
			var ids = [];
			$('#jt-single-gallery-list .jt-sg-chip').each(function(){ ids.push($(this).attr('data-id')); });
			$('#jt-single-gallery-ids').val(ids.join(','));
		}
		$(document).on('click', '.jt-sg-remove', function(){
			$(this).closest('.jt-sg-chip').remove();
			syncSingleGallery();
		});
		$('#jt-single-pick-gallery').on('click', function(e){
			e.preventDefault();
			if (!wp || !wp.media) return;
			var f = wp.media({ title: 'Add Multiple Gallery Pictures', button: { text: 'Add Pictures' }, multiple: true, library: { type: 'image' } });
			f.on('select', function(){
				f.state().get('selection').toJSON().forEach(function(a){
					if ($('#jt-single-gallery-list .jt-sg-chip[data-id="'+a.id+'"]').length === 0) {
						var u = (a.sizes && a.sizes.thumbnail) ? a.sizes.thumbnail.url : a.url;
						$('#jt-single-gallery-list').append('<span class="jt-sg-chip" data-id="'+a.id+'" style="position:relative;display:inline-block;"><img src="'+u+'" style="width:52px;height:66px;object-fit:cover;border:1px solid #ccc;border-radius:4px;" /><button type="button" class="jt-sg-remove" style="position:absolute;top:-5px;right:-5px;background:#dc2626;color:#fff;border:none;border-radius:50%;width:17px;height:17px;font-size:11px;line-height:1;cursor:pointer;">&times;</button></span>');
					}
				});
				syncSingleGallery();
			});
			f.open();
		});
		function syncSingleVideoPreview(url){
			var u = url || <?php echo wp_json_encode( JT_THEME_URI . '/assets/videos/jt-fashion-showcase.mp4' ); ?>;
			var $v = $('#jt-single-video-preview');
			if ($v.length) {
				$v.attr('src', u);
				if ($v[0] && typeof $v[0].load === 'function') $v[0].load();
			}
		}
		$('#_jt_video_url').on('input change', function(){
			syncSingleVideoPreview($(this).val().trim());
		});
		$('#jt-single-upload-video').on('click', function(e){
			e.preventDefault();
			$('#jt-single-video-file').trigger('click');
		});
		$('#jt-single-video-file').on('change', function(){
			var input = this;
			if (!input.files || !input.files[0]) return;
			var $btn = $('#jt-single-upload-video');
			var $st = $('#jt-single-video-status');
			var fd = new FormData();
			fd.append('action', 'jt_upload_product_video');
			fd.append('nonce', <?php echo wp_json_encode( wp_create_nonce( 'jt_catalog_manager_nonce' ) ); ?>);
			fd.append('wc_id', <?php echo wp_json_encode( (int) $post->ID ); ?>);
			fd.append('video_file', input.files[0]);

			$btn.prop('disabled', true);
			$st.css('color', '#071F35').text('Uploading video...');
			$.ajax({
				url: <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>,
				type: 'POST',
				data: fd,
				processData: false,
				contentType: false
			}).done(function(res){
				$btn.prop('disabled', false);
				if (res && res.success && res.data && res.data.url) {
					$('#_jt_video_url').val(res.data.url);
					syncSingleVideoPreview(res.data.url);
					$st.css('color', '#047857').text('Uploaded! Click Update/Publish to save suit.');
				} else {
					var msg = (res && res.data && res.data.message) ? res.data.message : 'Upload failed';
					$st.css('color', '#dc2626').text(msg);
				}
			}).fail(function(){
				$btn.prop('disabled', false);
				$st.css('color', '#dc2626').text('Upload error');
			}).always(function(){
				$(input).val('');
			});
		});
		$('#jt-single-reset-video').on('click', function(e){
			e.preventDefault();
			var defUrl = <?php echo wp_json_encode( JT_THEME_URI . '/assets/videos/jt-fashion-showcase.mp4' ); ?>;
			$('#_jt_video_url').val(defUrl);
			syncSingleVideoPreview(defUrl);
		});
		$('#jt-single-pick-video').on('click', function(e){
			e.preventDefault();
			if (!wp || !wp.media) return;
			var f = wp.media({ title: 'Select Video MP4', button: { text: 'Use Video' }, multiple: false, library: { type: 'video' } });
			f.on('select', function(){
				var a = f.state().get('selection').first().toJSON();
				$('#_jt_video_url').val(a.url);
				syncSingleVideoPreview(a.url);
			});
			f.open();
		});
	})(jQuery);
	</script>
	<?php
}

/**
 * Save custom unstitched specs, main image & multiple gallery images when saved in WP backend.
 */
function jt_save_product_specs_metabox( $post_id ) {
	if ( ! isset( $_POST['jt_product_specs_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jt_product_specs_nonce'] ) ), 'jt_save_product_specs' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['jt_single_main_image_id'] ) ) {
		$main_id = absint( $_POST['jt_single_main_image_id'] );
		if ( $main_id > 0 ) {
			set_post_thumbnail( $post_id, $main_id );
		}
	}
	if ( isset( $_POST['jt_single_gallery_ids'] ) ) {
		$g_raw = sanitize_text_field( wp_unslash( $_POST['jt_single_gallery_ids'] ) );
		$g_ids = array_values( array_unique( array_filter( array_map( 'absint', explode( ',', $g_raw ) ) ) ) );
		update_post_meta( $post_id, '_product_image_gallery', implode( ',', $g_ids ) );
	}

	foreach ( jt_get_unstitched_meta_fields() as $key => $cfg ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $key ] );
		if ( '_jt_video_url' === $key ) {
			$clean = esc_url_raw( $raw );
		} elseif ( 'textarea' === $cfg['type'] ) {
			$clean = sanitize_textarea_field( $raw );
		} else {
			$clean = sanitize_text_field( $raw );
		}
		update_post_meta( $post_id, $key, $clean );
	}
}
add_action( 'save_post_product', 'jt_save_product_specs_metabox' );

/**
 * Ensure an attachment exists in WP Media Library for a theme product asset image URL.
 */
function jt_attach_theme_product_image( $image_url, $title = '' ) {
	$filename = wp_basename( (string) $image_url );
	if ( empty( $filename ) ) {
		return 0;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_jt_source_file',
			'meta_value'     => $filename,
		)
	);

	$source_path = JT_THEME_DIR . '/assets/images/products/' . $filename;
	if ( ! empty( $existing ) ) {
		$existing_id   = (int) $existing[0];
		$existing_file = function_exists( 'get_attached_file' ) ? get_attached_file( $existing_id ) : '';
		if (
			file_exists( $source_path ) &&
			$existing_file &&
			file_exists( $existing_file ) &&
			( @filesize( $source_path ) !== @filesize( $existing_file ) || @md5_file( $source_path ) !== @md5_file( $existing_file ) )
		) {
			@copy( $source_path, $existing_file );
			if ( ! function_exists( 'wp_generate_attachment_metadata' ) ) {
				require_once ABSPATH . 'wp-admin/includes/file.php';
				require_once ABSPATH . 'wp-admin/includes/image.php';
				require_once ABSPATH . 'wp-admin/includes/media.php';
			}
			$regen = wp_generate_attachment_metadata( $existing_id, $existing_file );
			if ( ! is_wp_error( $regen ) && ! empty( $regen ) ) {
				wp_update_attachment_metadata( $existing_id, $regen );
			}
		}
		return $existing_id;
	}

	if ( ! file_exists( $source_path ) ) {
		return 0;
	}

	$upload_dir = wp_upload_dir();
	if ( ! empty( $upload_dir['error'] ) ) {
		return 0;
	}

	$target_dir = trailingslashit( $upload_dir['basedir'] ) . 'jt-products';
	if ( ! file_exists( $target_dir ) ) {
		wp_mkdir_p( $target_dir );
	}

	$dest_file = trailingslashit( $target_dir ) . $filename;
	if ( ! file_exists( $dest_file ) ) {
		@copy( $source_path, $dest_file );
	}
	if ( ! file_exists( $dest_file ) ) {
		return 0;
	}

	$filetype = wp_check_filetype( $dest_file, null );
	$attach_id = wp_insert_attachment(
		array(
			'guid'           => trailingslashit( $upload_dir['baseurl'] ) . 'jt-products/' . $filename,
			'post_mime_type' => $filetype['type'] ? $filetype['type'] : 'image/jpeg',
			'post_title'     => $title ? sanitize_text_field( $title ) : preg_replace( '/\.[^.]+$/', '', $filename ),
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
	update_post_meta( $attach_id, '_jt_source_file', $filename );

	return (int) $attach_id;
}

/**
 * Import or sync all 34 unstitched catalog items, images, category thumbnails, and starter reviews into WooCommerce.
 */
/**
 * Fast Single-Product Importer helper used by chunked AJAX batches (zero timeouts on shared hosts).
 */
function jt_sync_single_wc_product_item( $item, $term_ids, $force_update = false ) {
	$existing_id = 0;
	if ( ! empty( $item['sku'] ) ) {
		$existing_id = wc_get_product_id_by_sku( $item['sku'] );
	}
	if ( ! $existing_id && ! empty( $item['slug'] ) ) {
		$by_slug = get_page_by_path( $item['slug'], OBJECT, 'product' );
		if ( $by_slug && 'trash' !== $by_slug->post_status ) {
			$existing_id = (int) $by_slug->ID;
		}
	}

	if ( $existing_id && ! $force_update ) {
		$product = wc_get_product( $existing_id );
		if ( $product instanceof WC_Product ) {
			return 'skipped';
		}
	}

	$is_new  = ( 0 === $existing_id );
	$product = $existing_id ? wc_get_product( $existing_id ) : new WC_Product_Simple();
	if ( ! ( $product instanceof WC_Product ) ) {
		$product = new WC_Product_Simple();
		$is_new  = true;
	}

	$product->set_name( $item['name'] );
	$product->set_slug( $item['slug'] );
	$product->set_status( 'publish' );
	$product->set_catalog_visibility( 'visible' );
	$product->set_sku( $item['sku'] );
	$product->set_short_description( $item['pieces'] . ' — ' . $item['fabric'] . '. ' . $item['description'] );
	$product->set_description(
		$item['description'] . "\n\n" .
		'Shirt: ' . $item['shirt_details'] . "\n" .
		'Trouser: ' . $item['trouser_details'] . "\n" .
		'Dupatta / Shawl: ' . $item['dupatta_details'] . "\n" .
		'Embroidery: ' . $item['embroidery_details'] . "\n" .
		'Printing: ' . $item['printing_details']
	);

	if ( null !== $item['price'] && '' !== $item['price'] ) {
		$price_str = (string) $item['price'];
		$reg_str   = ( ! empty( $item['regular_price'] ) && (float) $item['regular_price'] > (float) $item['price'] )
			? (string) $item['regular_price']
			: $price_str;
		$product->set_regular_price( $reg_str );
		$product->set_sale_price( ( $reg_str !== $price_str ) ? $price_str : '' );
		$product->set_price( $price_str );
	} else {
		$product->set_regular_price( '' );
		$product->set_sale_price( '' );
		$product->set_price( '' );
	}

	$product->set_stock_status( ! empty( $item['in_stock'] ) ? 'instock' : 'outofstock' );
	$product->set_featured( ! empty( $item['is_featured'] ) );

	$cat_slug = $item['category_slug'];
	if ( ! empty( $term_ids[ $cat_slug ] ) ) {
		$product->set_category_ids( array( $term_ids[ $cat_slug ] ) );
	}

	$img_ids = array();
	foreach ( (array) $item['image_urls'] as $img_url ) {
		$att_id = jt_attach_theme_product_image( $img_url, $item['code'] . ' — ' . $item['name'] );
		if ( $att_id ) {
			$img_ids[] = $att_id;
		}
	}
	if ( ! empty( $img_ids ) ) {
		$product->set_image_id( $img_ids[0] );
		if ( count( $img_ids ) > 1 ) {
			$product->set_gallery_image_ids( array_slice( $img_ids, 1 ) );
		}
	}

	$attributes = array();
	$attr_specs = array(
		'Fabric' => array( $item['fabric'] ),
		'Pieces' => array( $item['pieces'] ),
		'Color'  => ! empty( $item['colors'] ) ? $item['colors'] : array( 'As Shown' ),
	);
	$pos = 0;
	foreach ( $attr_specs as $attr_name => $options ) {
		$attribute = new WC_Product_Attribute();
		$attribute->set_id( 0 );
		$attribute->set_name( $attr_name );
		$attribute->set_options( $options );
		$attribute->set_position( $pos++ );
		$attribute->set_visible( true );
		$attribute->set_variation( false );
		$attributes[] = $attribute;
	}
	$product->set_attributes( $attributes );

	$product_id = $product->save();
	if ( $product_id ) {
		update_post_meta( $product_id, '_jt_video_url', ! empty( $item['video_url'] ) ? $item['video_url'] : JT_THEME_URI . '/assets/videos/jt-fashion-showcase.mp4' );
		update_post_meta( $product_id, '_jt_collection', $item['collection'] );
		update_post_meta( $product_id, '_jt_pieces', $item['pieces'] );
		update_post_meta( $product_id, '_jt_colors', implode( ', ', (array) $item['colors'] ) );
		update_post_meta( $product_id, '_jt_shirt_details', $item['shirt_details'] );
		update_post_meta( $product_id, '_jt_trouser_details', $item['trouser_details'] );
		update_post_meta( $product_id, '_jt_dupatta_details', $item['dupatta_details'] );
		update_post_meta( $product_id, '_jt_embroidery_details', $item['embroidery_details'] );
		update_post_meta( $product_id, '_jt_printing_details', $item['printing_details'] );
		update_post_meta( $product_id, '_jt_care_instructions', $item['care_instructions'] );

		wp_update_post(
			array(
				'ID'             => $product_id,
				'comment_status' => 'open',
			)
		);

		$existing_comments = get_comments(
			array(
				'post_id' => $product_id,
				'count'   => true,
			)
		);
		if ( 0 === (int) $existing_comments ) {
			$seed_reviews = array(
				array(
					'author'  => 'Ayesha Siddiqui',
					'city'    => 'Lahore',
					'rating'  => 5,
					'content' => 'Heavyweight ' . $item['fabric'] . ' with crisp embroidery finishing and accurate colors.',
				),
				array(
					'author'  => 'Hina Farooq',
					'city'    => 'Islamabad',
					'rating'  => 5,
					'content' => 'Generous unstitched fabric length and neat dupatta work. Delivered cleanly in 3 days.',
				),
			);
			foreach ( $seed_reviews as $rev ) {
				$cid = wp_insert_comment(
					array(
						'comment_post_ID'      => $product_id,
						'comment_author'       => $rev['author'] . ' (' . $rev['city'] . ')',
						'comment_author_email' => 'tayyabjavaid71@gmail.com',
						'comment_content'      => $rev['content'],
						'comment_type'         => 'review',
						'comment_approved'     => 1,
					)
				);
				if ( $cid && ! is_wp_error( $cid ) ) {
					add_comment_meta( $cid, 'rating', $rev['rating'] );
					add_comment_meta( $cid, 'verified', 1 );
				}
			}
		}

		return $is_new ? 'imported' : 'updated';
	}

	return 'skipped';
}

/**
 * Ensure WooCommerce primary category terms + thumbnails exist.
 */
function jt_ensure_wc_categories_with_thumbs( $force_update = false ) {
	$term_ids   = array();
	$blueprints = jt_get_primary_category_blueprints();
	foreach ( $blueprints as $slug => $cat ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term || is_wp_error( $term ) ) {
			$created = wp_insert_term(
				$cat['name'],
				'product_cat',
				array(
					'slug'        => $slug,
					'description' => $cat['description'],
				)
			);
			if ( ! is_wp_error( $created ) && isset( $created['term_id'] ) ) {
				$term_ids[ $slug ] = (int) $created['term_id'];
			}
		} else {
			$term_ids[ $slug ] = (int) $term->term_id;
		}

		if ( ! empty( $term_ids[ $slug ] ) ) {
			$existing_thumb = get_term_meta( $term_ids[ $slug ], 'thumbnail_id', true );
			if ( $force_update || empty( $existing_thumb ) ) {
				$cat_img_id = jt_attach_theme_product_image( $cat['image'], $cat['name'] . ' Category' );
				if ( $cat_img_id ) {
					update_term_meta( $term_ids[ $slug ], 'thumbnail_id', $cat_img_id );
				}
			}
		}
	}
	return $term_ids;
}

/**
 * Chunked batch importer (5 suits per AJAX call so Hostinger PHP never times out).
 */
function jt_import_wc_batch( $offset = 0, $limit = 5, $force_update = false ) {
	if ( ! class_exists( 'WooCommerce' ) || ! class_exists( 'WC_Product_Simple' ) ) {
		return array(
			'ok'         => false,
			'message'    => 'WooCommerce plugin must be installed and activated first.',
			'done'       => true,
			'nextOffset' => 0,
			'total'      => 0,
		);
	}

	$items    = jt_get_starter_products_data();
	$total    = count( $items );
	$offset   = max( 0, (int) $offset );
	$limit    = max( 1, min( 10, (int) $limit ) );
	$slice    = array_slice( $items, $offset, $limit );
	$term_ids = jt_ensure_wc_categories_with_thumbs( 0 === $offset && $force_update );

	$imported = 0;
	$updated  = 0;
	foreach ( $slice as $item ) {
		$res = jt_sync_single_wc_product_item( $item, $term_ids, $force_update );
		if ( 'imported' === $res ) {
			$imported++;
		} elseif ( 'updated' === $res ) {
			$updated++;
		}
	}

	$next_offset = $offset + count( $slice );
	$done        = ( $next_offset >= $total );
	if ( $done ) {
		update_option( 'jt_wc_products_imported_v2', 1 );
	}

	return array(
		'ok'         => true,
		'done'       => $done,
		'nextOffset' => $next_offset,
		'total'      => $total,
		'imported'   => $imported,
		'updated'    => $updated,
	);
}

/**
 * Full synchronous importer (only for manual fallback; chunked AJAX is preferred).
 */
function jt_import_all_products_to_woocommerce( $force_update = false ) {
	if ( ! class_exists( 'WooCommerce' ) || ! class_exists( 'WC_Product_Simple' ) ) {
		return array(
			'ok'       => false,
			'message'  => 'WooCommerce plugin must be installed and activated first.',
			'imported' => 0,
			'updated'  => 0,
			'total'    => 0,
		);
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 );
	}
	$items    = jt_get_starter_products_data();
	$term_ids = jt_ensure_wc_categories_with_thumbs( $force_update );
	$imported = 0;
	$updated  = 0;
	foreach ( $items as $item ) {
		$res = jt_sync_single_wc_product_item( $item, $term_ids, $force_update );
		if ( 'imported' === $res ) {
			$imported++;
		} elseif ( 'updated' === $res ) {
			$updated++;
		}
	}
	update_option( 'jt_wc_products_imported_v2', 1 );
	return array(
		'ok'       => true,
		'message'  => sprintf( 'Synced %d unstitched suits (%d imported, %d updated) into WooCommerce.', count( $items ), $imported, $updated ),
		'imported' => $imported,
		'updated'  => $updated,
		'total'    => count( $items ),
	);
}

/**
 * Deduplicate & clean Shop to exact 34 separate suits (trashes duplicate SKU/title copies & extra dummy products).
 */
function jt_cleanup_duplicate_wc_products( $trash_non_catalog = true ) {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return array( 'ok' => false, 'message' => 'WooCommerce not active', 'trashed' => 0, 'remaining' => 0 );
	}

	$starter        = jt_get_starter_products_data();
	$valid_skus     = array();
	$valid_slugs    = array();
	$valid_names    = array();
	foreach ( $starter as $it ) {
		if ( ! empty( $it['sku'] ) ) {
			$valid_skus[ strtolower( $it['sku'] ) ] = true;
		}
		$valid_slugs[ $it['slug'] ]                  = true;
		$valid_names[ strtolower( $it['name'] ) ]    = true;
	}

	$all_posts = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
			'posts_per_page' => -1,
			'orderby'        => 'ID',
			'order'          => 'ASC',
		)
	);

	$seen_canonical = array();
	$trashed        = 0;

	foreach ( $all_posts as $p ) {
		$sku       = strtolower( trim( (string) get_post_meta( $p->ID, '_sku', true ) ) );
		$slug      = $p->post_name;
		$base_slug = preg_replace( '/-\d+$/', '', $slug );
		$title_key = strtolower( trim( $p->post_title ) );

		$is_canonical = ( isset( $valid_slugs[ $slug ] ) || isset( $valid_slugs[ $base_slug ] ) || ( $sku && isset( $valid_skus[ $sku ] ) ) || isset( $valid_names[ $title_key ] ) );

		if ( ! $is_canonical ) {
			if ( $trash_non_catalog ) {
				wp_trash_post( $p->ID );
				$trashed++;
			}
			continue;
		}

		$canon_key = $sku ? ( 'sku:' . $sku ) : ( 'title:' . $title_key );
		if ( isset( $seen_canonical[ $canon_key ] ) ) {
			wp_trash_post( $p->ID );
			$trashed++;
		} else {
			$seen_canonical[ $canon_key ] = $p->ID;
		}
	}

	if ( function_exists( 'wc_delete_product_transients' ) ) {
		wc_delete_product_transients();
	}

	$remaining = count(
		get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
			)
		)
	);

	return array(
		'ok'        => true,
		'message'   => sprintf( 'Cleaned %d duplicate/extra items. Published Shop count is now %d.', $trashed, $remaining ),
		'trashed'   => $trashed,
		'remaining' => $remaining,
	);
}

/**
 * AJAX handlers for timeout-safe 5-by-5 batch import and catalog deduplication.
 */
function jt_ajax_import_batch() {
	check_ajax_referer( 'jt_setup_batch_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => 'Permission denied' ), 403 );
	}
	$offset = isset( $_POST['offset'] ) ? absint( $_POST['offset'] ) : 0;
	$force  = ! empty( $_POST['force'] );
	$res    = jt_import_wc_batch( $offset, 5, $force );
	wp_send_json_success( $res );
}
add_action( 'wp_ajax_jt_import_batch', 'jt_ajax_import_batch' );

function jt_ajax_cleanup_duplicates() {
	check_ajax_referer( 'jt_setup_batch_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => 'Permission denied' ), 403 );
	}
	$res = jt_cleanup_duplicate_wc_products( true );
	wp_send_json_success( $res );
}
add_action( 'wp_ajax_jt_cleanup_duplicates', 'jt_ajax_cleanup_duplicates' );

