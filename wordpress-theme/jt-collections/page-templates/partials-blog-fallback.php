<?php
/**
 * Curated Blog Editorial Cards Fallback (when no WP Posts are created yet)
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$img_dir = JT_THEME_URI . '/assets/images/products/';
$articles = array(
	array(
		'cat'   => 'Seasonal Trends',
		'time'  => '4 min read',
		'title' => 'Winter Fashion Trends 2026: Embroidered Dhanak & Shawls',
		'img'   => $img_dir . 'ap-1512-dhanak-ivory-blue.jpg',
		'desc'  => 'Discover why laser-cut boring daman and digital-print wool shawls lead Pakistani winter unstitched styling this season.',
		'link'  => home_url( '/product-category/dhanak/' ),
	),
	array(
		'cat'   => 'Fabric Care Guide',
		'time'  => '5 min read',
		'title' => 'How to Choose & Care for Pure Winter Khaddar Suits',
		'img'   => $img_dir . 'd-6739-khaddar-olive-gold.jpg',
		'desc'  => 'Learn what makes heavyweight woven Khaddar special and our pre-stitching soak checklist to keep colors rich.',
		'link'  => home_url( '/product-category/khaddar/' ),
	),
	array(
		'cat'   => 'Style Guide',
		'time'  => '4 min read',
		'title' => 'Linen vs Digital Karandi: Styling Tips for Every Occasion',
		'img'   => $img_dir . 'zc-5-karandi-ivory-violet.jpg',
		'desc'  => 'How to pair embroidered Linen and Digital Karandi 3-piece unstitched ensembles for crisp formal dinners.',
		'link'  => home_url( '/product-category/karandi/' ),
	),
);
?>
<div class="jt-grid-3 jt-editorial-grid-3">
	<?php foreach ( $articles as $art ) : ?>
		<article class="jt-post-card">
			<a href="<?php echo esc_url( $art['link'] ); ?>" class="jt-post-thumb">
				<img src="<?php echo esc_url( $art['img'] ); ?>" alt="<?php echo esc_attr( $art['title'] ); ?>" loading="lazy" />
			</a>
			<div class="jt-post-body">
				<span class="jt-section-kicker" style="font-size:10.5px;"><?php echo esc_html( $art['cat'] . ' · ' . $art['time'] ); ?></span>
				<h2 class="jt-post-title"><a href="<?php echo esc_url( $art['link'] ); ?>"><?php echo esc_html( $art['title'] ); ?></a></h2>
				<p class="jt-post-excerpt"><?php echo esc_html( $art['desc'] ); ?></p>
				<a href="<?php echo esc_url( $art['link'] ); ?>" class="jt-link-arrow">Explore Fabric &rarr;</a>
			</div>
		</article>
	<?php endforeach; ?>
</div>
