<?php
/**
 * Shop by Fabric Section (Dhanak, Khaddar, Linen, Karandi)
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
				<span class="jt-section-kicker">Unstitched Collections</span>
				<h2 class="jt-section-title">Shop by Fabric</h2>
				<p class="jt-section-desc">Explore unstitched Dhanak, Khaddar, Linen, and Karandi ensembles curated directly from your collection.</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-link-arrow">Browse All Suits &rarr;</a>
		</div>

		<div class="jt-grid-4">
			<?php
			foreach ( $categories as $category ) {
				get_template_part( 'template-parts/category-card', null, array( 'category' => $category ) );
			}
			?>
		</div>
	</div>
</section>
