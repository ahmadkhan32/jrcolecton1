<?php
/**
 * JT Collections Theme Functions and Definitions
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JT_THEME_VERSION', '2.9.1' );
define( 'JT_THEME_DIR', get_template_directory() );
define( 'JT_THEME_URI', get_template_directory_uri() );

require_once JT_THEME_DIR . '/inc/security.php';
require_once JT_THEME_DIR . '/inc/class-jt-nav-walker.php';
require_once JT_THEME_DIR . '/inc/theme-setup.php';
require_once JT_THEME_DIR . '/inc/image-settings.php';
require_once JT_THEME_DIR . '/inc/woocommerce.php';
require_once JT_THEME_DIR . '/inc/product-video.php';
require_once JT_THEME_DIR . '/inc/slider-post-type.php';
require_once JT_THEME_DIR . '/inc/slider-rest-api.php';
require_once JT_THEME_DIR . '/inc/page-media-fields.php';
require_once JT_THEME_DIR . '/inc/admin-catalog-manager.php';
require_once JT_THEME_DIR . '/inc/slider-admin.php';
require_once JT_THEME_DIR . '/inc/wc-importer.php';
require_once JT_THEME_DIR . '/inc/custom-post-types.php';
require_once JT_THEME_DIR . '/inc/demo-setup.php';
require_once JT_THEME_DIR . '/inc/enqueue.php';
require_once JT_THEME_DIR . '/inc/rest-api.php';
