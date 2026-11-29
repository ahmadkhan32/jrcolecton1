<?php
/**
 * Homepage Hero Section — Uses actual uploaded collection showcase visual
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow  = get_theme_mod( 'jt_hero_eyebrow', 'JT Collections — Unstitched Winter 2026' );
$headline = get_theme_mod( 'jt_hero_title', 'Your Identity, Our Design' );
$subtitle = get_theme_mod( 'jt_hero_subtitle', 'Authentic unstitched 2-piece & 3-piece embroidered suits across Dhanak, Khaddar, Linen, and Digital Karandi — ready for custom tailoring.' );
$shop_url = home_url( '/shop/' );
$cats     = jt_get_primary_categories();
?>
<section class="jt-hero-split">
	<div class="jt-container jt-hero-split-grid">
		<div class="jt-hero-content">
			<span class="jt-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
			<h1 class="jt-hero-title"><?php echo esc_html( $headline ); ?></h1>
			<p class="jt-hero-subtitle"><?php echo esc_html( $subtitle ); ?></p>

			<div class="jt-hero-actions">
				<a href="<?php echo esc_url( $shop_url ); ?>" class="jt-btn jt-btn-gold">
					Shop All Unstitched &rarr;
				</a>
				<a href="https://wa.me/923001234567" target="_blank" rel="noreferrer" class="jt-btn jt-btn-ghost">
					Order on WhatsApp
				</a>
			</div>

			<div class="jt-hero-pills">
				<?php foreach ( $cats as $c ) : ?>
					<a href="<?php echo esc_url( $c['url'] ); ?>" class="jt-hero-pill">
						<?php echo esc_html( $c['name'] ); ?> (<?php echo esc_html( $c['count'] ); ?>)
					</a>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="jt-hero-showcase-frame">
			<img src="<?php echo esc_url( JT_THEME_URI . '/assets/images/products/jt-hero-exclusive-collection.jpg' ); ?>" alt="JT Collections Exclusive Embroidered Unstitched Collection" loading="eager" />
		</div>
	</div>
</section>
