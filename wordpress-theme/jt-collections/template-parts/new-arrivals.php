<?php
/**
 * New Arrivals Section
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$new_items = jt_get_catalog_products( array( 'filter' => 'new', 'limit' => 4 ) );
?>
<section class="jt-section jt-section-ivory" id="new-arrivals">
	<div class="jt-container">
		<div class="jt-section-head">
			<div>
				<span class="jt-section-kicker">Just Dropped</span>
				<h2 class="jt-section-title">New Arrivals</h2>
				<p class="jt-section-desc">Fresh seasonal editions in Khadar, Lelan, and Dhank tailored for effortless poise.</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/new-arrivals/' ) ); ?>" class="jt-link-arrow">View New Arrivals &rarr;</a>
		</div>

		<div class="jt-grid-4">
			<?php
			foreach ( $new_items as $item ) {
				get_template_part( 'template-parts/product-card', null, array( 'product' => $item ) );
			}
			?>
		</div>
	</div>
</section>
