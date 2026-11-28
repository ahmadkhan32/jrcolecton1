<?php
/**
 * Shop by Category Section (Khadar, Lelan, Dhank)
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$categories = jt_get_primary_categories();
?>
<section class="jt-section jt-section-ivory" id="shop-by-category">
	<div class="jt-container">
		<div class="jt-section-head">
			<div>
				<span class="jt-section-kicker">Signature Textiles</span>
				<h2 class="jt-section-title">Shop by Category</h2>
				<p class="jt-section-desc">Explore our three defining clothing categories — Khadar, Lelan, and Dhank — managed directly through WooCommerce Categories.</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-link-arrow">View Full Shop &rarr;</a>
		</div>

		<div class="jt-grid-3">
			<?php
			foreach ( $categories as $category ) {
				get_template_part( 'template-parts/category-card', null, array( 'category' => $category ) );
			}
			?>
		</div>
	</div>
</section>
