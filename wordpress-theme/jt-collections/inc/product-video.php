<?php
/**
 * WooCommerce Product Multi-Video Gallery (MP4 / WebM / Poster / Ordering)
 *
 * Stores ordered multiple videos cleanly in WooCommerce product metadata (`_jt_product_videos`)
 * while preserving full backward compatibility with `_jt_video_url`.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Normalize & sort multiple product video gallery entries.
 */
function jt_sanitize_product_videos_payload( $raw_items ) {
	if ( is_string( $raw_items ) ) {
		$decoded   = json_decode( $raw_items, true );
		$raw_items = is_array( $decoded ) ? $decoded : array();
	}
	if ( ! is_array( $raw_items ) ) {
		return array();
	}

	$clean = array();
	foreach ( $raw_items as $idx => $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$mp4    = esc_url_raw( (string) ( $row['mp4'] ?? $row['mp4_url'] ?? '' ) );
		$webm   = esc_url_raw( (string) ( $row['webm'] ?? $row['webm_url'] ?? '' ) );
		$poster = esc_url_raw( (string) ( $row['poster'] ?? $row['poster_url'] ?? '' ) );
		$title  = sanitize_text_field( (string) ( $row['title'] ?? '' ) );
		$order  = isset( $row['sortOrder'] ) ? (int) $row['sortOrder'] : ( $idx + 1 );

		if ( '' === $mp4 && '' === $webm ) {
			continue;
		}
		$clean[] = array(
			'title'     => $title ? $title : 'Suit Video ' . ( count( $clean ) + 1 ),
			'mp4'       => $mp4,
			'webm'      => $webm,
			'poster'    => $poster,
			'sortOrder' => $order,
		);
	}

	usort(
		$clean,
		function ( $a, $b ) {
			return (int) $a['sortOrder'] <=> (int) $b['sortOrder'];
		}
	);

	return array_values( $clean );
}

/**
 * Retrieve ordered video gallery entries for a WooCommerce product.
 */
function jt_get_product_videos_array( $product_id, $legacy_video_url = '', $fallback_poster = '' ) {
	$saved = $product_id ? get_post_meta( $product_id, '_jt_product_videos', true ) : array();
	if ( is_string( $saved ) ) {
		$saved = json_decode( $saved, true );
	}
	$list = jt_sanitize_product_videos_payload( $saved );

	$single = $product_id ? (string) get_post_meta( $product_id, '_jt_video_url', true ) : '';
	if ( ! $single && $legacy_video_url ) {
		$single = $legacy_video_url;
	}

	if ( empty( $list ) && $single ) {
		$list[] = array(
			'title'     => 'Product Showcase',
			'mp4'       => esc_url_raw( $single ),
			'webm'      => '',
			'poster'    => esc_url_raw( $fallback_poster ),
			'sortOrder' => 1,
		);
	} elseif ( ! empty( $list ) && $fallback_poster ) {
		foreach ( $list as &$vid ) {
			if ( empty( $vid['poster'] ) ) {
				$vid['poster'] = esc_url_raw( $fallback_poster );
			}
		}
		unset( $vid );
	}

	return $list;
}

/**
 * Render Multi-Video Repeater UI inside WooCommerce Product Edit Screen.
 */
function jt_render_product_video_gallery_ui( $post_id ) {
	$videos     = jt_get_product_videos_array( $post_id );
	$ajax_nonce = wp_create_nonce( 'jt_admin_media_nonce' );
	?>
	<div style="margin-top:16px;padding:14px;background:#f8f6f2;border:1px solid #dfd7c8;border-radius:8px;">
		<div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:10px;">
			<div>
				<strong style="color:#071F35;font-size:13.5px;">Product Video Gallery (Multiple MP4 / WebM Videos &amp; Ordering)</strong>
				<p class="description" style="margin:2px 0 0;">Customers can switch between photos and all product videos cleanly in the gallery. Videos play muted &amp; mobile-friendly.</p>
			</div>
			<button type="button" class="button button-primary" id="jt-vg-add-btn">+ Add Product Video</button>
		</div>

		<input type="hidden" id="jt-product-videos-json" name="jt_product_videos_json" value="<?php echo esc_attr( wp_json_encode( $videos ) ); ?>" />
		<input type="file" id="jt-vg-hidden-file" style="display:none;" />
		<div id="jt-vg-list" style="display:grid;gap:10px;"></div>
	</div>

	<script>
	(function($){
		var rows = [];
		try {
			rows = JSON.parse($('#jt-product-videos-json').val() || '[]');
			if (!Array.isArray(rows)) rows = [];
		} catch(e) { rows = []; }

		var ajaxUrl = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
		var nonce = <?php echo wp_json_encode( $ajax_nonce ); ?>;
		var uploadCtx = null;

		function esc(v){ return String(v||'').replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;'); }

		function syncJson(){
			rows.forEach(function(r, i){ r.sortOrder = i + 1; });
			$('#jt-product-videos-json').val(JSON.stringify(rows));
			if (rows[0] && (rows[0].mp4 || rows[0].webm)) {
				$('#_jt_video_url').val(rows[0].mp4 || rows[0].webm).trigger('change');
			}
		}

		function renderRows(){
			var $wrap = $('#jt-vg-list').empty();
			if (rows.length === 0) {
				$wrap.html('<p style="color:#64748b;margin:4px 0;">No extra videos queued yet. Click <strong>+ Add Product Video</strong> above to add MP4/WebM clips.</p>');
				syncJson();
				return;
			}
			rows.forEach(function(item, idx){
				var html = '<div class="jt-vg-card" data-idx="'+idx+'" style="background:#fff;border:1px solid #cbd5e1;border-radius:8px;padding:10px;display:grid;grid-template-columns:repeat(auto-fit,minmax(175px,1fr));gap:8px;align-items:end;">'
					+ '<label style="font-size:11px;font-weight:600;">Video Label<input type="text" class="jt-vg-field" data-k="title" value="'+esc(item.title)+'" placeholder="Runway Clip" style="width:100%;" /></label>'
					+ '<label style="font-size:11px;font-weight:600;">MP4 URL<div style="display:flex;gap:4px;"><input type="url" class="jt-vg-field" data-k="mp4" value="'+esc(item.mp4)+'" placeholder="https://.../suit.mp4" style="flex:1;" /><button type="button" class="button button-small jt-vg-pick" data-k="mp4" data-kind="video">Lib</button><button type="button" class="button button-small jt-vg-up" data-k="mp4" data-kind="video">Up</button></div></label>'
					+ '<label style="font-size:11px;font-weight:600;">WebM URL (Opt)<div style="display:flex;gap:4px;"><input type="url" class="jt-vg-field" data-k="webm" value="'+esc(item.webm)+'" placeholder="https://.../suit.webm" style="flex:1;" /><button type="button" class="button button-small jt-vg-pick" data-k="webm" data-kind="video">Lib</button></div></label>'
					+ '<label style="font-size:11px;font-weight:600;">Poster Image<div style="display:flex;gap:4px;"><input type="url" class="jt-vg-field" data-k="poster" value="'+esc(item.poster)+'" placeholder="Thumbnail URL" style="flex:1;" /><button type="button" class="button button-small jt-vg-pick" data-k="poster" data-kind="image">Pick</button></div></label>'
					+ '<div style="display:flex;gap:4px;align-items:center;">'
					+ '<button type="button" class="button button-small jt-vg-up-order" title="Move up">&uarr;</button>'
					+ '<button type="button" class="button button-small jt-vg-dn-order" title="Move down">&darr;</button>'
					+ '<button type="button" class="button button-small jt-vg-del" style="color:#dc2626;">Remove</button>'
					+ '</div>'
					+ '</div>';
				$wrap.append(html);
			});
			syncJson();
		}

		$('#jt-vg-add-btn').on('click', function(){
			rows.push({ title: 'Suit Video ' + (rows.length + 1), mp4: '', webm: '', poster: '', sortOrder: rows.length + 1 });
			renderRows();
		});

		$(document).on('input change', '.jt-vg-field', function(){
			var idx = $(this).closest('.jt-vg-card').data('idx');
			var k = $(this).data('k');
			if (rows[idx]) rows[idx][k] = $(this).val();
			syncJson();
		});

		$(document).on('click', '.jt-vg-del', function(){
			var idx = $(this).closest('.jt-vg-card').data('idx');
			rows.splice(idx, 1);
			renderRows();
		});

		$(document).on('click', '.jt-vg-up-order', function(){
			var idx = $(this).closest('.jt-vg-card').data('idx');
			if (idx > 0) { var t = rows[idx-1]; rows[idx-1] = rows[idx]; rows[idx] = t; renderRows(); }
		});

		$(document).on('click', '.jt-vg-dn-order', function(){
			var idx = $(this).closest('.jt-vg-card').data('idx');
			if (idx < rows.length - 1) { var t = rows[idx+1]; rows[idx+1] = rows[idx]; rows[idx] = t; renderRows(); }
		});

		$(document).on('click', '.jt-vg-pick', function(e){
			e.preventDefault();
			var idx = $(this).closest('.jt-vg-card').data('idx');
			var k = $(this).data('k');
			var kind = $(this).data('kind');
			var f = wp.media({ title: 'Select ' + kind, button: { text: 'Use Media' }, multiple: false, library: { type: kind } });
			f.on('select', function(){
				var att = f.state().get('selection').first().toJSON();
				if (rows[idx]) { rows[idx][k] = att.url; renderRows(); }
			});
			f.open();
		});

		$(document).on('click', '.jt-vg-up', function(e){
			e.preventDefault();
			uploadCtx = { idx: $(this).closest('.jt-vg-card').data('idx'), k: $(this).data('k'), kind: $(this).data('kind') };
			$('#jt-vg-hidden-file').attr('accept', 'video/mp4,video/webm,video/quicktime').trigger('click');
		});

		$('#jt-vg-hidden-file').on('change', function(){
			var input = this;
			if (!input.files || !input.files[0] || !uploadCtx) return;
			var fd = new FormData();
			fd.append('action', 'jt_upload_media_asset');
			fd.append('nonce', nonce);
			fd.append('media_kind', uploadCtx.kind);
			fd.append('media_file', input.files[0]);
			$.ajax({ url: ajaxUrl, type: 'POST', data: fd, processData: false, contentType: false })
			.done(function(res){
				if (res && res.success && res.data && res.data.url && rows[uploadCtx.idx]) {
					rows[uploadCtx.idx][uploadCtx.k] = res.data.url;
					renderRows();
				}
			}).always(function(){ $(input).val(''); });
		});

		renderRows();
	})(jQuery);
	</script>
	<?php
}

/**
 * Save `_jt_product_videos` on product save.
 */
function jt_save_product_video_gallery( $post_id ) {
	if ( ! isset( $_POST['jt_product_specs_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jt_product_specs_nonce'] ) ), 'jt_save_product_specs' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['jt_product_videos_json'] ) ) {
		$raw   = wp_unslash( $_POST['jt_product_videos_json'] );
		$clean = jt_sanitize_product_videos_payload( $raw );
		update_post_meta( $post_id, '_jt_product_videos', wp_json_encode( $clean ) );
	}
}
add_action( 'save_post_product', 'jt_save_product_video_gallery', 20 );
