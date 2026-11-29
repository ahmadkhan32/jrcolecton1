<?php
/**
 * Category Card Template Part
 *
 * @package JT_Collections
 * @var array $args { category: array }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cat = $args['category'] ?? array();
if ( empty( $cat ) ) {
	return;
}
?>
<article class="jt-cat-card">
	<a href="<?php echo esc_url( $cat['url'] ); ?>" class="jt-cat-card-link">
		<div class="jt-cat-media jt-portrait-contain">
			<img src="<?php echo esc_url( $cat['image_url'] ); ?>" alt="<?php echo esc_attr( $cat['name'] ); ?>" loading="lazy" />
			<span class="jt-cat-count"><?php echo esc_html( $cat['count'] ); ?> Suits</span>
		</div>
		<div class="jt-cat-body">
			<span class="jt-cat-fabric"><?php echo esc_html( $cat['fabric'] ?? 'Unstitched Fabric' ); ?></span>
			<h3 class="jt-cat-title"><?php echo esc_html( $cat['name'] ); ?></h3>
			<p class="jt-cat-desc"><?php echo esc_html( $cat['description'] ); ?></p>
			<span class="jt-cat-cta">View <?php echo esc_html( $cat['name'] ); ?> &rarr;</span>
		</div>
	</a>
</article>
