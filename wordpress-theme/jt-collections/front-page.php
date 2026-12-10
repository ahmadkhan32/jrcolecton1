<?php
/**
 * Homepage Template (front-page.php)
 *
 * Hero Banner -> Shop by Fabric -> Featured Collection -> Benefits Band -> Customer Reviews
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
get_template_part( 'template-parts/benefits' );
get_template_part( 'template-parts/testimonials' );

get_footer();
