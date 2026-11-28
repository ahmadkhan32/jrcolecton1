<?php
/**
 * Featured Products Section
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$featured = jt_get_catalog_products( array( 'filter' => 'featured', 'limit' => 4 ) );
?>
<section class="jt-section" id="featured-products">
	<div class="jt-container">
		<div class="jt-section-head">
			<div>
				<span class="jt-section-kicker">Curated Highlights</span>
				<h2 class="jt-section-title">Featured Products</h2>
				<p class="jt-section-desc">Hand-selected signature pieces showcasing our finest winter weaving and artisanal embroidery.</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-link-arrow">Shop All Pieces &rarr;</a>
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
