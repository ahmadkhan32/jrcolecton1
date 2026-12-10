<?php
/**
 * Product Category Template (/product-category/dhanak/, /khaddar/, /linen/, /karandi/)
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
	$cat_slug = $queried->slug ?? 'dhanak';
}
$alias    = array( 'dhank' => 'dhanak', 'khadar' => 'khaddar', 'lelan' => 'linen' );
$cat_slug = sanitize_title( $cat_slug ? $cat_slug : 'dhanak' );
$cat_slug = $alias[ $cat_slug ] ?? $cat_slug;

$all_cats   = jt_get_primary_categories();
$active_cat = null;
foreach ( $all_cats as $c ) {
	if ( $c['slug'] === $cat_slug ) {
		$active_cat = $c;
		break;
	}
}
if ( ! $active_cat && is_tax( 'product_cat' ) ) {
	$term = get_queried_object();
	if ( $term && ! empty( $term->slug ) ) {
		$t_img_id   = get_term_meta( $term->term_id, 'thumbnail_id', true );
		$t_img_url  = $t_img_id ? wp_get_attachment_image_url( $t_img_id, 'jt-category-card' ) : ( JT_THEME_URI . '/assets/images/products/ap-1512-dhanak-ivory-blue.jpg' );
		$active_cat = array(
			'term_id'     => $term->term_id,
			'name'        => $term->name,
			'slug'        => $term->slug,
			'description' => ! empty( $term->description ) ? $term->description : ( 'Explore ' . $term->name . ' unstitched designs.' ),
			'fabric'      => $term->name,
			'image_url'   => $t_img_url,
			'url'         => get_term_link( $term ),
			'count'       => (int) $term->count,
		);
	}
}
if ( ! $active_cat ) {
	$active_cat = $all_cats[0];
}

$products     = jt_get_catalog_products( array( 'category' => $active_cat['slug'], 'limit' => 100 ) );
$sort_by      = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : 'featured';
if ( 'price' === $sort_by ) {
	usort( $products, function ( $a, $b ) { return ( $a['price'] ?? 999999 ) <=> ( $b['price'] ?? 999999 ); } );
} elseif ( 'price-desc' === $sort_by ) {
	usort( $products, function ( $a, $b ) { return ( $b['price'] ?? 0 ) <=> ( $a['price'] ?? 0 ); } );
}
$paged_raw    = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : ( isset( $_GET['paged'] ) ? wp_unslash( $_GET['paged'] ) : 1 );
$paged        = max( 1, absint( $paged_raw ) );
$total_items  = count( $products );
$per_page     = function_exists( 'jt_get_archive_per_page' ) ? jt_get_archive_per_page() : 48;
$total_pages  = max( 1, (int) ceil( $total_items / $per_page ) );
$current_page = min( $paged, $total_pages );
$paged_items  = array_slice( $products, ( $current_page - 1 ) * $per_page, $per_page );
$range_start  = $total_items > 0 ? ( ( $current_page - 1 ) * $per_page ) + 1 : 0;
$range_end    = min( $total_items, $range_start + count( $paged_items ) - 1 );

$page_media   = function_exists( 'jt_get_page_media_config' ) ? jt_get_page_media_config( $active_cat['slug'] ) : array();
$banner_style = function_exists( 'jt_get_page_banner_style' ) ? jt_get_page_banner_style( $page_media ) : '';
$cat_heading  = ! empty( $page_media['sectionHeading'] ) ? $page_media['sectionHeading'] : ( $active_cat['name'] . ' Collection' );
$cat_desc     = ! empty( $page_media['description'] ) ? $page_media['description'] : $active_cat['description'];
$cat_hero_img = ! empty( $page_media['sectionImage'] ) ? $page_media['sectionImage'] : $active_cat['image_url'];
?>
<section class="jt-navy-banner jt-has-corners" style="<?php echo esc_attr( $banner_style ); ?>">
	<?php echo jt_botanical_corner_svg( 'top-left', true ); ?>
	<?php echo jt_botanical_corner_svg( 'top-right', true ); ?>
	<div class="jt-container jt-rel-z jt-cat-hero-grid">
		<div class="jt-cat-hero-copy">
			<nav class="jt-breadcrumb" style="color:rgba(255,255,255,0.72);" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span>/</span>
				<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Shop</a>
				<span>/</span>
				<span style="color:var(--jt-gold);font-weight:700;"><?php echo esc_html( $active_cat['name'] ); ?></span>
			</nav>
			<span class="jt-section-kicker jt-kicker-gold"><?php echo esc_html( $active_cat['fabric'] ?? $active_cat['name'] ); ?></span>
			<h1 class="jt-page-title" style="color:#fff;"><?php echo esc_html( $cat_heading ); ?></h1>
			<p class="jt-page-subtitle" style="color:rgba(255,255,255,0.82);"><?php echo esc_html( $cat_desc ); ?></p>

			<div class="jt-filter-pills" style="margin-top:20px;">
				<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-pill">All Suits</a>
				<?php foreach ( $all_cats as $c ) : ?>
					<a href="<?php echo esc_url( $c['url'] ); ?>" class="jt-pill <?php echo $c['slug'] === $active_cat['slug'] ? 'is-active' : ''; ?>">
						<?php echo esc_html( $c['name'] ); ?> (<?php echo esc_html( $c['count'] ); ?>)
					</a>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="jt-cat-hero-media jt-portrait-contain" style="max-height:320px;border-radius:16px;overflow:hidden;border:2px solid rgba(201,154,69,0.5);">
			<img src="<?php echo esc_url( $cat_hero_img ); ?>" alt="<?php echo esc_attr( $active_cat['name'] ); ?>" />
		</div>
	</div>
</section>

<section class="jt-section" style="background:var(--jt-ivory-soft);padding:46px 0;" id="jt-products-grid" data-jt-mobile-page-size="<?php echo esc_attr( $per_page ); ?>" data-jt-total-items="<?php echo esc_attr( $total_items ); ?>">
	<div class="jt-container">
		<div class="jt-shop-toolbar-card">
			<div>
				<h2 class="jt-section-title" style="font-size:1.5rem;margin:0;">
					Unstitched <?php echo esc_html( $active_cat['name'] ); ?> Suits
				</h2>
				<span class="jt-shop-count">
					<?php if ( $total_pages > 1 && $total_items > 0 ) : ?>
						Showing <strong><?php echo esc_html( $range_start . '–' . $range_end ); ?></strong> of <strong><?php echo esc_html( $total_items ); ?></strong> items
					<?php else : ?>
						<strong><?php echo esc_html( $total_items ); ?></strong> items
					<?php endif; ?>
				</span>
			</div>

			<form method="get" action="<?php echo esc_url( $active_cat['url'] ); ?>" style="display:flex;gap:10px;align-items:center;">
				<select name="orderby" onchange="this.form.submit()" class="jt-toolbar-select" aria-label="Sort collection">
					<option value="featured" <?php selected( $sort_by, 'featured' ); ?>>Default sorting</option>
					<option value="price" <?php selected( $sort_by, 'price' ); ?>>Price: Low to High</option>
					<option value="price-desc" <?php selected( $sort_by, 'price-desc' ); ?>>Price: High to Low</option>
				</select>
			</form>
		</div>

		<div class="jt-grid-4">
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
				$active_cat['url'],
				array(
					'orderby' => 'featured' !== $sort_by ? $sort_by : '',
				)
			);
		}
		?>
	</div>
</section>
<?php
get_footer();
