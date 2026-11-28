<?php
/**
 * Standard Page Template & Dedicated Route Handler
 *
 * Cleanly renders About Us, Contact Us, Our Story, New Arrivals, Best Sellers,
 * Cart, Checkout, My Account, and Legal/Support policy pages.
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
	<section class="jt-page-hero">
		<div class="jt-container">
			<nav class="jt-breadcrumb" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span>/</span>
				<span><?php the_title(); ?></span>
			</nav>
			<h1 class="jt-page-title"><?php the_title(); ?></h1>
		</div>
	</section>

	<section class="jt-section">
		<div class="jt-container">
			<?php if ( in_array( $slug, array( 'new-arrivals', 'best-sellers' ), true ) ) : ?>
				<?php
				$filter_key = ( 'new-arrivals' === $slug ) ? 'new' : 'bestseller';
				$items      = jt_get_catalog_products( array( 'filter' => $filter_key, 'limit' => 12 ) );
				?>
				<div class="jt-grid-4">
					<?php
					foreach ( $items as $item ) {
						get_template_part( 'template-parts/product-card', null, array( 'product' => $item ) );
					}
					?>
				</div>
			<?php elseif ( 'cart' === $slug && ! class_exists( 'WooCommerce' ) ) : ?>
				<div id="jt-local-cart-root" class="jt-wc-fallback-box"></div>
			<?php elseif ( 'checkout' === $slug && ! class_exists( 'WooCommerce' ) ) : ?>
				<div id="jt-local-checkout-root" class="jt-wc-fallback-box"></div>
			<?php else : ?>
				<div class="jt-prose-card">
					<?php the_content(); ?>
					<?php if ( 'contact-us' === $slug ) : ?>
						<form class="jt-contact-form" id="jt-contact-form">
							<div class="jt-form-row">
								<label>Full Name<input type="text" required placeholder="Ayesha Khan" /></label>
								<label>Email Address<input type="email" required placeholder="you@example.com" /></label>
							</div>
							<label>Subject<input type="text" required placeholder="Sizing inquiry or order update" /></label>
							<label>Message<textarea rows="4" required placeholder="How can our concierge help you?"></textarea></label>
							<button type="submit" class="jt-btn jt-btn-primary">Send Message</button>
							<p class="jt-form-status" id="jt-contact-status" hidden>Thank you! Our JT Collections concierge will reply shortly.</p>
						</form>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
