<?php
/**
 * WordPress Admin — JT Collections -> Slider Manager
 *
 * Provides complete UI for adding, editing, deleting, explicitly duplicating,
 * ordering, scheduling, previewing, and uploading desktop/mobile images & MP4/WebM
 * videos via WP Media Library.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Top-Level "JT Collections" Menu & Submenus in wp-admin.
 */
function jt_register_slider_admin_menu() {
	add_menu_page(
		__( 'JT Collections', 'jt-collections' ),
		__( 'JT Collections', 'jt-collections' ),
		'manage_options',
		'jt-slider-manager',
		'jt_render_slider_manager_page',
		'dashicons-slides',
		56
	);

	add_submenu_page(
		'jt-slider-manager',
		__( 'Slider Manager', 'jt-collections' ),
		__( 'Slider Manager', 'jt-collections' ),
		'manage_options',
		'jt-slider-manager',
		'jt_render_slider_manager_page'
	);

	if ( function_exists( 'jt_render_page_media_manager_page' ) ) {
		add_submenu_page(
			'jt-slider-manager',
			__( 'Page Media & Banners', 'jt-collections' ),
			__( 'Page Media', 'jt-collections' ),
			'manage_options',
			'jt-page-media',
			'jt_render_page_media_manager_page'
		);
	}

	if ( function_exists( 'jt_render_catalog_manager_page' ) ) {
		add_submenu_page(
			'jt-slider-manager',
			__( 'Prices & Pictures', 'jt-collections' ),
			__( 'Prices & Pictures', 'jt-collections' ),
			'manage_options',
			'jt-catalog-manager-link',
			'jt_render_catalog_manager_page'
		);
	}

	if ( function_exists( 'jt_render_image_settings_page' ) ) {
		add_submenu_page(
			'jt-slider-manager',
			__( 'Image Settings', 'jt-collections' ),
			__( 'Image Settings', 'jt-collections' ),
			'manage_options',
			'jt-image-settings',
			'jt_render_image_settings_page'
		);
	}
}
add_action( 'admin_menu', 'jt_register_slider_admin_menu' );

/**
 * Enqueue wp.media on JT Collections admin screens.
 */
function jt_slider_admin_enqueue_media( $hook ) {
	if (
		false !== strpos( (string) $hook, 'jt-slider-manager' ) ||
		false !== strpos( (string) $hook, 'jt-page-media' ) ||
		false !== strpos( (string) $hook, 'jt-catalog-manager' )
	) {
		wp_enqueue_media();
	}
}
add_action( 'admin_enqueue_scripts', 'jt_slider_admin_enqueue_media' );

/**
 * Handle POST form actions (Save Settings, Save/Add Slide, Explicit Duplicate, Delete).
 */
function jt_handle_slider_admin_post() {
	if ( empty( $_POST['jt_slider_action'] ) ) {
		return '';
	}
	if ( ! jt_user_can_manage_store() ) {
		return '<div class="notice notice-error"><p>Permission denied.</p></div>';
	}
	if ( ! check_admin_referer( 'jt_slider_manager_action', 'jt_slider_nonce' ) ) {
		return '<div class="notice notice-error"><p>Invalid security token.</p></div>';
	}

	$act = sanitize_key( (string) $_POST['jt_slider_action'] );

	if ( 'save_settings' === $act ) {
		$settings = array(
			'mode'         => sanitize_key( (string) ( $_POST['mode'] ?? 'mixed' ) ),
			'autoplay'     => ! empty( $_POST['autoplay'] ),
			'interval'     => max( 2500, min( 20000, (int) ( $_POST['interval'] ?? 6000 ) ) ),
			'pauseOnHover' => ! empty( $_POST['pauseOnHover'] ),
			'showArrows'   => ! empty( $_POST['showArrows'] ),
			'showDots'     => ! empty( $_POST['showDots'] ),
		);
		update_option( 'jt_slider_settings', $settings );
		return '<div class="notice notice-success is-dismissible"><p>Slider settings saved.</p></div>';
	}

	if ( 'save_slide' === $act ) {
		$slide_id = absint( $_POST['slide_id'] ?? 0 );
		$payload  = wp_unslash( $_POST );
		$payload['active'] = ! empty( $_POST['active'] );
		$res = jt_save_hero_slide_post( $payload, $slide_id );
		if ( is_wp_error( $res ) ) {
			return '<div class="notice notice-error"><p>' . esc_html( $res->get_error_message() ) . '</p></div>';
		}
		return '<div class="notice notice-success is-dismissible"><p>Slide saved and published cleanly.</p></div>';
	}

	if ( 'duplicate_slide' === $act ) {
		$src_id = absint( $_POST['slide_id'] ?? 0 );
		$post   = $src_id ? get_post( $src_id ) : null;
		if ( $post && 'jt_hero_slide' === $post->post_type ) {
			$norm            = jt_normalize_hero_slide( $post );
			$norm['heading'] = $norm['heading'] . ' (Copy)';
			$norm['order']   = (int) $norm['order'] + 1;
			jt_save_hero_slide_post( $norm, 0 );
			return '<div class="notice notice-success is-dismissible"><p>Slide duplicated on request.</p></div>';
		}
	}

	if ( 'delete_slide' === $act ) {
		$del_id = absint( $_POST['slide_id'] ?? 0 );
		if ( $del_id && 'jt_hero_slide' === get_post_type( $del_id ) ) {
			wp_delete_post( $del_id, true );
			return '<div class="notice notice-success is-dismissible"><p>Slide deleted.</p></div>';
		}
	}

	return '';
}

/**
 * Render JT Collections -> Slider Manager UI cleanly.
 */
function jt_render_slider_manager_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notice      = jt_handle_slider_admin_post();
	$settings    = jt_get_slider_settings();
	$slides      = jt_get_hero_slides( array( 'only_active' => false ) );
	$edit_id     = isset( $_GET['edit_slide'] ) ? absint( $_GET['edit_slide'] ) : 0;
	$edit_slide  = null;
	if ( $edit_id ) {
		foreach ( $slides as $s ) {
			if ( (int) $s['id'] === $edit_id ) {
				$edit_slide = $s;
				break;
			}
		}
	}
	$form_vals = $edit_slide ? $edit_slide : array(
		'id'             => 0,
		'mediaType'      => 'image',
		'desktopImage'   => '',
		'mobileImage'    => '',
		'mp4Url'         => '',
		'webmUrl'        => '',
		'posterUrl'      => '',
		'eyebrow'        => 'JT Collections — Unstitched Luxury',
		'heading'        => '',
		'subheading'     => '',
		'description'    => '',
		'primaryLabel'   => 'Shop Winter Collection',
		'primaryUrl'     => home_url( '/shop/' ),
		'secondaryLabel' => 'WhatsApp +92 334 8829157',
		'secondaryUrl'   => 'https://wa.me/923348829157',
		'bgColor'        => '#071F35',
		'overlayColor'   => 'rgba(7, 31, 53, 0.5)',
		'textAlign'      => 'left',
		'focalPosition'  => 'center top',
		'order'          => count( $slides ) + 1,
		'active'         => true,
		'startDate'      => '',
		'endDate'        => '',
	);
	$ajax_nonce = wp_create_nonce( 'jt_admin_media_nonce' );
	?>
	<div class="wrap">
		<h1>JT Collections &mdash; Homepage Slider Manager</h1>
		<p>Manage the existing homepage hero slider without creating duplicate sections. Supports <strong>Image slides</strong>, <strong>Muted Autoplay MP4/WebM Video slides</strong>, or a <strong>Mixed slider</strong> exposed automatically via <code>/wp-json/jt/v1/slider</code>.</p>
		<?php echo $notice; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

		<!-- Global Slider Mode & Playback Settings -->
		<div style="background:#fff;border:1px solid #d1d5db;border-radius:10px;padding:18px;margin-bottom:22px;">
			<h2 style="margin-top:0;">Global Slider Mode &amp; Playback</h2>
			<form method="post">
				<?php wp_nonce_field( 'jt_slider_manager_action', 'jt_slider_nonce' ); ?>
				<input type="hidden" name="jt_slider_action" value="save_settings" />
				<div style="display:flex;gap:18px;flex-wrap:wrap;align-items:center;">
					<label><strong>Slider Type:</strong>
						<select name="mode">
							<option value="mixed" <?php selected( $settings['mode'], 'mixed' ); ?>>Mixed (Images &amp; Videos)</option>
							<option value="image" <?php selected( $settings['mode'], 'image' ); ?>>Image Slider Only</option>
							<option value="video" <?php selected( $settings['mode'], 'video' ); ?>>Video Slider Only</option>
						</select>
					</label>
					<label><strong>Interval (ms):</strong>
						<input type="number" min="2500" max="20000" step="500" name="interval" value="<?php echo esc_attr( (string) $settings['interval'] ); ?>" style="width:95px;" />
					</label>
					<label><input type="checkbox" name="autoplay" value="1" <?php checked( $settings['autoplay'] ); ?> /> Autoplay Slides</label>
					<label><input type="checkbox" name="pauseOnHover" value="1" <?php checked( $settings['pauseOnHover'] ); ?> /> Pause on Hover</label>
					<label><input type="checkbox" name="showArrows" value="1" <?php checked( $settings['showArrows'] ); ?> /> Show Arrows</label>
					<label><input type="checkbox" name="showDots" value="1" <?php checked( $settings['showDots'] ); ?> /> Show Pagination Dots</label>
					<button type="submit" class="button button-primary">Save Settings</button>
				</div>
			</form>
		</div>

		<!-- Add / Edit Slide + Live Preview Grid -->
		<div style="display:grid;grid-template-columns:minmax(360px,1.25fr) minmax(300px,0.85fr);gap:22px;margin-bottom:28px;align-items:start;">
			<div style="background:#fff;border:1px solid #d1d5db;border-radius:10px;padding:20px;">
				<h2 style="margin-top:0;">
					<?php echo $edit_slide ? esc_html__( 'Edit Slide #', 'jt-collections' ) . esc_html( (string) $edit_slide['id'] ) : esc_html__( 'Add New Hero Slide', 'jt-collections' ); ?>
					<?php if ( $edit_slide ) : ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=jt-slider-manager' ) ); ?>" class="button button-small" style="margin-left:10px;">+ New Slide</a>
					<?php endif; ?>
				</h2>

				<form method="post" id="jt-slide-editor-form">
					<?php wp_nonce_field( 'jt_slider_manager_action', 'jt_slider_nonce' ); ?>
					<input type="hidden" name="jt_slider_action" value="save_slide" />
					<input type="hidden" name="slide_id" value="<?php echo esc_attr( (string) $form_vals['id'] ); ?>" />

					<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;margin-bottom:14px;">
						<label><strong>Media Type</strong><br />
							<select name="mediaType" id="jt_s_mediaType" style="width:100%;">
								<option value="image" <?php selected( $form_vals['mediaType'], 'image' ); ?>>Image Banner Slide</option>
								<option value="video" <?php selected( $form_vals['mediaType'], 'video' ); ?>>Muted Video Banner Slide</option>
							</select>
						</label>
						<label><strong>Slide Order</strong><br />
							<input type="number" name="order" min="0" value="<?php echo esc_attr( (string) $form_vals['order'] ); ?>" style="width:100%;" />
						</label>
						<label><strong>Text Alignment</strong><br />
							<select name="textAlign" id="jt_s_textAlign" style="width:100%;">
								<option value="left" <?php selected( $form_vals['textAlign'], 'left' ); ?>>Left Aligned</option>
								<option value="center" <?php selected( $form_vals['textAlign'], 'center' ); ?>>Center Aligned</option>
								<option value="right" <?php selected( $form_vals['textAlign'], 'right' ); ?>>Right Aligned</option>
							</select>
						</label>
						<label><strong>Focal Position</strong><br />
							<select name="focalPosition" id="jt_s_focalPosition" style="width:100%;">
								<option value="center top" <?php selected( $form_vals['focalPosition'], 'center top' ); ?>>Center Top</option>
								<option value="center center" <?php selected( $form_vals['focalPosition'], 'center center' ); ?>>Center Center</option>
								<option value="top center" <?php selected( $form_vals['focalPosition'], 'top center' ); ?>>Top Center</option>
								<option value="bottom center" <?php selected( $form_vals['focalPosition'], 'bottom center' ); ?>>Bottom Center</option>
							</select>
						</label>
					</div>

					<table class="form-table" style="margin-top:0;"><tbody>
						<tr>
							<th><label for="jt_s_eyebrow">Promo Label (Eyebrow)</label></th>
							<td><input type="text" id="jt_s_eyebrow" name="eyebrow" class="regular-text jt-live-field" value="<?php echo esc_attr( $form_vals['eyebrow'] ); ?>" style="width:100%;" /></td>
						</tr>
						<tr>
							<th><label for="jt_s_heading">Heading *</label></th>
							<td><input type="text" id="jt_s_heading" name="heading" class="regular-text jt-live-field" value="<?php echo esc_attr( $form_vals['heading'] ); ?>" required style="width:100%;" /></td>
						</tr>
						<tr>
							<th><label for="jt_s_subheading">Subheading</label></th>
							<td><input type="text" id="jt_s_subheading" name="subheading" class="regular-text jt-live-field" value="<?php echo esc_attr( $form_vals['subheading'] ); ?>" style="width:100%;" /></td>
						</tr>
						<tr>
							<th><label for="jt_s_description">Description</label></th>
							<td><textarea id="jt_s_description" name="description" rows="2" class="large-text jt-live-field"><?php echo esc_textarea( $form_vals['description'] ); ?></textarea></td>
						</tr>

						<!-- Desktop & Mobile Images -->
						<tr>
							<th>Desktop Image URL</th>
							<td>
								<div style="display:flex;gap:6px;flex-wrap:wrap;">
									<input type="url" id="jt_s_desktopImage" name="desktopImage" class="regular-text jt-live-field" value="<?php echo esc_attr( $form_vals['desktopImage'] ); ?>" style="flex:1;" placeholder="https://..." />
									<button type="button" class="button jt-media-pick-btn" data-target="#jt_s_desktopImage" data-kind="image">Media Library</button>
									<button type="button" class="button jt-direct-up-btn" data-target="#jt_s_desktopImage" data-kind="image">Upload Computer</button>
								</div>
							</td>
						</tr>
						<tr>
							<th>Mobile Image URL (Optional)</th>
							<td>
								<div style="display:flex;gap:6px;flex-wrap:wrap;">
									<input type="url" id="jt_s_mobileImage" name="mobileImage" class="regular-text" value="<?php echo esc_attr( $form_vals['mobileImage'] ); ?>" style="flex:1;" placeholder="Defaults to Desktop image" />
									<button type="button" class="button jt-media-pick-btn" data-target="#jt_s_mobileImage" data-kind="image">Media Library</button>
									<button type="button" class="button jt-direct-up-btn" data-target="#jt_s_mobileImage" data-kind="image">Upload Computer</button>
								</div>
							</td>
						</tr>

						<!-- Video Media Fields -->
						<tr>
							<th>MP4 Video URL</th>
							<td>
								<div style="display:flex;gap:6px;flex-wrap:wrap;">
									<input type="url" id="jt_s_mp4Url" name="mp4Url" class="regular-text jt-live-field" value="<?php echo esc_attr( $form_vals['mp4Url'] ); ?>" style="flex:1;" placeholder="https://.../banner.mp4" />
									<button type="button" class="button jt-media-pick-btn" data-target="#jt_s_mp4Url" data-kind="video">Media Library</button>
									<button type="button" class="button button-primary jt-direct-up-btn" data-target="#jt_s_mp4Url" data-kind="video">Upload MP4</button>
								</div>
							</td>
						</tr>
						<tr>
							<th>WebM Video URL (Optional)</th>
							<td>
								<div style="display:flex;gap:6px;flex-wrap:wrap;">
									<input type="url" id="jt_s_webmUrl" name="webmUrl" class="regular-text" value="<?php echo esc_attr( $form_vals['webmUrl'] ); ?>" style="flex:1;" placeholder="https://.../banner.webm" />
									<button type="button" class="button jt-media-pick-btn" data-target="#jt_s_webmUrl" data-kind="video">Media Library</button>
									<button type="button" class="button jt-direct-up-btn" data-target="#jt_s_webmUrl" data-kind="video">Upload WebM</button>
								</div>
							</td>
						</tr>
						<tr>
							<th>Video Poster / Fallback Image</th>
							<td>
								<div style="display:flex;gap:6px;flex-wrap:wrap;">
									<input type="url" id="jt_s_posterUrl" name="posterUrl" class="regular-text jt-live-field" value="<?php echo esc_attr( $form_vals['posterUrl'] ); ?>" style="flex:1;" placeholder="Displayed while video loads or if autoplay paused" />
									<button type="button" class="button jt-media-pick-btn" data-target="#jt_s_posterUrl" data-kind="image">Pick Poster</button>
									<button type="button" class="button jt-direct-up-btn" data-target="#jt_s_posterUrl" data-kind="image">Upload Poster</button>
								</div>
							</td>
						</tr>

						<!-- CTAs & Colors & Scheduling -->
						<tr>
							<th>Primary CTA Button</th>
							<td>
								<div style="display:grid;grid-template-columns:1fr 1.2fr;gap:8px;">
									<input type="text" id="jt_s_primaryLabel" name="primaryLabel" class="jt-live-field" value="<?php echo esc_attr( $form_vals['primaryLabel'] ); ?>" placeholder="Button Label" />
									<input type="url" name="primaryUrl" value="<?php echo esc_attr( $form_vals['primaryUrl'] ); ?>" placeholder="https://..." />
								</div>
							</td>
						</tr>
						<tr>
							<th>Secondary CTA Button</th>
							<td>
								<div style="display:grid;grid-template-columns:1fr 1.2fr;gap:8px;">
									<input type="text" id="jt_s_secondaryLabel" name="secondaryLabel" class="jt-live-field" value="<?php echo esc_attr( $form_vals['secondaryLabel'] ); ?>" placeholder="Optional Secondary Label" />
									<input type="url" name="secondaryUrl" value="<?php echo esc_attr( $form_vals['secondaryUrl'] ); ?>" placeholder="https://..." />
								</div>
							</td>
						</tr>
						<tr>
							<th>Colors &amp; Scheduling</th>
							<td>
								<div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:8px;">
									<label style="font-size:11px;">Bg Hex<input type="text" id="jt_s_bgColor" name="bgColor" class="jt-live-field" value="<?php echo esc_attr( $form_vals['bgColor'] ); ?>" style="width:100%;" /></label>
									<label style="font-size:11px;">Overlay RGBA<input type="text" id="jt_s_overlayColor" name="overlayColor" class="jt-live-field" value="<?php echo esc_attr( $form_vals['overlayColor'] ); ?>" style="width:100%;" /></label>
									<label style="font-size:11px;">Start Date<input type="date" name="startDate" value="<?php echo esc_attr( $form_vals['startDate'] ); ?>" style="width:100%;" /></label>
									<label style="font-size:11px;">End Date<input type="date" name="endDate" value="<?php echo esc_attr( $form_vals['endDate'] ); ?>" style="width:100%;" /></label>
								</div>
							</td>
						</tr>
						<tr>
							<th>Status</th>
							<td>
								<label><input type="checkbox" name="active" value="1" <?php checked( ! empty( $form_vals['active'] ) ); ?> /> Slide Enabled (Published on Homepage)</label>
							</td>
						</tr>
					</tbody></table>

					<p style="margin-bottom:0;">
						<button type="submit" class="button button-primary button-large">
							<?php echo $edit_slide ? esc_html__( 'Update Slide', 'jt-collections' ) : esc_html__( 'Publish New Slide', 'jt-collections' ); ?>
						</button>
						<input type="file" id="jt_slider_hidden_file" style="display:none;" />
						<span id="jt_slider_up_status" style="margin-left:10px;font-weight:600;"></span>
					</p>
				</form>
			</div>

			<!-- Live Slide Preview Card before Publishing -->
			<div style="background:#fff;border:1px solid #d1d5db;border-radius:10px;padding:18px;position:sticky;top:36px;">
				<h3 style="margin-top:0;">Live Slide Preview</h3>
				<div id="jt_live_preview_box" style="background:<?php echo esc_attr( $form_vals['bgColor'] ); ?>;color:#fff;border-radius:12px;overflow:hidden;padding:22px;border:1px solid rgba(201,154,69,0.4);">
					<span id="jt_pv_eyebrow" style="display:block;font-size:10px;letter-spacing:0.2em;text-transform:uppercase;color:#C99A45;font-weight:700;margin-bottom:6px;"><?php echo esc_html( $form_vals['eyebrow'] ); ?></span>
					<h3 id="jt_pv_heading" style="color:#fff;font-size:24px;margin:0 0 8px;font-family:Georgia,serif;"><?php echo esc_html( $form_vals['heading'] ? $form_vals['heading'] : 'Your Headline Preview' ); ?></h3>
					<p id="jt_pv_desc" style="color:#cbd5e1;font-size:12.5px;margin:0 0 14px;"><?php echo esc_html( $form_vals['description'] ? $form_vals['description'] : 'Slide description appears here.' ); ?></p>
					<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
						<span id="jt_pv_btn1" style="background:#C99A45;color:#fff;padding:7px 14px;border-radius:6px;font-size:11.5px;font-weight:700;"><?php echo esc_html( $form_vals['primaryLabel'] ); ?></span>
						<span id="jt_pv_btn2" style="background:rgba(255,255,255,0.12);border:1px solid #C99A45;color:#fff;padding:7px 12px;border-radius:6px;font-size:11.5px;"><?php echo esc_html( $form_vals['secondaryLabel'] ); ?></span>
					</div>
					<div style="border-radius:10px;overflow:hidden;border:1px solid rgba(201,154,69,0.45);background:#041526;aspect-ratio:16/10;display:flex;align-items:center;justify-content:center;">
						<img id="jt_pv_img" src="<?php echo esc_url( $form_vals['desktopImage'] ?: ( JT_THEME_URI . '/assets/images/products/jt-hero-exclusive-collection.jpg' ) ); ?>" style="width:100%;height:100%;object-fit:cover;<?php echo 'video' === $form_vals['mediaType'] ? 'display:none;' : ''; ?>" />
						<video id="jt_pv_vid" src="<?php echo esc_url( $form_vals['mp4Url'] ); ?>" poster="<?php echo esc_url( $form_vals['posterUrl'] ); ?>" muted autoplay loop playsinline style="width:100%;height:100%;object-fit:cover;<?php echo 'video' === $form_vals['mediaType'] ? '' : 'display:none;'; ?>"></video>
					</div>
				</div>
			</div>
		</div>

		<!-- Existing Slides Inventory -->
		<h2>Configured Hero Slides (<?php echo esc_html( (string) count( $slides ) ); ?>)</h2>
		<table class="widefat fixed striped">
			<thead>
				<tr>
					<th style="width:60px;">Order</th>
					<th style="width:130px;">Media</th>
					<th>Heading &amp; Buttons</th>
					<th style="width:90px;">Type</th>
					<th style="width:110px;">Status</th>
					<th style="width:240px;">Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $slides as $s ) : ?>
					<tr>
						<td><strong>#<?php echo esc_html( (string) $s['order'] ); ?></strong></td>
						<td>
							<?php if ( 'video' === $s['mediaType'] && ! empty( $s['mp4Url'] ) ) : ?>
								<video src="<?php echo esc_url( $s['mp4Url'] ); ?>" poster="<?php echo esc_url( $s['posterUrl'] ); ?>" muted playsinline style="width:105px;height:66px;object-fit:cover;border-radius:6px;background:#071F35;"></video>
							<?php else : ?>
								<img src="<?php echo esc_url( $s['desktopImage'] ?: $s['posterUrl'] ); ?>" style="width:105px;height:66px;object-fit:cover;border-radius:6px;border:1px solid #d1d5db;" />
							<?php endif; ?>
						</td>
						<td>
							<small style="color:#b28331;font-weight:700;"><?php echo esc_html( $s['eyebrow'] ); ?></small><br />
							<strong><?php echo esc_html( $s['heading'] ); ?></strong><br />
							<small style="color:#475569;">CTA: <?php echo esc_html( $s['primaryLabel'] ); ?></small>
						</td>
						<td><code><?php echo esc_html( strtoupper( $s['mediaType'] ) ); ?></code></td>
						<td>
							<?php if ( $s['active'] ) : ?>
								<span style="color:#047857;font-weight:700;">Active</span>
							<?php else : ?>
								<span style="color:#b91c1c;font-weight:700;">Disabled</span>
							<?php endif; ?>
						</td>
						<td>
							<?php if ( is_numeric( $s['id'] ) ) : ?>
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=jt-slider-manager&edit_slide=' . (int) $s['id'] ) ); ?>" class="button button-small button-primary">Edit</a>
								<form method="post" style="display:inline;">
									<?php wp_nonce_field( 'jt_slider_manager_action', 'jt_slider_nonce' ); ?>
									<input type="hidden" name="jt_slider_action" value="duplicate_slide" />
									<input type="hidden" name="slide_id" value="<?php echo esc_attr( (string) $s['id'] ); ?>" />
									<button type="submit" class="button button-small">Duplicate</button>
								</form>
								<form method="post" style="display:inline;" onsubmit="return confirm('Delete this hero slide?');">
									<?php wp_nonce_field( 'jt_slider_manager_action', 'jt_slider_nonce' ); ?>
									<input type="hidden" name="jt_slider_action" value="delete_slide" />
									<input type="hidden" name="slide_id" value="<?php echo esc_attr( (string) $s['id'] ); ?>" />
									<button type="submit" class="button button-small" style="color:#b91c1c;">Delete</button>
								</form>
							<?php else : ?>
								<em>Default Blueprint</em>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>

	<script>
	(function($){
		var ajaxUrl = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
		var nonce = <?php echo wp_json_encode( $ajax_nonce ); ?>;
		var activeTarget = null;
		var activeKind = 'any';

		function refreshPreview(){
			var isVid = $('#jt_s_mediaType').val() === 'video';
			$('#jt_pv_eyebrow').text($('#jt_s_eyebrow').val());
			$('#jt_pv_heading').text($('#jt_s_heading').val() || 'Your Headline Preview');
			$('#jt_pv_desc').text($('#jt_s_description').val() || 'Slide description appears here.');
			$('#jt_pv_btn1').text($('#jt_s_primaryLabel').val() || 'Shop Now');
			$('#jt_pv_btn2').text($('#jt_s_secondaryLabel').val()).toggle(!!$('#jt_s_secondaryLabel').val());
			$('#jt_live_preview_box').css({
				background: $('#jt_s_bgColor').val() || '#071F35',
				textAlign: $('#jt_s_textAlign').val() || 'left'
			});
			var imgUrl = $('#jt_s_desktopImage').val() || $('#jt_s_posterUrl').val();
			if (imgUrl) $('#jt_pv_img').attr('src', imgUrl);
			var mp4 = $('#jt_s_mp4Url').val();
			if (mp4) {
				$('#jt_pv_vid').attr('src', mp4).attr('poster', $('#jt_s_posterUrl').val() || '');
			}
			$('#jt_pv_img').toggle(!isVid);
			$('#jt_pv_vid').toggle(isVid);
		}
		$('.jt-live-field, #jt_s_mediaType, #jt_s_textAlign').on('input change', refreshPreview);

		$(document).on('click', '.jt-media-pick-btn', function(e){
			e.preventDefault();
			var target = $(this).data('target');
			var kind = $(this).data('kind') || 'image';
			var frame = wp.media({
				title: 'Select ' + kind,
				button: { text: 'Use Media' },
				multiple: false,
				library: { type: kind }
			});
			frame.on('select', function(){
				var att = frame.state().get('selection').first().toJSON();
				$(target).val(att.url).trigger('change');
			});
			frame.open();
		});

		$(document).on('click', '.jt-direct-up-btn', function(e){
			e.preventDefault();
			activeTarget = $(this).data('target');
			activeKind = $(this).data('kind') || 'any';
			$('#jt_slider_hidden_file').attr('accept', activeKind === 'video' ? 'video/mp4,video/webm,video/quicktime' : 'image/*').trigger('click');
		});

		$('#jt_slider_hidden_file').on('change', function(){
			var input = this;
			if (!input.files || !input.files[0] || !activeTarget) return;
			var fd = new FormData();
			fd.append('action', 'jt_upload_media_asset');
			fd.append('nonce', nonce);
			fd.append('media_kind', activeKind);
			fd.append('media_file', input.files[0]);
			$('#jt_slider_up_status').css('color', '#071F35').text('Uploading...');
			$.ajax({ url: ajaxUrl, type: 'POST', data: fd, processData: false, contentType: false })
			.done(function(res){
				if (res && res.success && res.data && res.data.url) {
					$(activeTarget).val(res.data.url).trigger('change');
					$('#jt_slider_up_status').css('color', '#047857').text('Uploaded!');
				} else {
					$('#jt_slider_up_status').css('color', '#dc2626').text((res && res.data && res.data.message) || 'Upload failed');
				}
			}).fail(function(){
				$('#jt_slider_up_status').css('color', '#dc2626').text('Upload error');
			}).always(function(){
				$(input).val('');
			});
		});
	})(jQuery);
	</script>
	<?php
}
