<?php
/**
 * What Our Customers Say Testimonials Section
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$testimonials = function_exists( 'jt_get_testimonials' ) ? jt_get_testimonials() : array();
$avatars      = array(
	JT_THEME_URI . '/assets/images/products/ap-1512-dhanak-ivory-blue.jpg',
	JT_THEME_URI . '/assets/images/products/d-6739-khaddar-olive-gold.jpg',
	JT_THEME_URI . '/assets/images/products/my-835-linen-eggplant-floral.jpg',
);
?>
<section class="jt-section jt-section-ivory jt-has-corners" id="testimonials">
	<?php echo jt_botanical_corner_svg( 'top-left', false ); ?>
	<?php echo jt_botanical_corner_svg( 'top-right', false ); ?>

	<div class="jt-container jt-rel-z">
		<div class="jt-ornate-head">
			<span class="jt-section-kicker">Verified Buyer Stories</span>
			<div class="jt-ornate-row">
				<span class="jt-ornate-line"><i>&#10022;</i></span>
				<h2 class="jt-section-title">What Our Customers Say</h2>
				<span class="jt-ornate-line"><i>&#10022;</i></span>
			</div>
		</div>

		<div class="jt-grid-3 jt-editorial-grid-3">
			<?php foreach ( array_slice( $testimonials, 0, 3 ) as $idx => $t ) : ?>
				<article class="jt-testi-card">
					<img src="<?php echo esc_url( $avatars[ $idx % count( $avatars ) ] ); ?>" alt="<?php echo esc_attr( $t['name'] ); ?>" loading="lazy" />
					<div>
						<p class="jt-testi-quote">&ldquo;<?php echo esc_html( $t['quote'] ); ?>&rdquo;</p>
						<strong class="jt-testi-author">&mdash; <?php echo esc_html( $t['name'] ); ?> <span>(<?php echo esc_html( $t['location'] ); ?>)</span></strong>
						<div class="jt-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
