<?php
/**
 * Single Product Detail Template (/product/product-name/)
 *
 * Renders gallery switcher, price & stock availability, size & color variations,
 * Add to Cart and Buy Now actions, fabric specs, and related items.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$product_data = null;
$wc_product   = null;

if ( class_exists( 'WooCommerce' ) && is_singular( 'product' ) ) {
	global $post;
	$wc_product = wc_get_product( $post->ID );
	if ( $wc_product ) {
		$product_data = jt_normalize_wc_product( $wc_product );
	}
}

if ( ! $product_data ) {
	$slug         = sanitize_title( get_query_var( 'jt_product' ) );
	$product_data = $slug ? jt_get_starter_product_by_slug( $slug ) : null;
}

if ( ! $product_data ) {
	$all          = jt_get_catalog_products( array( 'limit' => 1 ) );
	$product_data = $all[0] ?? null;
}

if ( ! $product_data ) {
	echo '<div class="jt-container jt-section"><p>Product not found.</p></div>';
	get_footer();
	return;
}

$gallery = $product_data['image_urls'];
$related = jt_get_catalog_products( array( 'category' => $product_data['category_slug'], 'limit' => 4 ) );
$related = array_values(
	array_filter(
		$related,
		function ( $p ) use ( $product_data ) {
			return $p['slug'] !== $product_data['slug'];
		}
	)
);
?>
<section class="jt-section">
	<div class="jt-container">
		<nav class="jt-breadcrumb" aria-label="Breadcrumb" style="margin-bottom:28px;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
			<span>/</span>
			<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Shop</a>
			<span>/</span>
			<a href="<?php echo esc_url( home_url( '/product-category/' . $product_data['category_slug'] . '/' ) ); ?>">
				<?php echo esc_html( $product_data['category'] ); ?>
			</a>
			<span>/</span>
			<span><?php echo esc_html( $product_data['name'] ); ?></span>
		</nav>

		<div class="jt-single-grid">
			<!-- Gallery -->
			<div class="jt-single-gallery">
				<div class="jt-gallery-main">
					<img id="jt-main-product-img" src="<?php echo esc_url( $gallery[0] ); ?>" alt="<?php echo esc_attr( $product_data['name'] ); ?>" />
				</div>
				<?php if ( count( $gallery ) > 1 ) : ?>
					<div class="jt-gallery-thumbs">
						<?php foreach ( $gallery as $idx => $img_url ) : ?>
							<button type="button" class="jt-thumb-btn <?php echo 0 === $idx ? 'is-active' : ''; ?>" data-img="<?php echo esc_url( $img_url ); ?>">
								<img src="<?php echo esc_url( $img_url ); ?>" alt="" />
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<!-- Info & Variations -->
			<div class="jt-single-info">
				<div class="jt-single-badges">
					<span class="jt-section-kicker" style="margin:0;"><?php echo esc_html( $product_data['category'] ); ?> Collection</span>
					<span class="jt-badge <?php echo ! empty( $product_data['in_stock'] ) ? 'jt-badge-stock' : 'jt-badge-out'; ?>">
						<?php echo esc_html( $product_data['availability'] ); ?>
					</span>
				</div>

				<h1 class="jt-single-title"><?php echo esc_html( $product_data['name'] ); ?></h1>

				<div class="jt-single-rating-sku">
					<?php if ( ! empty( $product_data['rating'] ) ) : ?>
						<span class="jt-product-rating">&#9733; <?php echo esc_html( number_format( (float) $product_data['rating'], 1 ) ); ?> (<?php echo esc_html( $product_data['review_count'] ); ?> Reviews)</span>
					<?php endif; ?>
					<?php if ( ! empty( $product_data['sku'] ) ) : ?>
						<span class="jt-sku">SKU: <?php echo esc_html( $product_data['sku'] ); ?></span>
					<?php endif; ?>
				</div>

				<div class="jt-single-price">
					<span class="jt-price-current" style="font-size:1.75rem;"><?php echo esc_html( jt_format_pkr( $product_data['price'] ) ); ?></span>
					<?php if ( ! empty( $product_data['regular_price'] ) ) : ?>
						<span class="jt-price-old"><?php echo esc_html( jt_format_pkr( $product_data['regular_price'] ) ); ?></span>
					<?php endif; ?>
				</div>

				<p class="jt-single-desc"><?php echo esc_html( $product_data['description'] ); ?></p>

				<div class="jt-specs-box">
					<div><span>Fabric</span><strong><?php echo esc_html( $product_data['fabric'] ); ?></strong></div>
					<div><span>Brand</span><strong>JT Collections</strong></div>
					<div><span>Availability</span><strong><?php echo esc_html( $product_data['availability'] ); ?></strong></div>
					<div><span>Currency</span><strong><?php echo esc_html( $product_data['currency'] ); ?></strong></div>
				</div>

				<?php if ( $wc_product && class_exists( 'WooCommerce' ) ) : ?>
					<div class="jt-wc-native-cart">
						<?php woocommerce_template_single_add_to_cart(); ?>
						<?php if ( $wc_product->is_in_stock() && $wc_product->is_type( 'simple' ) ) : ?>
							<a href="<?php echo esc_url( add_query_arg( array( 'add-to-cart' => $wc_product->get_id(), 'jt_buy_now' => '1' ), home_url( '/checkout/' ) ) ); ?>" class="jt-btn jt-btn-gold" style="margin-top:12px;">
								Buy Now &rarr;
							</a>
						<?php endif; ?>
					</div>
				<?php else : ?>
					<!-- Interactive Size & Color Selection -->
					<form class="jt-variation-form" id="jt-single-order-form">
						<?php if ( ! empty( $product_data['sizes'] ) ) : ?>
							<div class="jt-var-group">
								<label>Select Size</label>
								<div class="jt-var-options" data-var-group="size">
									<?php foreach ( $product_data['sizes'] as $i => $size ) : ?>
										<button type="button" class="jt-var-btn <?php echo 0 === $i ? 'is-selected' : ''; ?>" data-value="<?php echo esc_attr( $size ); ?>">
											<?php echo esc_html( $size ); ?>
										</button>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $product_data['colors'] ) ) : ?>
							<div class="jt-var-group">
								<label>Select Color</label>
								<div class="jt-var-options" data-var-group="color">
									<?php foreach ( $product_data['colors'] as $i => $color ) : ?>
										<button type="button" class="jt-var-btn <?php echo 0 === $i ? 'is-selected' : ''; ?>" data-value="<?php echo esc_attr( $color ); ?>">
											<?php echo esc_html( $color ); ?>
										</button>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endif; ?>

						<div class="jt-single-cta-row">
							<?php if ( ! empty( $product_data['in_stock'] ) ) : ?>
								<button
									type="button"
									class="jt-btn jt-btn-primary jt-add-cart-trigger"
									data-product-slug="<?php echo esc_attr( $product_data['slug'] ); ?>"
									data-product-name="<?php echo esc_attr( $product_data['name'] ); ?>"
									data-product-price="<?php echo esc_attr( $product_data['price'] ); ?>"
									data-product-image="<?php echo esc_attr( $gallery[0] ); ?>"
								>
									Add to Cart
								</button>
								<button
									type="button"
									class="jt-btn jt-btn-gold jt-buy-now-trigger"
									data-product-slug="<?php echo esc_attr( $product_data['slug'] ); ?>"
									data-product-name="<?php echo esc_attr( $product_data['name'] ); ?>"
									data-product-price="<?php echo esc_attr( $product_data['price'] ); ?>"
									data-product-image="<?php echo esc_attr( $gallery[0] ); ?>"
								>
									Buy Now &rarr;
								</button>
							<?php else : ?>
								<button type="button" class="jt-btn jt-btn-disabled" disabled>Currently Out of Stock</button>
							<?php endif; ?>
						</div>
					</form>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( ! empty( $related ) ) : ?>
			<div style="margin-top:72px;">
				<div class="jt-section-head">
					<div>
						<span class="jt-section-kicker">More in <?php echo esc_html( $product_data['category'] ); ?></span>
						<h2 class="jt-section-title">You May Also Like</h2>
					</div>
				</div>
				<div class="jt-grid-4">
					<?php
					foreach ( array_slice( $related, 0, 4 ) as $rel ) {
						get_template_part( 'template-parts/product-card', null, array( 'product' => $rel ) );
					}
					?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
