<?php
/**
 * Standard Page Template (Cart, Checkout, Contact, Pages)
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$slug = get_post_field( 'post_name', get_post() );
	?>
	<section class="jt-page-hero jt-has-corners">
		<?php echo jt_botanical_corner_svg( 'top-left', false ); ?>
		<?php echo jt_botanical_corner_svg( 'top-right', false ); ?>
		<div class="jt-container jt-rel-z" style="text-align:center;">
			<nav class="jt-breadcrumb" style="justify-content:center;" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span>/</span>
				<span><?php the_title(); ?></span>
			</nav>
			<h1 class="jt-page-title"><?php the_title(); ?></h1>
		</div>
	</section>

	<section class="jt-section" style="padding:46px 0;">
		<div class="jt-container">
			<?php if ( 'cart' === $slug && ! class_exists( 'WooCommerce' ) ) : ?>
				<div id="jt-local-cart-root" class="jt-wc-fallback-box"></div>
			<?php elseif ( 'checkout' === $slug && ! class_exists( 'WooCommerce' ) ) : ?>
				<div id="jt-local-checkout-root" class="jt-wc-fallback-box"></div>
			<?php elseif ( in_array( $slug, array( 'contact', 'contact-us' ), true ) ) : ?>
				<?php get_template_part( 'page-templates/partials-contact-section' ); ?>
			<?php else : ?>
				<div class="jt-prose-card <?php echo in_array( $slug, array( 'cart', 'checkout', 'my-account' ), true ) ? 'jt-prose-wide' : ''; ?>" style="margin:0 auto;">
					<?php the_content(); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
