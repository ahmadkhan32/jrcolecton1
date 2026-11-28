<?php
/**
 * Product Category Template (/product-category/khadar/, /lelan/, /dhank/)
 *
 * Automatically pulls WooCommerce product_cat image, title, description, and products,
 * with clean fallback data for Khadar, Lelan, and Dhank.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$cat_slug = get_query_var( 'jt_cat' );
if ( ! $cat_slug && is_tax( 'product_cat' ) ) {
	$queried  = get_queried_object();
	$cat_slug = $queried->slug ?? 'khadar';
}
$cat_slug = sanitize_title( $cat_slug ? $cat_slug : 'khadar' );

$all_cats   = jt_get_primary_categories();
$active_cat = null;
foreach ( $all_cats as $c ) {
	if ( $c['slug'] === $cat_slug ) {
		$active_cat = $c;
		break;
	}
}

if ( ! $active_cat && is_tax( 'product_cat' ) ) {
	$term       = get_queried_object();
	$thumb_id   = get_term_meta( $term->term_id, 'thumbnail_id', true );
	$thumb_url  = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'large' ) : ( JT_THEME_URI . '/assets/images/khadar/khadar-category.jpg' );
	$active_cat = array(
		'name'        => $term->name,
		'slug'        => $term->slug,
		'description' => $term->description ? $term->description : 'Signature luxury outfits crafted by JT Collections.',
		'fabric'      => $term->name,
		'image_url'   => $thumb_url,
		'count'       => (int) $term->count,
	);
}

if ( ! $active_cat ) {
	$active_cat = $all_cats[0];
}

$products = jt_get_catalog_products( array( 'category' => $active_cat['slug'], 'limit' => 24 ) );
?>
<section class="jt-cat-hero">
	<div class="jt-container jt-cat-hero-grid">
		<div class="jt-cat-hero-copy">
			<nav class="jt-breadcrumb" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span>/</span>
				<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Shop</a>
				<span>/</span>
				<span><?php echo esc_html( $active_cat['name'] ); ?></span>
			</nav>
			<span class="jt-section-kicker"><?php echo esc_html( $active_cat['fabric'] ?? $active_cat['name'] ); ?></span>
			<h1 class="jt-page-title"><?php echo esc_html( $active_cat['name'] ); ?> Collection</h1>
			<p class="jt-page-subtitle"><?php echo esc_html( $active_cat['description'] ); ?></p>

			<div class="jt-filter-pills" style="margin-top:20px;">
				<?php foreach ( $all_cats as $c ) : ?>
					<a href="<?php echo esc_url( $c['url'] ); ?>" class="jt-pill <?php echo $c['slug'] === $active_cat['slug'] ? 'is-active' : ''; ?>">
						<?php echo esc_html( $c['name'] ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="jt-cat-hero-media">
			<img src="<?php echo esc_url( $active_cat['image_url'] ); ?>" alt="<?php echo esc_attr( $active_cat['name'] ); ?>" />
		</div>
	</div>
</section>

<section class="jt-section">
	<div class="jt-container">
		<div class="jt-shop-toolbar">
			<h2 class="jt-section-title" style="font-size:1.5rem;">
				<?php echo esc_html( $active_cat['name'] ); ?> Suits &amp; Ensembles
			</h2>
			<span class="jt-shop-count"><strong><?php echo esc_html( count( $products ) ); ?></strong> items</span>
		</div>

		<?php if ( ! empty( $products ) ) : ?>
			<div class="jt-grid-4">
				<?php
				foreach ( $products as $item ) {
					get_template_part( 'template-parts/product-card', null, array( 'product' => $item ) );
				}
				?>
			</div>
		<?php else : ?>
			<div class="jt-empty-state">
				<h3>No products assigned to <?php echo esc_html( $active_cat['name'] ); ?> yet</h3>
				<p>Add products under Dashboard &rarr; Products &rarr; Categories &rarr; <?php echo esc_html( $active_cat['name'] ); ?>.</p>
				<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-btn jt-btn-primary">Back to Shop</a>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
