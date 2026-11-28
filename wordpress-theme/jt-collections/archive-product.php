<?php
/**
 * Shop Archive Template (/shop/)
 *
 * Displays all three primary clothing categories (Khadar, Lelan, Dhank) with
 * photographs, interactive category/search/filter controls, and product grid.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$active_cat    = isset( $_GET['category'] ) ? sanitize_title( wp_unslash( $_GET['category'] ) ) : '';
$active_filter = isset( $_GET['filter'] ) ? sanitize_key( wp_unslash( $_GET['filter'] ) ) : '';
$search_query  = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : get_search_query();

$categories = jt_get_primary_categories();
$products   = jt_get_catalog_products(
	array(
		'category' => $active_cat,
		'filter'   => $active_filter,
		'search'   => $search_query,
		'limit'    => 36,
	)
);
?>
<section class="jt-page-hero">
	<div class="jt-container">
		<nav class="jt-breadcrumb" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
			<span>/</span>
			<span>Shop</span>
		</nav>
		<h1 class="jt-page-title">Shop All Collections</h1>
		<p class="jt-page-subtitle">Explore authentic Khadar, Lelan, and Dhank ensembles crafted with luxury detailing.</p>
	</div>
</section>

<!-- Primary Clothing Categories visible on Shop Page -->
<section class="jt-section jt-section-ivory jt-shop-cats-band">
	<div class="jt-container">
		<div class="jt-section-head">
			<div>
				<span class="jt-section-kicker">Browse By Fabric</span>
				<h2 class="jt-section-title">Primary Categories</h2>
			</div>
		</div>
		<div class="jt-grid-3">
			<?php
			foreach ( $categories as $cat ) {
				get_template_part( 'template-parts/category-card', null, array( 'category' => $cat ) );
			}
			?>
		</div>
	</div>
</section>

<section class="jt-section">
	<div class="jt-container">
		<!-- Filter Bar -->
		<div class="jt-shop-toolbar">
			<div class="jt-filter-pills">
				<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-pill <?php echo ( '' === $active_cat && '' === $active_filter ) ? 'is-active' : ''; ?>">All Products</a>
				<a href="<?php echo esc_url( home_url( '/product-category/khadar/' ) ); ?>" class="jt-pill <?php echo 'khadar' === $active_cat ? 'is-active' : ''; ?>">Khadar</a>
				<a href="<?php echo esc_url( home_url( '/product-category/lelan/' ) ); ?>" class="jt-pill <?php echo 'lelan' === $active_cat ? 'is-active' : ''; ?>">Lelan</a>
				<a href="<?php echo esc_url( home_url( '/product-category/dhank/' ) ); ?>" class="jt-pill <?php echo 'dhank' === $active_cat ? 'is-active' : ''; ?>">Dhank</a>
				<a href="<?php echo esc_url( add_query_arg( 'filter', 'new', home_url( '/shop/' ) ) ); ?>" class="jt-pill <?php echo 'new' === $active_filter ? 'is-active' : ''; ?>">New Arrivals</a>
				<a href="<?php echo esc_url( add_query_arg( 'filter', 'bestseller', home_url( '/shop/' ) ) ); ?>" class="jt-pill <?php echo 'bestseller' === $active_filter ? 'is-active' : ''; ?>">Best Sellers</a>
				<a href="<?php echo esc_url( add_query_arg( 'filter', 'offer', home_url( '/shop/' ) ) ); ?>" class="jt-pill <?php echo 'offer' === $active_filter ? 'is-active' : ''; ?>">Offers</a>
			</div>
			<div class="jt-shop-count">
				Showing <strong><?php echo esc_html( count( $products ) ); ?></strong> items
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
				<h3>No matching garments found</h3>
				<p>Try clearing your filter or browsing our Khadar, Lelan, and Dhank collections.</p>
				<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-btn jt-btn-primary">Reset Filters</a>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
