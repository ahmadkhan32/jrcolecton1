<?php
/**
 * Category Card Template Part — Bottom Navy Overlay matching Screenshot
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
<article class="jt-cat-card jt-cat-overlay-card">
	<a href="<?php echo esc_url( $cat['url'] ); ?>" class="jt-cat-card-link">
		<div class="jt-cat-media">
			<img src="<?php echo esc_url( $cat['image_url'] ); ?>" alt="<?php echo esc_attr( $cat['name'] ); ?>" loading="lazy" />
			<span class="jt-cat-count"><?php echo esc_html( $cat['count'] ); ?> Suits</span>
			<div class="jt-cat-caption-overlay">
				<span class="jt-cat-fabric"><?php echo esc_html( $cat['fabric'] ?? 'Unstitched Fabric' ); ?></span>
				<div class="jt-cat-caption-row">
					<h3 class="jt-cat-title"><?php echo esc_html( $cat['name'] ); ?></h3>
					<span class="jt-cat-arrow">&rarr;</span>
				</div>
			</div>
		</div>
	</a>
</article>
