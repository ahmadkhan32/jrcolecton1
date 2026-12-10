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
<section class="jt-section jt-section-ivory jt-has-corners" id="shop-by-category">
	<?php echo jt_botanical_corner_svg( 'top-left', false ); ?>
	<?php echo jt_botanical_corner_svg( 'top-right', false ); ?>

	<div class="jt-container jt-rel-z">
		<div class="jt-ornate-head">
			<span class="jt-section-kicker">Unstitched Collections</span>
			<div class="jt-ornate-row">
				<span class="jt-ornate-line"><i>&#10022;</i></span>
				<h2 class="jt-section-title">Shop by Fabric</h2>
				<span class="jt-ornate-line"><i>&#10022;</i></span>
			</div>
			<p class="jt-section-desc">Explore heavyweight winter Dhanak, pure woven Khaddar, digital Linen, and Karandi ensembles.</p>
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
