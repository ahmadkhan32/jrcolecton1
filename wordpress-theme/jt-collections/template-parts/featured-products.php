<?php
/**
 * Featured Collection Section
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
		<div class="jt-ornate-head">
			<span class="jt-section-kicker">Highlighted Arrivals</span>
			<div class="jt-ornate-row">
				<span class="jt-ornate-line"><i>&#10022;</i></span>
				<h2 class="jt-section-title">Featured Collection</h2>
				<span class="jt-ornate-line"><i>&#10022;</i></span>
			</div>
			<p class="jt-section-desc">Hand-selected embroidered 2-piece &amp; 3-piece ensembles ready for custom tailoring.</p>
		</div>

		<div class="jt-grid-4">
			<?php
			foreach ( $featured as $item ) {
				get_template_part( 'template-parts/product-card', null, array( 'product' => $item ) );
			}
			?>
		</div>

		<div style="text-align:center;margin-top:36px;">
			<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-btn jt-btn-primary">
				Browse All Unstitched Suits &rarr;
			</a>
		</div>
	</div>
</section>
