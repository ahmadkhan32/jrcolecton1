<?php
/**
 * Standard Page Template (Cart, Checkout, Contact)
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
			<?php if ( 'cart' === $slug && ! class_exists( 'WooCommerce' ) ) : ?>
				<div id="jt-local-cart-root" class="jt-wc-fallback-box"></div>
			<?php elseif ( 'checkout' === $slug && ! class_exists( 'WooCommerce' ) ) : ?>
				<div id="jt-local-checkout-root" class="jt-wc-fallback-box"></div>
			<?php else : ?>
				<div class="jt-prose-card <?php echo in_array( $slug, array( 'cart', 'checkout' ), true ) ? 'jt-prose-wide' : ''; ?>">
					<?php the_content(); ?>
					<?php if ( in_array( $slug, array( 'contact', 'contact-us' ), true ) ) : ?>
						<p style="margin-top:16px;">
							<a href="https://wa.me/923001234567" target="_blank" rel="noreferrer" class="jt-btn jt-btn-gold">
								Chat / Order on WhatsApp (+92 300 1234567)
							</a>
						</p>
						<form class="jt-contact-form" id="jt-contact-form">
							<div class="jt-form-row">
								<label>Full Name<input type="text" required placeholder="Ayesha Khan" /></label>
								<label>WhatsApp / Phone<input type="tel" required placeholder="+92 300 1234567" /></label>
							</div>
							<label>Design Code / Subject<input type="text" required placeholder="e.g. AP-1512, D-6739" /></label>
							<label>Message<textarea rows="4" required placeholder="Ask about unstitched suits or delivery..."></textarea></label>
							<button type="submit" class="jt-btn jt-btn-primary">Send Message</button>
							<p class="jt-form-status" id="jt-contact-status" hidden>Thank you! Our team will respond shortly.</p>
						</form>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
