<?php
/**
 * Shared Security, Capability, Sanitization & Secure Media Upload Helpers
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Capability helper for store/theme managers (Admin or WooCommerce Shop Manager).
 */
function jt_user_can_manage_store() {
	return current_user_can( 'manage_options' ) || current_user_can( 'manage_woocommerce' ) || current_user_can( 'edit_products' );
}

/**
 * Verify AJAX request nonce & capability, returning JSON error cleanly on failure.
 */
function jt_verify_ajax_request( $action, $nonce_key = 'nonce', $allow_shop_manager = true ) {
	$cap_ok = $allow_shop_manager ? jt_user_can_manage_store() : current_user_can( 'manage_options' );
	if ( ! $cap_ok ) {
		wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'jt-collections' ) ), 403 );
	}
	if ( ! check_ajax_referer( $action, $nonce_key, false ) ) {
		wp_send_json_error( array( 'message' => __( 'Security check failed. Please refresh and try again.', 'jt-collections' ) ), 403 );
	}
}

/**
 * Sanitize CSS hex or rgba color safely.
 */
function jt_sanitize_color_value( $value ) {
	$raw = trim( sanitize_text_field( (string) $value ) );
	if ( '' === $raw ) {
		return '';
	}
	$hex = sanitize_hex_color( $raw );
	if ( $hex ) {
		return $hex;
	}
	if ( preg_match( '/^rgba?\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}(\s*,\s*(0|1|0?\.\d+))?\s*\)$/i', $raw ) ) {
		return $raw;
	}
	return '';
}

/**
 * Whitelist object-position / focal coordinates for responsive banners & videos.
 */
function jt_sanitize_media_position( $pos ) {
	$allowed = array(
		'center center',
		'top center',
		'bottom center',
		'left center',
		'right center',
		'center top',
	);
	$clean   = trim( strtolower( sanitize_text_field( (string) $pos ) ) );
	return in_array( $clean, $allowed, true ) ? $clean : 'center center';
}

/**
 * Whitelist text alignment values.
 */
function jt_sanitize_text_align( $align ) {
	$clean = sanitize_key( (string) $align );
	return in_array( $clean, array( 'left', 'center', 'right' ), true ) ? $clean : 'left';
}

/**
 * Handle image/video uploads safely via WordPress Media Library.
 *
 * @param string $file_field FormData file input name.
 * @param string $media_kind 'image' | 'video' | 'any'.
 * @param int    $post_id    Optional parent post ID.
 * @return array|WP_Error    { id, url, mime } on success.
 */
function jt_handle_media_upload( $file_field = 'media_file', $media_kind = 'any', $post_id = 0 ) {
	if ( empty( $_FILES[ $file_field ] ) || ! empty( $_FILES[ $file_field ]['error'] ) ) {
		return new WP_Error( 'upload_missing', __( 'Please choose a valid file to upload.', 'jt-collections' ) );
	}

	$file     = $_FILES[ $file_field ];
	$filename = sanitize_file_name( (string) ( $file['name'] ?? '' ) );
	$check    = wp_check_filetype( $filename );
	$ext      = strtolower( (string) ( $check['ext'] ?? '' ) );

	$image_exts = array( 'jpg', 'jpeg', 'png', 'webp', 'gif', 'avif' );
	$video_exts = array( 'mp4', 'webm', 'mov', 'm4v' );

	$allowed_exts = 'image' === $media_kind ? $image_exts : ( 'video' === $media_kind ? $video_exts : array_merge( $image_exts, $video_exts ) );
	if ( ! $ext || ! in_array( $ext, $allowed_exts, true ) ) {
		return new WP_Error( 'invalid_type', __( 'Unsupported file format. Upload JPG, PNG, WebP, MP4, or WebM.', 'jt-collections' ) );
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$attachment_id = media_handle_upload( $file_field, absint( $post_id ) );
	if ( is_wp_error( $attachment_id ) ) {
		return $attachment_id;
	}

	return array(
		'id'   => (int) $attachment_id,
		'url'  => (string) wp_get_attachment_url( $attachment_id ),
		'mime' => (string) get_post_mime_type( $attachment_id ),
	);
}

/**
 * Shared AJAX Endpoint: Upload Image or MP4/WebM Video from Computer into WP Media Library.
 */
function jt_ajax_upload_media_asset() {
	jt_verify_ajax_request( 'jt_admin_media_nonce', 'nonce', true );
	$kind    = sanitize_key( (string) ( $_POST['media_kind'] ?? 'any' ) );
	$post_id = absint( $_POST['post_id'] ?? 0 );
	$res     = jt_handle_media_upload( 'media_file', $kind, $post_id );
	if ( is_wp_error( $res ) ) {
		wp_send_json_error( array( 'message' => $res->get_error_message() ), 400 );
	}
	wp_send_json_success( $res );
}
add_action( 'wp_ajax_jt_upload_media_asset', 'jt_ajax_upload_media_asset' );
