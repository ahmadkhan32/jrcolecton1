<?php
/**
 * Product Offers / Seasonal Promotions Section
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$offers = jt_get_catalog_products( array( 'filter' => 'offer', 'limit' => 4 ) );
?>
<section class="jt-section jt-section-plum" id="product-offers">
	<div class="jt-container">
		<div class="jt-section-head jt-section-head-light">
			<div>
				<span class="jt-section-kicker jt-kicker-gold">Seasonal Privileges</span>
				<h2 class="jt-section-title jt-title-white">Product Offers</h2>
				<p class="jt-section-desc jt-desc-light">Limited-time seasonal pricing across select embroidered Khadar, Lelan, and Dhank couture suites.</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-btn jt-btn-gold">Shop Offers &rarr;</a>
		</div>

		<div class="jt-grid-4">
			<?php
			foreach ( $offers as $item ) {
				get_template_part( 'template-parts/product-card', null, array( 'product' => $item ) );
			}
			?>
		</div>
	</div>
</section>
