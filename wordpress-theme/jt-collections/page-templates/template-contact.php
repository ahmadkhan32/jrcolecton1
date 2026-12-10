<?php
/**
 * Template Name: JT Contact Us
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$page_media   = function_exists( 'jt_get_page_media_config' ) ? jt_get_page_media_config( 'contact' ) : array();
$banner_style = function_exists( 'jt_get_page_banner_style' ) ? jt_get_page_banner_style( $page_media ) : '';
?>
<section class="jt-page-hero jt-has-corners" style="<?php echo esc_attr( $banner_style ); ?>">
	<?php echo jt_botanical_corner_svg( 'top-left', false ); ?>
	<?php echo jt_botanical_corner_svg( 'top-right', false ); ?>
	<div class="jt-container jt-rel-z" style="text-align:center;">
		<span class="jt-section-kicker">We Are Here To Help</span>
		<h1 class="jt-page-title"><?php echo esc_html( ! empty( $page_media['sectionHeading'] ) ? $page_media['sectionHeading'] : 'Contact Us' ); ?></h1>
		<p class="jt-page-subtitle" style="margin:0 auto;"><?php echo esc_html( ! empty( $page_media['description'] ) ? $page_media['description'] : 'Direct WhatsApp ordering, catalog inquiries, and customer care across Pakistan.' ); ?></p>
	</div>
</section>

<section class="jt-section">
	<div class="jt-container">
		<?php get_template_part( 'page-templates/partials-contact-section' ); ?>
	</div>
</section>
<?php
get_footer();
