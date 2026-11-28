<?php
/**
 * Homepage Template (front-page.php)
 *
 * Follows the complete JT Collections Homepage Architecture:
 * Hero -> Shop by Category (Khadar, Lelan, Dhank) -> Featured Products ->
 * New Arrivals -> Best Sellers -> Product Offers -> About JT Collections ->
 * Customer Reviews -> Newsletter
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
get_template_part( 'template-parts/new-arrivals' );
get_template_part( 'template-parts/best-sellers' );
get_template_part( 'template-parts/product-offers' );
get_template_part( 'template-parts/about-section' );
get_template_part( 'template-parts/testimonials' );
get_template_part( 'template-parts/newsletter' );

get_footer();
