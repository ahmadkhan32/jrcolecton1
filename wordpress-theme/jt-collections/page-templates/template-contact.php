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
?>
<section class="jt-page-hero jt-has-corners">
	<?php echo jt_botanical_corner_svg( 'top-left', false ); ?>
	<?php echo jt_botanical_corner_svg( 'top-right', false ); ?>
	<div class="jt-container jt-rel-z" style="text-align:center;">
		<span class="jt-section-kicker">We Are Here To Help</span>
		<h1 class="jt-page-title">Contact Us</h1>
		<p class="jt-page-subtitle" style="margin:0 auto;">Direct WhatsApp ordering, catalog inquiries, and customer care across Pakistan.</p>
	</div>
</section>

<section class="jt-section">
	<div class="jt-container">
		<?php get_template_part( 'page-templates/partials-contact-section' ); ?>
	</div>
</section>
<?php
get_footer();
