<?php
/**
 * Homepage Hero Section — "Your Identity, Our Design"
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow  = get_theme_mod( 'jt_hero_eyebrow', 'Luxury Pakistani Couture' );
$headline = get_theme_mod( 'jt_hero_title', 'Your Identity, Our Design' );
$subtitle = get_theme_mod( 'jt_hero_subtitle', 'Premium clothing collections crafted in signature Khadar, Lelan, and Dhank fabrics for modern elegance.' );
$cta_text = get_theme_mod( 'jt_hero_cta_text', 'Explore Collections' );
$shop_url = home_url( '/shop/' );
?>
<section class="jt-hero">
	<div class="jt-hero-media">
		<img src="<?php echo esc_url( JT_THEME_URI . '/assets/images/hero/hero-banner.jpg' ); ?>" alt="<?php echo esc_attr( $headline ); ?>" loading="eager" />
		<div class="jt-hero-scrim"></div>
	</div>
	<div class="jt-container jt-hero-inner">
		<div class="jt-hero-content">
			<span class="jt-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
			<h1 class="jt-hero-title"><?php echo esc_html( $headline ); ?></h1>
			<p class="jt-hero-subtitle"><?php echo esc_html( $subtitle ); ?></p>

			<div class="jt-hero-actions">
				<a href="<?php echo esc_url( $shop_url ); ?>" class="jt-btn jt-btn-gold">
					<?php echo esc_html( $cta_text ); ?>
					<span aria-hidden="true">&rarr;</span>
				</a>
				<a href="<?php echo esc_url( home_url( '/product-category/khadar/' ) ); ?>" class="jt-btn jt-btn-ghost">
					Shop Khadar, Lelan &amp; Dhank
				</a>
			</div>

			<div class="jt-hero-pills">
				<a href="<?php echo esc_url( home_url( '/product-category/khadar/' ) ); ?>" class="jt-hero-pill">Khadar</a>
				<a href="<?php echo esc_url( home_url( '/product-category/lelan/' ) ); ?>" class="jt-hero-pill">Lelan</a>
				<a href="<?php echo esc_url( home_url( '/product-category/dhank/' ) ); ?>" class="jt-hero-pill">Dhank</a>
			</div>
		</div>
	</div>
</section>
