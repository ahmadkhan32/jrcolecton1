<?php
/**
 * Shop Archive Template (/shop/) — Navy Banner + Left Sidebar Filters + Product Grid
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$active_cat   = isset( $_GET['category'] ) ? sanitize_title( wp_unslash( $_GET['category'] ) ) : '';
$search_query = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : get_search_query();
$max_price    = isset( $_GET['max_price'] ) ? absint( $_GET['max_price'] ) : 10000;
$sort_by      = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : 'featured';
$pieces_flt   = isset( $_GET['pieces'] ) ? sanitize_text_field( wp_unslash( $_GET['pieces'] ) ) : '';
$color_flt    = isset( $_GET['color'] ) ? sanitize_key( wp_unslash( $_GET['color'] ) ) : '';
$paged_raw    = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : ( isset( $_GET['paged'] ) ? wp_unslash( $_GET['paged'] ) : 1 );
$paged        = max( 1, absint( $paged_raw ) );

$categories = jt_get_primary_categories();
$products   = jt_get_catalog_products(
	array(
		'category' => $active_cat,
		'search'   => $search_query,
		'limit'    => 100,
	)
);

$products = array_values(
	array_filter(
		$products,
		function ( $p ) use ( $max_price, $pieces_flt, $color_flt ) {
			if ( null !== $p['price'] && $p['price'] > $max_price ) {
				return false;
			}
			if ( $pieces_flt && false === strpos( strtolower( (string) $p['pieces'] ), strtolower( $pieces_flt ) ) ) {
				return false;
			}
			if ( $color_flt ) {
				$hay = strtolower( implode( ' ', (array) $p['colors'] ) . ' ' . $p['name'] );
				if ( false === strpos( $hay, $color_flt ) ) {
					return false;
				}
			}
			return true;
		}
	)
);

if ( 'price' === $sort_by ) {
	usort( $products, function ( $a, $b ) { return ( $a['price'] ?? 999999 ) <=> ( $b['price'] ?? 999999 ); } );
} elseif ( 'price-desc' === $sort_by ) {
	usort( $products, function ( $a, $b ) { return ( $b['price'] ?? 0 ) <=> ( $a['price'] ?? 0 ); } );
}

$total_items   = count( $products );
$per_page      = function_exists( 'jt_get_archive_per_page' ) ? jt_get_archive_per_page() : 48;
$total_pages   = max( 1, (int) ceil( $total_items / $per_page ) );
$current_page  = min( $paged, $total_pages );
$paged_items   = array_slice( $products, ( $current_page - 1 ) * $per_page, $per_page );
$range_start   = $total_items > 0 ? ( ( $current_page - 1 ) * $per_page ) + 1 : 0;
$range_end     = min( $total_items, $range_start + count( $paged_items ) - 1 );

$page_media    = function_exists( 'jt_get_page_media_config' ) ? jt_get_page_media_config( 'shop' ) : array();
$banner_style  = function_exists( 'jt_get_page_banner_style' ) ? jt_get_page_banner_style( $page_media ) : '';
$banner_title  = ! empty( $page_media['sectionHeading'] ) ? $page_media['sectionHeading'] : 'Our Collections';
$banner_desc   = ! empty( $page_media['description'] ) ? $page_media['description'] : ( 'Discover all ' . count( $products ) . ' unstitched Dhanak, Khaddar, Linen & Karandi styles.' );
?>
<section class="jt-navy-banner jt-has-corners" style="<?php echo esc_attr( $banner_style ); ?>">
	<?php echo jt_botanical_corner_svg( 'top-left', true ); ?>
	<?php echo jt_botanical_corner_svg( 'top-right', true ); ?>
	<div class="jt-container jt-rel-z" style="text-align:center;">
		<nav class="jt-breadcrumb" style="justify-content:center;color:rgba(255,255,255,0.75);" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
			<span>/</span>
			<span style="color:var(--jt-gold);font-weight:700;">Shop</span>
		</nav>
		<h1 class="jt-page-title" style="color:#fff;"><?php echo esc_html( $banner_title ); ?></h1>
		<p class="jt-page-subtitle" style="color:rgba(255,255,255,0.8);margin:0 auto;">
			<?php echo esc_html( $banner_desc ); ?>
		</p>
	</div>
</section>

<section class="jt-section" style="background:var(--jt-ivory-soft);padding:42px 0;">
	<div class="jt-container jt-shop-layout">
		<!-- Mobile Compact Filter Toggle -->
		<div class="jt-mobile-filter-bar">
			<button type="button" id="jt-mobile-filter-toggle" class="jt-mobile-filter-btn" aria-expanded="false" aria-controls="jt-shop-sidebar">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line><line x1="1" y1="14" x2="7" y2="14"></line><line x1="9" y1="8" x2="15" y2="8"></line><line x1="17" y1="16" x2="23" y2="16"></line></svg>
				<span>Filter Suits (Category, Cut, Price, Color)</span>
			</button>
			<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-reset-link">Reset</a>
		</div>

		<!-- Left Sidebar Filters matching Screenshot #2 -->
		<aside class="jt-shop-sidebar" id="jt-shop-sidebar">
			<div class="jt-sidebar-head">
				<h3>Filters</h3>
				<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-reset-link">Reset</a>
			</div>

			<div class="jt-sidebar-block">
				<h4>Categories</h4>
				<ul class="jt-cat-filter-list">
					<li>
						<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="<?php echo '' === $active_cat ? 'is-active' : ''; ?>">
							<span>All Unstitched</span><span>(34)</span>
						</a>
					</li>
					<?php foreach ( $categories as $cat ) : ?>
						<li>
							<a href="<?php echo esc_url( $cat['url'] ); ?>" class="<?php echo $cat['slug'] === $active_cat ? 'is-active' : ''; ?>">
								<span><?php echo esc_html( $cat['name'] ); ?></span>
								<span>(<?php echo esc_html( $cat['count'] ); ?>)</span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<form method="get" action="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-sidebar-form">
				<?php if ( $active_cat ) : ?>
					<input type="hidden" name="category" value="<?php echo esc_attr( $active_cat ); ?>" />
				<?php endif; ?>
				<?php if ( $search_query ) : ?>
					<input type="hidden" name="s" value="<?php echo esc_attr( $search_query ); ?>" />
				<?php endif; ?>

				<div class="jt-sidebar-block">
					<h4>Suit Cut</h4>
					<div class="jt-cut-pills">
						<?php foreach ( array( '' => 'All Cuts', '3-piece' => '3-Piece', '2-piece' => '2-Piece' ) as $k => $lbl ) : ?>
							<label class="jt-cut-pill <?php echo $pieces_flt === $k ? 'is-active' : ''; ?>">
								<input type="radio" name="pieces" value="<?php echo esc_attr( $k ); ?>" <?php checked( $pieces_flt, $k ); ?> onchange="this.form.submit()" />
								<span><?php echo esc_html( $lbl ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="jt-sidebar-block">
					<div style="display:flex;justify-content:space-between;align-items:center;">
						<h4>Filter by Price</h4>
						<span style="font-size:11px;font-weight:700;color:var(--jt-gold-hover);">Max Rs. <?php echo esc_html( number_format( $max_price ) ); ?></span>
					</div>
					<input type="range" name="max_price" min="3000" max="10000" step="500" value="<?php echo esc_attr( $max_price ); ?>" style="width:100%;accent-color:#C99A45;" />
					<button type="submit" class="jt-btn jt-btn-primary jt-btn-sm jt-btn-block" style="margin-top:8px;">Apply Filter</button>
				</div>

				<div class="jt-sidebar-block">
					<h4>Color</h4>
					<div class="jt-color-dots">
						<?php
						foreach ( array(
							'black'   => '#111827',
							'ivory'   => '#F3EAD8',
							'maroon'  => '#7F1D1D',
							'navy'    => '#0F2942',
							'emerald' => '#065F46',
							'peach'   => '#E89575',
							'olive'   => '#556B2F',
							'plum'    => '#581C87',
						) as $ckey => $chex ) :
							$link_url = add_query_arg(
								array(
									'color'     => $color_flt === $ckey ? false : $ckey,
									'max_price' => $max_price,
								),
								home_url( '/shop/' )
							);
							?>
							<a href="<?php echo esc_url( $link_url ); ?>" class="jt-color-dot <?php echo $color_flt === $ckey ? 'is-active' : ''; ?>" style="background:<?php echo esc_attr( $chex ); ?>;" title="<?php echo esc_attr( ucfirst( $ckey ) ); ?>"></a>
						<?php endforeach; ?>
					</div>
				</div>
			</form>
		</aside>

		<!-- Right Column Grid -->
		<div id="jt-products-grid" data-jt-mobile-page-size="<?php echo esc_attr( $per_page ); ?>" data-jt-total-items="<?php echo esc_attr( $total_items ); ?>">
			<div class="jt-shop-toolbar-card">
				<div class="jt-shop-count">
					<?php if ( $total_pages > 1 && $total_items > 0 ) : ?>
						Showing <strong><?php echo esc_html( $range_start . '–' . $range_end ); ?></strong> of <strong><?php echo esc_html( $total_items ); ?></strong> unstitched suits
					<?php else : ?>
						Showing <strong><?php echo esc_html( $total_items ); ?></strong> unstitched suits
					<?php endif; ?>
				</div>

				<form method="get" action="<?php echo esc_url( home_url( '/shop/' ) ); ?>" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
					<?php if ( $active_cat ) : ?><input type="hidden" name="category" value="<?php echo esc_attr( $active_cat ); ?>" /><?php endif; ?>
					<?php if ( $pieces_flt ) : ?><input type="hidden" name="pieces" value="<?php echo esc_attr( $pieces_flt ); ?>" /><?php endif; ?>
					<?php if ( $color_flt ) : ?><input type="hidden" name="color" value="<?php echo esc_attr( $color_flt ); ?>" /><?php endif; ?>
					<?php if ( $max_price && 10000 !== $max_price ) : ?><input type="hidden" name="max_price" value="<?php echo esc_attr( $max_price ); ?>" /><?php endif; ?>
					<input type="search" name="s" value="<?php echo esc_attr( $search_query ); ?>" placeholder="Search code or color..." class="jt-toolbar-input" />
					<select name="orderby" onchange="this.form.submit()" class="jt-toolbar-select">
						<option value="featured" <?php selected( $sort_by, 'featured' ); ?>>Default sorting</option>
						<option value="price" <?php selected( $sort_by, 'price' ); ?>>Price: Low to High</option>
						<option value="price-desc" <?php selected( $sort_by, 'price-desc' ); ?>>Price: High to Low</option>
					</select>
				</form>
			</div>

			<?php if ( ! empty( $paged_items ) ) : ?>
				<div class="jt-grid-3">
					<?php
					foreach ( $paged_items as $item ) {
						get_template_part( 'template-parts/product-card', null, array( 'product' => $item ) );
					}
					?>
				</div>
				<?php
				if ( function_exists( 'jt_render_product_pagination' ) ) {
					jt_render_product_pagination(
						$total_items,
						$per_page,
						$current_page,
						home_url( '/shop/' ),
						array(
							'category'  => $active_cat,
							's'         => $search_query,
							'max_price' => 10000 !== $max_price ? $max_price : '',
							'pieces'    => $pieces_flt,
							'color'     => $color_flt,
							'orderby'   => 'featured' !== $sort_by ? $sort_by : '',
						)
					);
				}
				?>
			<?php else : ?>
				<div class="jt-empty-state">
					<h3>No matching suits found</h3>
					<p>Reset your filters to view all unstitched collections.</p>
					<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-btn jt-btn-primary">Reset Filters</a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
get_footer();
