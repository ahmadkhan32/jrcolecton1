<?php
/**
 * Customer Reviews Section
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$reviews = jt_get_testimonials();
?>
<section class="jt-section jt-section-ivory" id="customer-reviews">
	<div class="jt-container">
		<div class="jt-section-head jt-head-center">
			<div>
				<span class="jt-section-kicker">Verified Experiences</span>
				<h2 class="jt-section-title">Customer Reviews</h2>
				<p class="jt-section-desc">Feedback from women wearing JT Collections across Pakistan.</p>
			</div>
		</div>

		<div class="jt-grid-3">
			<?php foreach ( $reviews as $review ) : ?>
				<blockquote class="jt-review-card">
					<div class="jt-review-stars" aria-label="<?php echo esc_attr( $review['rating'] ); ?> out of 5 stars">
						<?php echo esc_html( str_repeat( '★', max( 1, (int) $review['rating'] ) ) ); ?>
					</div>
					<p class="jt-review-quote">&ldquo;<?php echo esc_html( $review['quote'] ); ?>&rdquo;</p>
					<footer class="jt-review-author">
						<strong><?php echo esc_html( $review['name'] ); ?></strong>
						<span><?php echo esc_html( $review['collection'] . ' · ' . $review['location'] ); ?></span>
					</footer>
				</blockquote>
			<?php endforeach; ?>
		</div>
	</div>
</section>
