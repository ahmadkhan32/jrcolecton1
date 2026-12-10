<?php
/**
 * WordPress Page Media, Banners & Backgrounds Manager (Post Meta + Term Meta + REST API)
 *
 * Allows managing desktop banner image, mobile banner image, background image/color,
 * section image, heading, description, and CTA button per existing page from WP Admin.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jt_get_manageable_page_slugs() {
	return array(
		'home'            => 'Homepage Sections Banner',
		'shop'            => 'Shop Archive (/shop/)',
		'dhanak'          => 'Dhanak Collection Banner',
		'khaddar'         => 'Khaddar Collection Banner',
		'linen'           => 'Linen Collection Banner',
		'karandi'         => 'Karandi Collection Banner',
		'about-us'        => 'About Us (/about-us/)',
		'contact'         => 'Contact Us (/contact/)',
		'wishlist'        => 'Wishlist (/wishlist/)',
		'track-order'     => 'Track Order (/track-order/)',
		'blog'            => 'Our Blog (/blog/)',
		'cart'            => 'Your Cart (/cart/)',
		'checkout'        => 'Checkout (/checkout/)',
		'my-account'      => 'My Account (/my-account/)',
		'login'           => 'Login / Register (/login/)',
		'forgot-password' => 'Forgot Password (/forgot-password/)',
		'faq'             => 'FAQ (/faq/)',
		'shipping-policy' => 'Shipping Policy (/shipping-policy/)',
		'returns-policy'  => 'Returns Policy (/returns-policy/)',
		'privacy-policy'  => 'Privacy Policy (/privacy-policy/)',
	);
}

/**
 * Retrieve saved media & banner overrides keyed by slug.
 */
function jt_get_all_page_media() {
	$saved  = get_option( 'jt_page_media_overrides', array() );
	$saved  = is_array( $saved ) ? $saved : array();
	$slugs  = jt_get_manageable_page_slugs();
	$output = array();

	foreach ( $slugs as $slug => $label ) {
		$ov   = $saved[ $slug ] ?? array();
		$page = get_page_by_path( $slug );

		$post_banner  = $page ? (string) get_post_meta( $page->ID, '_jt_banner_desktop', true ) : '';
		$post_mobile  = $page ? (string) get_post_meta( $page->ID, '_jt_banner_mobile', true ) : '';
		$post_bg_img  = $page ? (string) get_post_meta( $page->ID, '_jt_bg_image', true ) : '';
		$post_bg_col  = $page ? (string) get_post_meta( $page->ID, '_jt_bg_color', true ) : '';
		$post_sec_img = $page ? (string) get_post_meta( $page->ID, '_jt_section_image', true ) : '';
		$post_heading = $page ? (string) get_post_meta( $page->ID, '_jt_section_heading', true ) : '';
		$post_desc    = $page ? (string) get_post_meta( $page->ID, '_jt_section_desc', true ) : '';
		$post_cta_txt = $page ? (string) get_post_meta( $page->ID, '_jt_cta_label', true ) : '';
		$post_cta_url = $page ? (string) get_post_meta( $page->ID, '_jt_cta_url', true ) : '';

		if ( ! $post_banner && $page ) {
			$featured = get_the_post_thumbnail_url( $page->ID, 'full' );
			if ( $featured ) {
				$post_banner = (string) $featured;
			}
		}

		// WooCommerce Product Category thumbnail support for collection routes
		$cat_thumb = '';
		if ( taxonomy_exists( 'product_cat' ) && in_array( $slug, array( 'dhanak', 'khaddar', 'linen', 'karandi' ), true ) ) {
			$term = get_term_by( 'slug', $slug, 'product_cat' );
			if ( $term && ! is_wp_error( $term ) ) {
				$tid       = get_term_meta( $term->term_id, 'thumbnail_id', true );
				$cat_thumb = $tid ? (string) wp_get_attachment_image_url( $tid, 'large' ) : '';
			}
		}

		$output[ $slug ] = array(
			'slug'           => $slug,
			'label'          => $label,
			'desktopBanner'  => $post_banner ?: ( $ov['desktopBanner'] ?? $cat_thumb ),
			'mobileBanner'   => $post_mobile ?: ( $ov['mobileBanner'] ?? '' ),
			'bgImage'        => $post_bg_img ?: ( $ov['bgImage'] ?? '' ),
			'bgColor'        => $post_bg_col ?: ( $ov['bgColor'] ?? '' ),
			'sectionImage'   => $post_sec_img ?: ( $ov['sectionImage'] ?? '' ),
			'sectionHeading' => $post_heading ?: ( $ov['sectionHeading'] ?? '' ),
			'description'    => $post_desc ?: ( $ov['description'] ?? '' ),
			'ctaLabel'       => $post_cta_txt ?: ( $ov['ctaLabel'] ?? '' ),
			'ctaUrl'         => $post_cta_url ?: ( $ov['ctaUrl'] ?? '' ),
		);
	}

	return $output;
}

/**
 * Helper to fetch single page media configuration cleanly in PHP templates.
 */
function jt_get_page_media_config( $slug ) {
	$all = jt_get_all_page_media();
	return $all[ sanitize_title( $slug ) ] ?? array(
		'desktopBanner'  => '',
		'mobileBanner'   => '',
		'bgImage'        => '',
		'bgColor'        => '',
		'sectionImage'   => '',
		'sectionHeading' => '',
		'description'    => '',
		'ctaLabel'       => '',
		'ctaUrl'         => '',
	);
}

/**
 * Build safe inline CSS style string for page hero banner sections.
 */
function jt_get_page_banner_style( $cfg ) {
	$styles = array();
	if ( ! empty( $cfg['bgColor'] ) ) {
		$styles[] = 'background-color:' . esc_attr( $cfg['bgColor'] );
	}
	$img = ! empty( $cfg['bgImage'] ) ? $cfg['bgImage'] : ( $cfg['desktopBanner'] ?? '' );
	if ( $img ) {
		$styles[] = 'background-image:linear-gradient(rgba(7,31,53,0.68), rgba(7,31,53,0.68)), url(' . esc_url( $img ) . ')';
		$styles[] = 'background-size:cover;background-position:center;color:#ffffff';
	}
	return empty( $styles ) ? '' : implode( ';', $styles ) . ';';
}

/**
 * Add Page Banner & Background Meta Box to WordPress Page editor.
 */
function jt_add_page_media_metabox() {
	add_meta_box(
		'jt_page_media_box',
		__( 'JT Collections — Banner, Background & Section Media', 'jt-collections' ),
		'jt_render_page_media_metabox',
		'page',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'jt_add_page_media_metabox' );

function jt_render_page_media_metabox( $post ) {
	wp_nonce_field( 'jt_save_page_media_meta', 'jt_page_media_nonce' );
	$fields = array(
		'_jt_banner_desktop'  => 'Desktop Banner Image URL',
		'_jt_banner_mobile'   => 'Mobile Banner Image URL',
		'_jt_bg_image'        => 'Background Image URL',
		'_jt_bg_color'        => 'Background Color (Hex / RGBA)',
		'_jt_section_image'   => 'Section Feature Image URL',
		'_jt_section_heading' => 'Override Heading',
		'_jt_section_desc'    => 'Override Subtitle / Description',
		'_jt_cta_label'       => 'CTA Button Text',
		'_jt_cta_url'         => 'CTA Button URL',
	);
	echo '<table class="form-table"><tbody>';
	foreach ( $fields as $key => $label ) {
		$val = (string) get_post_meta( $post->ID, $key, true );
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
		echo '<input type="text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '" class="large-text" />';
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

function jt_save_page_media_metabox( $post_id ) {
	if ( ! isset( $_POST['jt_page_media_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jt_page_media_nonce'] ) ), 'jt_save_page_media_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$url_keys  = array( '_jt_banner_desktop', '_jt_banner_mobile', '_jt_bg_image', '_jt_section_image', '_jt_cta_url' );
	$text_keys = array( '_jt_section_heading', '_jt_cta_label' );

	foreach ( $url_keys as $k ) {
		if ( isset( $_POST[ $k ] ) ) {
			update_post_meta( $post_id, $k, esc_url_raw( wp_unslash( $_POST[ $k ] ) ) );
		}
	}
	foreach ( $text_keys as $k ) {
		if ( isset( $_POST[ $k ] ) ) {
			update_post_meta( $post_id, $k, sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) );
		}
	}
	if ( isset( $_POST['_jt_section_desc'] ) ) {
		update_post_meta( $post_id, '_jt_section_desc', sanitize_textarea_field( wp_unslash( $_POST['_jt_section_desc'] ) ) );
	}
	if ( isset( $_POST['_jt_bg_color'] ) ) {
		update_post_meta( $post_id, '_jt_bg_color', jt_sanitize_color_value( wp_unslash( $_POST['_jt_bg_color'] ) ) );
	}
}
add_action( 'save_post_page', 'jt_save_page_media_metabox' );

/**
 * Render centralized WP Admin Page Media Manager (JT Collections -> Page Media).
 */
function jt_render_page_media_manager_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notice = '';
	if ( ! empty( $_POST['jt_save_all_page_media'] ) && check_admin_referer( 'jt_page_media_bulk_save', 'jt_pm_nonce' ) ) {
		$raw_rows = wp_unslash( $_POST['pm'] ?? array() );
		$saved    = get_option( 'jt_page_media_overrides', array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		foreach ( jt_get_manageable_page_slugs() as $slug => $label ) {
			$r             = $raw_rows[ $slug ] ?? array();
			$saved[ $slug ] = array(
				'desktopBanner'  => esc_url_raw( (string) ( $r['desktopBanner'] ?? '' ) ),
				'mobileBanner'   => esc_url_raw( (string) ( $r['mobileBanner'] ?? '' ) ),
				'bgImage'        => esc_url_raw( (string) ( $r['bgImage'] ?? '' ) ),
				'bgColor'        => jt_sanitize_color_value( $r['bgColor'] ?? '' ),
				'sectionImage'   => esc_url_raw( (string) ( $r['sectionImage'] ?? '' ) ),
				'sectionHeading' => sanitize_text_field( (string) ( $r['sectionHeading'] ?? '' ) ),
				'description'    => sanitize_textarea_field( (string) ( $r['description'] ?? '' ) ),
				'ctaLabel'       => sanitize_text_field( (string) ( $r['ctaLabel'] ?? '' ) ),
				'ctaUrl'         => esc_url_raw( (string) ( $r['ctaUrl'] ?? '' ) ),
			);
			$page = get_page_by_path( $slug );
			if ( $page ) {
				update_post_meta( $page->ID, '_jt_banner_desktop', $saved[ $slug ]['desktopBanner'] );
				update_post_meta( $page->ID, '_jt_banner_mobile', $saved[ $slug ]['mobileBanner'] );
				update_post_meta( $page->ID, '_jt_bg_image', $saved[ $slug ]['bgImage'] );
				update_post_meta( $page->ID, '_jt_bg_color', $saved[ $slug ]['bgColor'] );
				update_post_meta( $page->ID, '_jt_section_image', $saved[ $slug ]['sectionImage'] );
				update_post_meta( $page->ID, '_jt_section_heading', $saved[ $slug ]['sectionHeading'] );
				update_post_meta( $page->ID, '_jt_section_desc', $saved[ $slug ]['description'] );
				update_post_meta( $page->ID, '_jt_cta_label', $saved[ $slug ]['ctaLabel'] );
				update_post_meta( $page->ID, '_jt_cta_url', $saved[ $slug ]['ctaUrl'] );
			}
		}
		update_option( 'jt_page_media_overrides', $saved );
		$notice = '<div class="notice notice-success is-dismissible"><p>All page banners, backgrounds, and section images saved and synced with WordPress &amp; React REST API.</p></div>';
	}

	$all_media  = jt_get_all_page_media();
	$ajax_nonce = wp_create_nonce( 'jt_admin_media_nonce' );
	?>
	<div class="wrap">
		<h1>JT Collections &mdash; Page Banners, Backgrounds &amp; Section Media</h1>
		<p>Update banner images, mobile banners, backgrounds, section visuals, headings, and CTA links across every existing page without modifying code. Exposed automatically at <code>/wp-json/jt/v1/pages-media</code>.</p>
		<?php echo $notice; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

		<form method="post">
			<?php wp_nonce_field( 'jt_page_media_bulk_save', 'jt_pm_nonce' ); ?>
			<input type="hidden" name="jt_save_all_page_media" value="1" />
			<input type="file" id="jt_pm_hidden_file" accept="image/*" style="display:none;" />

			<table class="widefat fixed striped">
				<thead>
					<tr>
						<th style="width:14%;">Page / Collection</th>
						<th style="width:28%;">Desktop &amp; Mobile Banners</th>
						<th style="width:26%;">Background &amp; Section Image</th>
						<th style="width:32%;">Heading, Description &amp; CTA</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $all_media as $slug => $cfg ) : ?>
						<tr>
							<td>
								<strong><?php echo esc_html( $cfg['label'] ); ?></strong><br />
								<code>/<?php echo esc_html( 'home' === $slug ? '' : $slug . '/' ); ?></code>
							</td>
							<td>
								<label style="display:block;margin-bottom:6px;font-size:11px;">Desktop Banner URL
									<div style="display:flex;gap:4px;">
										<input type="url" id="pm_desk_<?php echo esc_attr( $slug ); ?>" name="pm[<?php echo esc_attr( $slug ); ?>][desktopBanner]" value="<?php echo esc_attr( $cfg['desktopBanner'] ); ?>" style="flex:1;" />
										<button type="button" class="button button-small jt-pm-pick" data-target="#pm_desk_<?php echo esc_attr( $slug ); ?>">Library</button>
										<button type="button" class="button button-small jt-pm-up" data-target="#pm_desk_<?php echo esc_attr( $slug ); ?>">Upload</button>
									</div>
								</label>
								<label style="display:block;font-size:11px;">Mobile Banner URL
									<div style="display:flex;gap:4px;">
										<input type="url" id="pm_mob_<?php echo esc_attr( $slug ); ?>" name="pm[<?php echo esc_attr( $slug ); ?>][mobileBanner]" value="<?php echo esc_attr( $cfg['mobileBanner'] ); ?>" style="flex:1;" />
										<button type="button" class="button button-small jt-pm-pick" data-target="#pm_mob_<?php echo esc_attr( $slug ); ?>">Library</button>
									</div>
								</label>
							</td>
							<td>
								<label style="display:block;margin-bottom:6px;font-size:11px;">Background Image URL
									<div style="display:flex;gap:4px;">
										<input type="url" id="pm_bg_<?php echo esc_attr( $slug ); ?>" name="pm[<?php echo esc_attr( $slug ); ?>][bgImage]" value="<?php echo esc_attr( $cfg['bgImage'] ); ?>" style="flex:1;" />
										<button type="button" class="button button-small jt-pm-pick" data-target="#pm_bg_<?php echo esc_attr( $slug ); ?>">Pick</button>
									</div>
								</label>
								<label style="display:block;margin-bottom:6px;font-size:11px;">Background Color (Optional Hex)
									<input type="text" name="pm[<?php echo esc_attr( $slug ); ?>][bgColor]" value="<?php echo esc_attr( $cfg['bgColor'] ); ?>" placeholder="#F8F3EA or #071F35" style="width:100%;" />
								</label>
								<label style="display:block;font-size:11px;">Section Feature Image URL
									<div style="display:flex;gap:4px;">
										<input type="url" id="pm_sec_<?php echo esc_attr( $slug ); ?>" name="pm[<?php echo esc_attr( $slug ); ?>][sectionImage]" value="<?php echo esc_attr( $cfg['sectionImage'] ); ?>" style="flex:1;" />
										<button type="button" class="button button-small jt-pm-pick" data-target="#pm_sec_<?php echo esc_attr( $slug ); ?>">Pick</button>
									</div>
								</label>
							</td>
							<td>
								<input type="text" name="pm[<?php echo esc_attr( $slug ); ?>][sectionHeading]" value="<?php echo esc_attr( $cfg['sectionHeading'] ); ?>" placeholder="Custom Heading (optional)" style="width:100%;margin-bottom:4px;" />
								<input type="text" name="pm[<?php echo esc_attr( $slug ); ?>][description]" value="<?php echo esc_attr( $cfg['description'] ); ?>" placeholder="Custom Description (optional)" style="width:100%;margin-bottom:4px;" />
								<div style="display:grid;grid-template-columns:1fr 1fr;gap:4px;">
									<input type="text" name="pm[<?php echo esc_attr( $slug ); ?>][ctaLabel]" value="<?php echo esc_attr( $cfg['ctaLabel'] ); ?>" placeholder="CTA Text" />
									<input type="url" name="pm[<?php echo esc_attr( $slug ); ?>][ctaUrl]" value="<?php echo esc_attr( $cfg['ctaUrl'] ); ?>" placeholder="CTA URL" />
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<p style="margin-top:16px;">
				<button type="submit" class="button button-primary button-large">Save All Page Media Settings</button>
			</p>
		</form>
	</div>

	<script>
	(function($){
		var ajaxUrl = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
		var nonce = <?php echo wp_json_encode( $ajax_nonce ); ?>;
		var targetSel = null;

		$(document).on('click', '.jt-pm-pick', function(e){
			e.preventDefault();
			var t = $(this).data('target');
			var frame = wp.media({ title: 'Select Page Banner / Image', button: { text: 'Use Image' }, multiple: false, library: { type: 'image' } });
			frame.on('select', function(){
				$(t).val(frame.state().get('selection').first().toJSON().url);
			});
			frame.open();
		});

		$(document).on('click', '.jt-pm-up', function(e){
			e.preventDefault();
			targetSel = $(this).data('target');
			$('#jt_pm_hidden_file').trigger('click');
		});

		$('#jt_pm_hidden_file').on('change', function(){
			var input = this;
			if (!input.files || !input.files[0] || !targetSel) return;
			var fd = new FormData();
			fd.append('action', 'jt_upload_media_asset');
			fd.append('nonce', nonce);
			fd.append('media_kind', 'image');
			fd.append('media_file', input.files[0]);
			$.ajax({ url: ajaxUrl, type: 'POST', data: fd, processData: false, contentType: false })
			.done(function(res){
				if (res && res.success && res.data && res.data.url) {
					$(targetSel).val(res.data.url);
				}
			}).always(function(){
				$(input).val('');
			});
		});
	})(jQuery);
	</script>
	<?php
}

/**
 * Expose /wp-json/jt/v1/pages-media for dynamic React page banners & backgrounds.
 */
function jt_register_page_media_rest_route() {
	register_rest_route(
		'jt/v1',
		'/pages-media',
		array(
			'methods'             => 'GET',
			'callback'            => function () {
				return rest_ensure_response( jt_get_all_page_media() );
			},
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'jt_register_page_media_rest_route' );
