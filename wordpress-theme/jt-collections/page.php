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
						<?php
						$c_phone  = get_theme_mod( 'jt_contact_phone', '+92 334 8829157' );
						$c_digits = preg_replace( '/\D+/', '', $c_phone );
						$c_email  = get_theme_mod( 'jt_contact_email', 'tayyabjavaid71@gmail.com' );
						?>
						<div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:16px;">
							<a href="<?php echo esc_url( 'https://wa.me/' . ( $c_digits ? $c_digits : '923348829157' ) ); ?>" target="_blank" rel="noreferrer" class="jt-btn jt-btn-gold">
								Chat / Order on WhatsApp (<?php echo esc_html( $c_phone ); ?>)
							</a>
							<a href="<?php echo esc_url( 'mailto:' . $c_email ); ?>" class="jt-btn jt-btn-outline">
								Email: <?php echo esc_html( $c_email ); ?>
							</a>
						</div>
						<form class="jt-contact-form" id="jt-contact-form">
							<div class="jt-form-row">
								<label>Full Name<input type="text" required placeholder="Ayesha Khan" /></label>
								<label>WhatsApp / Phone<input type="tel" required placeholder="+92 334 8829157" /></label>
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
