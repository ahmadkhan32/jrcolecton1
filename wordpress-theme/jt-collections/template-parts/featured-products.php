<?php
/**
 * Featured Unstitched Suits Section
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$featured = jt_get_catalog_products( array( 'filter' => 'featured', 'limit' => 8 ) );
?>
<section class="jt-section" id="featured-products">
	<div class="jt-container">
		<div class="jt-section-head">
			<div>
				<span class="jt-section-kicker">Featured Suits</span>
				<h2 class="jt-section-title">Highlighted Unstitched Designs</h2>
				<p class="jt-section-desc">Hand-selected embroidered 2-piece &amp; 3-piece ensembles ready for custom tailoring.</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-btn jt-btn-primary jt-btn-sm">View All Suits &rarr;</a>
		</div>

		<div class="jt-grid-4">
			<?php
			foreach ( $featured as $item ) {
				get_template_part( 'template-parts/product-card', null, array( 'product' => $item ) );
			}
			?>
		</div>
	</div>
</section>
