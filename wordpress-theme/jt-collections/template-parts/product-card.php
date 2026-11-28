<?php
/**
 * Product Card Template Part
 *
 * Displays product photo, category, name, rating, PKR price, availability,
 * Add to Cart and Buy Now actions.
 *
 * @package JT_Collections
 * @var array $args { product: array }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$product = $args['product'] ?? array();
if ( empty( $product ) ) {
	return;
}

$img_main      = $product['image_urls'][0] ?? ( JT_THEME_URI . '/assets/images/khadar/khadar-category.jpg' );
$in_stock      = ! empty( $product['in_stock'] );
$price         = $product['price'];
$regular_price = $product['regular_price'] ?? null;
$discount_pct  = ( $regular_price && $price && $regular_price > $price )
	? round( ( ( $regular_price - $price ) / $regular_price ) * 100 )
	: 0;

$wc_product_id = ! empty( $product['wc_product'] ) ? $product['id'] : 0;
$add_cart_url  = $wc_product_id ? add_query_arg( 'add-to-cart', $wc_product_id, $product['product_url'] ) : $product['product_url'];
$buy_now_url   = $wc_product_id
	? add_query_arg( array( 'add-to-cart' => $wc_product_id, 'jt_buy_now' => '1' ), home_url( '/checkout/' ) )
	: add_query_arg( 'buy_now', $product['slug'], home_url( '/checkout/' ) );
?>
<article class="jt-product-card">
	<div class="jt-product-media">
		<a href="<?php echo esc_url( $product['product_url'] ); ?>" class="jt-product-img-wrap">
			<img src="<?php echo esc_url( $img_main ); ?>" alt="<?php echo esc_attr( $product['name'] ); ?>" loading="lazy" />
		</a>
		<div class="jt-product-badges">
			<?php if ( $discount_pct > 0 ) : ?>
				<span class="jt-badge jt-badge-sale"><?php echo esc_html( $discount_pct ); ?>% OFF</span>
			<?php elseif ( ! empty( $product['is_new'] ) ) : ?>
				<span class="jt-badge jt-badge-new">New</span>
			<?php endif; ?>
			<span class="jt-badge <?php echo $in_stock ? 'jt-badge-stock' : 'jt-badge-out'; ?>">
				<?php echo esc_html( $product['availability'] ); ?>
			</span>
		</div>
	</div>

	<div class="jt-product-body">
		<div class="jt-product-meta-row">
			<a href="<?php echo esc_url( home_url( '/product-category/' . $product['category_slug'] . '/' ) ); ?>" class="jt-product-cat">
				<?php echo esc_html( $product['category'] ); ?>
			</a>
			<?php if ( ! empty( $product['rating'] ) ) : ?>
				<span class="jt-product-rating" title="Customer Rating">
					&#9733; <?php echo esc_html( number_format( (float) $product['rating'], 1 ) ); ?>
					<small>(<?php echo esc_html( $product['review_count'] ); ?>)</small>
				</span>
			<?php endif; ?>
		</div>

		<h3 class="jt-product-title">
			<a href="<?php echo esc_url( $product['product_url'] ); ?>">
				<?php echo esc_html( $product['name'] ); ?>
			</a>
		</h3>

		<p class="jt-product-fabric"><?php echo esc_html( $product['fabric'] ); ?></p>

		<div class="jt-product-price-row">
			<span class="jt-price-current"><?php echo esc_html( jt_format_pkr( $price ) ); ?></span>
			<?php if ( $regular_price && $regular_price > $price ) : ?>
				<span class="jt-price-old"><?php echo esc_html( jt_format_pkr( $regular_price ) ); ?></span>
			<?php endif; ?>
		</div>

		<div class="jt-product-actions">
			<?php if ( $in_stock ) : ?>
				<a
					href="<?php echo esc_url( $add_cart_url ); ?>"
					class="jt-btn jt-btn-primary jt-btn-sm jt-add-cart-trigger"
					data-product-slug="<?php echo esc_attr( $product['slug'] ); ?>"
					data-product-name="<?php echo esc_attr( $product['name'] ); ?>"
					data-product-price="<?php echo esc_attr( $price ); ?>"
					data-product-image="<?php echo esc_attr( $img_main ); ?>"
					data-wc-id="<?php echo esc_attr( $wc_product_id ); ?>"
				>
					Add to Cart
				</a>
				<a
					href="<?php echo esc_url( $buy_now_url ); ?>"
					class="jt-btn jt-btn-outline jt-btn-sm jt-buy-now-trigger"
					data-product-slug="<?php echo esc_attr( $product['slug'] ); ?>"
					data-product-name="<?php echo esc_attr( $product['name'] ); ?>"
					data-product-price="<?php echo esc_attr( $price ); ?>"
					data-product-image="<?php echo esc_attr( $img_main ); ?>"
					data-wc-id="<?php echo esc_attr( $wc_product_id ); ?>"
				>
					Buy Now
				</a>
			<?php else : ?>
				<button type="button" class="jt-btn jt-btn-disabled jt-btn-sm" disabled>
					Out of Stock
				</button>
			<?php endif; ?>
		</div>
	</div>
</article>
