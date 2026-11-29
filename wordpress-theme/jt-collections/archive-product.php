<?php
/**
 * Shop Archive Template (/shop/) — All Unstitched Clothing Products
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$active_cat   = isset( $_GET['category'] ) ? sanitize_title( wp_unslash( $_GET['category'] ) ) : '';
$search_query = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : get_search_query();

$categories = jt_get_primary_categories();
$products   = jt_get_catalog_products(
	array(
		'category' => $active_cat,
		'search'   => $search_query,
		'limit'    => 100,
	)
);
?>
<section class="jt-page-hero">
	<div class="jt-container">
		<nav class="jt-breadcrumb" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
			<span>/</span>
			<span>Shop Unstitched</span>
		</nav>
		<h1 class="jt-page-title">All Unstitched Collections</h1>
		<p class="jt-page-subtitle">Explore all 2-piece &amp; 3-piece unstitched Dhanak, Khaddar, Linen, and Karandi suits.</p>
	</div>
</section>

<section class="jt-section">
	<div class="jt-container">
		<div class="jt-shop-toolbar">
			<div class="jt-filter-pills">
				<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-pill <?php echo '' === $active_cat ? 'is-active' : ''; ?>">All Suits</a>
				<?php foreach ( $categories as $cat ) : ?>
					<a href="<?php echo esc_url( $cat['url'] ); ?>" class="jt-pill <?php echo $cat['slug'] === $active_cat ? 'is-active' : ''; ?>">
						<?php echo esc_html( $cat['name'] ); ?> (<?php echo esc_html( $cat['count'] ); ?>)
					</a>
				<?php endforeach; ?>
			</div>
			<div class="jt-shop-count">
				Showing <strong><?php echo esc_html( count( $products ) ); ?></strong> unstitched suits
			</div>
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
				<h3>No matching suits found</h3>
				<p>Reset your filters to view all unstitched collections.</p>
				<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-btn jt-btn-primary">View All Suits</a>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
