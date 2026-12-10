<?php
/**
 * Homepage Hero Section — Navy #071F35 + Gold #C99A45 + Collection Showcase
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow   = get_theme_mod( 'jt_hero_eyebrow', 'JT Collections — Your Identity, Our Design' );
$headline  = get_theme_mod( 'jt_hero_title', 'Winter Elegance, Woven for You' );
$subtitle  = get_theme_mod( 'jt_hero_subtitle', 'Authentic unstitched 2-piece & 3-piece embroidered suits across Dhanak, Khaddar, Linen, and Digital Karandi — ready for custom tailoring.' );
$phone     = get_theme_mod( 'jt_contact_phone', '+92 334 8829157' );
$wa_digits = preg_replace( '/\D+/', '', $phone );
$shop_url  = home_url( '/shop/' );
$cats      = jt_get_primary_categories();
?>
<section class="jt-hero-split">
	<?php echo jt_botanical_corner_svg( 'bottom-left', true ); ?>
	<div class="jt-container jt-hero-split-grid">
		<div class="jt-hero-content">
			<span class="jt-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
			<h1 class="jt-hero-title"><?php echo esc_html( $headline ); ?></h1>
			<p class="jt-hero-subtitle"><?php echo esc_html( $subtitle ); ?></p>

			<div class="jt-hero-actions">
				<a href="<?php echo esc_url( $shop_url ); ?>" class="jt-btn jt-btn-gold">
					Shop Winter Collection &rarr;
				</a>
				<a href="<?php echo esc_url( 'https://wa.me/' . ( $wa_digits ? $wa_digits : '923348829157' ) ); ?>" target="_blank" rel="noreferrer" class="jt-btn jt-btn-ghost">
					WhatsApp <?php echo esc_html( $phone ); ?>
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
