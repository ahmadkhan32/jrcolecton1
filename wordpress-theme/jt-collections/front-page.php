<?php
/**
 * Lightweight Homepage Template (front-page.php)
 *
 * Hero Banner -> Shop by Unstitched Fabric -> Featured Unstitched Suits
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part( 'template-parts/hero' );
get_template_part( 'template-parts/category-section' );
get_template_part( 'template-parts/featured-products' );

get_footer();
