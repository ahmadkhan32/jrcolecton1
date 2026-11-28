<?php
/**
 * Best Sellers Section
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$bestsellers = jt_get_catalog_products( array( 'filter' => 'bestseller', 'limit' => 4 ) );
?>
<section class="jt-section" id="best-sellers">
	<div class="jt-container">
		<div class="jt-section-head">
			<div>
				<span class="jt-section-kicker">Client Favorites</span>
				<h2 class="jt-section-title">Best Sellers</h2>
				<p class="jt-section-desc">Most-requested three-piece ensembles loved by customers across Pakistan.</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/best-sellers/' ) ); ?>" class="jt-link-arrow">View Best Sellers &rarr;</a>
		</div>

		<div class="jt-grid-4">
			<?php
			foreach ( $bestsellers as $item ) {
				get_template_part( 'template-parts/product-card', null, array( 'product' => $item ) );
			}
			?>
		</div>
	</div>
</section>
