<?php
/**
 * Template Name: JT About Us
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$phone        = get_theme_mod( 'jt_contact_phone', '+92 334 8829157' );
$wa_digits    = preg_replace( '/\D+/', '', $phone );
$cats         = jt_get_primary_categories();
$page_media   = function_exists( 'jt_get_page_media_config' ) ? jt_get_page_media_config( 'about-us' ) : array();
$banner_style = function_exists( 'jt_get_page_banner_style' ) ? jt_get_page_banner_style( $page_media ) : '';
$about_img    = ! empty( $page_media['sectionImage'] ) ? $page_media['sectionImage'] : ( JT_THEME_URI . '/assets/images/products/jt-hero-exclusive-collection.jpg' );
?>
<section class="jt-page-hero jt-has-corners" style="<?php echo esc_attr( $banner_style ); ?>">
	<?php echo jt_botanical_corner_svg( 'top-left', false ); ?>
	<?php echo jt_botanical_corner_svg( 'top-right', false ); ?>
	<div class="jt-container jt-rel-z" style="text-align:center;">
		<span class="jt-section-kicker">Our Story</span>
		<h1 class="jt-page-title"><?php echo esc_html( ! empty( $page_media['sectionHeading'] ) ? $page_media['sectionHeading'] : 'About Us' ); ?></h1>
		<p class="jt-page-subtitle" style="margin:0 auto;"><?php echo esc_html( ! empty( $page_media['description'] ) ? $page_media['description'] : 'JT Collections — Your Identity, Our Design' ); ?></p>
	</div>
</section>

<section class="jt-section">
	<div class="jt-container">
		<div class="jt-about-story-box">
			<div>
				<h2 class="jt-section-title" style="margin-bottom:14px;">Crafted in Pakistan for Timeless Unstitched Elegance</h2>
				<p style="color:var(--jt-muted);margin-bottom:20px;">
					<strong>JT Collections</strong> brings premium women's unstitched luxury clothing across Dhanak, Khaddar, Linen, and Digital Karandi directly from fabric craftspersons to your doorstep. Every 2-piece &amp; 3-piece design includes crisp embroidery, authentic yardage, and fair Cash on Delivery pricing across Pakistan.
				</p>

				<div class="jt-about-checks">
					<div><span>&#10003;</span> Premium Unstitched Fabrics</div>
					<div><span>&#10003;</span> Transparent PKR Pricing</div>
					<div><span>&#10003;</span> Nationwide COD Delivery</div>
					<div><span>&#10003;</span> Support: <?php echo esc_html( $phone ); ?></div>
				</div>

				<div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:24px;">
					<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-btn jt-btn-primary">Explore Shop</a>
					<a href="<?php echo esc_url( 'https://wa.me/' . ( $wa_digits ? $wa_digits : '923348829157' ) ); ?>" target="_blank" rel="noreferrer" class="jt-btn jt-btn-gold">WhatsApp <?php echo esc_html( $phone ); ?></a>
				</div>
			</div>

			<div class="jt-about-visual">
				<img src="<?php echo esc_url( $about_img ); ?>" alt="JT Collections Exclusive" />
			</div>
		</div>

		<div style="margin-top:52px;">
			<div class="jt-ornate-head">
				<span class="jt-section-kicker">Signature Fabrics</span>
				<div class="jt-ornate-row">
					<span class="jt-ornate-line"><i>&#10022;</i></span>
					<h2 class="jt-section-title">Unstitched Collections</h2>
					<span class="jt-ornate-line"><i>&#10022;</i></span>
				</div>
			</div>
			<div class="jt-grid-4">
				<?php foreach ( $cats as $c ) : ?>
					<a href="<?php echo esc_url( $c['url'] ); ?>" class="jt-pillar" style="padding:20px;">
						<span class="jt-section-kicker" style="font-size:10px;"><?php echo esc_html( $c['count'] ); ?> Suits</span>
						<h3 style="font-family:'Playfair Display',serif;font-size:1.45rem;margin:4px 0 8px;"><?php echo esc_html( $c['name'] ); ?></h3>
						<span style="font-size:13px;line-height:1.5;display:block;"><?php echo esc_html( $c['description'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
