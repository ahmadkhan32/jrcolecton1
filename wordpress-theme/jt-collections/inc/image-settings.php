<?php
/**
 * WordPress Image Fitting, Dimensions, Alignment & Product Card Spacing Settings
 *
 * Prevents unwanted image cropping and excessive blank frame gaps across all
 * product, category, related, wishlist, and gallery cards. Manageable from
 * JT Collections -> Image Settings AND Appearance -> Customize.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jt_get_image_settings() {
	$defaults = array(
		'productFit'        => 'contain',
		'mobileProductFit'  => 'contain',
		'categoryFit'       => 'contain',
		'galleryFit'        => 'contain',
		'aspectRatio'       => '3 / 4',
		'mobileAspectRatio' => '3 / 4',
		'alignment'         => 'center center',
		'framePadding'      => '0px',
		'cardGap'           => '20px',
	);
	$saved = get_option( 'jt_image_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$merged = wp_parse_args( $saved, $defaults );

	$allowed_fits   = array( 'contain', 'cover' );
	$allowed_ratios = array( '3 / 4', '4 / 5', '7 / 10', '2 / 3', '1 / 1' );
	$allowed_aligns = array( 'center center', 'top center', 'bottom center', 'left center', 'right center' );
	$allowed_pads   = array( '0px', '4px', '8px', '12px' );
	$allowed_gaps   = array( '12px', '16px', '20px', '26px' );

	$merged['productFit']        = in_array( $merged['productFit'], $allowed_fits, true ) ? $merged['productFit'] : 'contain';
	$merged['mobileProductFit']  = in_array( $merged['mobileProductFit'], $allowed_fits, true ) ? $merged['mobileProductFit'] : 'contain';
	$merged['categoryFit']       = in_array( $merged['categoryFit'], $allowed_fits, true ) ? $merged['categoryFit'] : 'contain';
	$merged['galleryFit']        = in_array( $merged['galleryFit'], $allowed_fits, true ) ? $merged['galleryFit'] : 'contain';
	$merged['aspectRatio']       = in_array( $merged['aspectRatio'], $allowed_ratios, true ) ? $merged['aspectRatio'] : '3 / 4';
	$merged['mobileAspectRatio'] = in_array( $merged['mobileAspectRatio'], $allowed_ratios, true ) ? $merged['mobileAspectRatio'] : '3 / 4';
	$merged['alignment']         = in_array( $merged['alignment'], $allowed_aligns, true ) ? $merged['alignment'] : 'center center';
	$merged['framePadding']      = in_array( $merged['framePadding'], $allowed_pads, true ) ? $merged['framePadding'] : '0px';
	$merged['cardGap']           = in_array( $merged['cardGap'], $allowed_gaps, true ) ? $merged['cardGap'] : '20px';

	return $merged;
}

/**
 * Render WP Admin page: JT Collections -> Image Settings.
 */
function jt_render_image_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notice = '';
	if ( ! empty( $_POST['jt_save_image_settings'] ) && check_admin_referer( 'jt_image_settings_action', 'jt_img_nonce' ) ) {
		$raw  = wp_unslash( $_POST['img'] ?? array() );
		$data = array(
			'productFit'        => sanitize_key( (string) ( $raw['productFit'] ?? 'contain' ) ),
			'mobileProductFit'  => sanitize_key( (string) ( $raw['mobileProductFit'] ?? 'contain' ) ),
			'categoryFit'       => sanitize_key( (string) ( $raw['categoryFit'] ?? 'contain' ) ),
			'galleryFit'        => sanitize_key( (string) ( $raw['galleryFit'] ?? 'contain' ) ),
			'aspectRatio'       => sanitize_text_field( (string) ( $raw['aspectRatio'] ?? '3 / 4' ) ),
			'mobileAspectRatio' => sanitize_text_field( (string) ( $raw['mobileAspectRatio'] ?? '3 / 4' ) ),
			'alignment'         => sanitize_text_field( (string) ( $raw['alignment'] ?? 'center center' ) ),
			'framePadding'      => sanitize_text_field( (string) ( $raw['framePadding'] ?? '0px' ) ),
			'cardGap'           => sanitize_text_field( (string) ( $raw['cardGap'] ?? '20px' ) ),
		);
		update_option( 'jt_image_settings', $data );
		$notice = '<div class="notice notice-success is-dismissible"><p>Image framing, aspect ratio &amp; spacing settings saved cleanly and synced with React &amp; WordPress!</p></div>';
	}

	$s = jt_get_image_settings();
	?>
	<div class="wrap">
		<h1>JT Collections &mdash; Product Image Frame &amp; Spacing Settings</h1>
		<p>Control how unstitched suit photographs fit their containers across desktop, tablet, and mobile cards (Shop, Featured, Categories, Wishlist, Related &amp; Product Gallery) without code changes.</p>
		<?php echo $notice; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

		<form method="post" style="background:#fff;border:1px solid #d1d5db;border-radius:10px;padding:22px;max-width:760px;">
			<?php wp_nonce_field( 'jt_image_settings_action', 'jt_img_nonce' ); ?>
			<input type="hidden" name="jt_save_image_settings" value="1" />

			<table class="form-table"><tbody>
				<tr>
					<th>Desktop Product Image Fit</th>
					<td>
						<select name="img[productFit]">
							<option value="contain" <?php selected( $s['productFit'], 'contain' ); ?>>Contain (Recommended — Full suit visible, zero cropping)</option>
							<option value="cover" <?php selected( $s['productFit'], 'cover' ); ?>>Cover (Fill frame edge-to-edge)</option>
						</select>
					</td>
				</tr>
				<tr>
					<th>Mobile Product Image Fit</th>
					<td>
						<select name="img[mobileProductFit]">
							<option value="contain" <?php selected( $s['mobileProductFit'], 'contain' ); ?>>Contain (Full image visible)</option>
							<option value="cover" <?php selected( $s['mobileProductFit'], 'cover' ); ?>>Cover</option>
						</select>
					</td>
				</tr>
				<tr>
					<th>Category Card Image Fit</th>
					<td>
						<select name="img[categoryFit]">
							<option value="contain" <?php selected( $s['categoryFit'], 'contain' ); ?>>Contain (Recommended — Show full embroidery without cutoffs)</option>
							<option value="cover" <?php selected( $s['categoryFit'], 'cover' ); ?>>Cover</option>
						</select>
					</td>
				</tr>
				<tr>
					<th>Single Product Gallery Fit</th>
					<td>
						<select name="img[galleryFit]">
							<option value="contain" <?php selected( $s['galleryFit'], 'contain' ); ?>>Contain (Recommended)</option>
							<option value="cover" <?php selected( $s['galleryFit'], 'cover' ); ?>>Cover</option>
						</select>
					</td>
				</tr>
				<tr>
					<th>Desktop Image Frame Dimensions (Aspect Ratio)</th>
					<td>
						<select name="img[aspectRatio]">
							<option value="3 / 4" <?php selected( $s['aspectRatio'], '3 / 4' ); ?>>3:4 Portrait (Matches 1194x1600 / 1200x1600 exact — zero empty gap)</option>
							<option value="4 / 5" <?php selected( $s['aspectRatio'], '4 / 5' ); ?>>4:5 Compact Portrait</option>
							<option value="7 / 10" <?php selected( $s['aspectRatio'], '7 / 10' ); ?>>7:10 Tall Catalog (466x663 proportion)</option>
							<option value="2 / 3" <?php selected( $s['aspectRatio'], '2 / 3' ); ?>>2:3 Slim Runway</option>
							<option value="1 / 1" <?php selected( $s['aspectRatio'], '1 / 1' ); ?>>1:1 Square</option>
						</select>
					</td>
				</tr>
				<tr>
					<th>Mobile Frame Dimensions (Aspect Ratio)</th>
					<td>
						<select name="img[mobileAspectRatio]">
							<option value="3 / 4" <?php selected( $s['mobileAspectRatio'], '3 / 4' ); ?>>3:4 Portrait</option>
							<option value="4 / 5" <?php selected( $s['mobileAspectRatio'], '4 / 5' ); ?>>4:5 Compact</option>
							<option value="1 / 1" <?php selected( $s['mobileAspectRatio'], '1 / 1' ); ?>>1:1 Square</option>
						</select>
					</td>
				</tr>
				<tr>
					<th>Image Alignment inside Frame</th>
					<td>
						<select name="img[alignment]">
							<option value="center center" <?php selected( $s['alignment'], 'center center' ); ?>>Center Center (Recommended)</option>
							<option value="top center" <?php selected( $s['alignment'], 'top center' ); ?>>Top Center</option>
							<option value="bottom center" <?php selected( $s['alignment'], 'bottom center' ); ?>>Bottom Center</option>
						</select>
					</td>
				</tr>
				<tr>
					<th>Inner Frame Padding (Blank Space Control)</th>
					<td>
						<select name="img[framePadding]">
							<option value="0px" <?php selected( $s['framePadding'], '0px' ); ?>>0px (Recommended — Flush edge fit, no empty bottom gap)</option>
							<option value="4px" <?php selected( $s['framePadding'], '4px' ); ?>>4px Subtle Rim</option>
							<option value="8px" <?php selected( $s['framePadding'], '8px' ); ?>>8px Studio Border</option>
						</select>
					</td>
				</tr>
				<tr>
					<th>Product Card Grid Spacing</th>
					<td>
						<select name="img[cardGap]">
							<option value="16px" <?php selected( $s['cardGap'], '16px' ); ?>>16px Compact</option>
							<option value="20px" <?php selected( $s['cardGap'], '20px' ); ?>>20px Standard</option>
							<option value="26px" <?php selected( $s['cardGap'], '26px' ); ?>>26px Relaxed</option>
						</select>
					</td>
				</tr>
			</tbody></table>

			<p><button type="submit" class="button button-primary button-large">Save Image Settings</button></p>
		</form>
	</div>
	<?php
}

/**
 * Expose /wp-json/jt/v1/image-settings to React frontend cleanly.
 */
function jt_register_image_settings_rest_route() {
	register_rest_route(
		'jt/v1',
		'/image-settings',
		array(
			'methods'             => 'GET',
			'callback'            => function () {
				return rest_ensure_response( jt_get_image_settings() );
			},
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'jt_register_image_settings_rest_route' );

/**
 * Expose same Image Framing controls inside Appearance -> Customize (reading/writing jt_image_settings option directly).
 */
function jt_register_image_customizer( $wp_customize ) {
	$wp_customize->add_section(
		'jt_image_section',
		array(
			'title'    => __( 'JT Collections — Image Framing & Spacing', 'jt-collections' ),
			'priority' => 28,
		)
	);

	$controls = array(
		'productFit'        => array( 'label' => 'Desktop Product Fit', 'default' => 'contain', 'choices' => array( 'contain' => 'Contain (Full Image)', 'cover' => 'Cover' ) ),
		'mobileProductFit'  => array( 'label' => 'Mobile Product Fit', 'default' => 'contain', 'choices' => array( 'contain' => 'Contain (Full Image)', 'cover' => 'Cover' ) ),
		'categoryFit'       => array( 'label' => 'Category Card Image Fit', 'default' => 'contain', 'choices' => array( 'contain' => 'Contain (Full Image)', 'cover' => 'Cover' ) ),
		'aspectRatio'       => array( 'label' => 'Desktop Frame Aspect Ratio', 'default' => '3 / 4', 'choices' => array( '3 / 4' => '3:4 Portrait', '4 / 5' => '4:5 Compact', '7 / 10' => '7:10 Tall (466x663)', '1 / 1' => '1:1 Square' ) ),
		'alignment'         => array( 'label' => 'Image Alignment', 'default' => 'center center', 'choices' => array( 'center center' => 'Center', 'top center' => 'Top', 'bottom center' => 'Bottom' ) ),
		'framePadding'      => array( 'label' => 'Frame Inner Padding', 'default' => '0px', 'choices' => array( '0px' => '0px (Flush)', '4px' => '4px', '8px' => '8px' ) ),
	);

	foreach ( $controls as $key => $cfg ) {
		$setting_id = 'jt_image_settings[' . $key . ']';
		$wp_customize->add_setting(
			$setting_id,
			array(
				'type'              => 'option',
				'default'           => $cfg['default'],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'jt_ctrl_' . $key,
			array(
				'settings' => $setting_id,
				'label'    => __( $cfg['label'], 'jt-collections' ),
				'section'  => 'jt_image_section',
				'type'     => 'select',
				'choices'  => $cfg['choices'],
			)
		);
	}
}
add_action( 'customize_register', 'jt_register_image_customizer' );
