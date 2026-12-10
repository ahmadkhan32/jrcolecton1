<?php
/**
 * Product Card Template Part — Unstitched Suits + Wishlist Toggle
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

$img_main      = $product['image_urls'][0];
$in_stock      = ! empty( $product['in_stock'] );
$price         = $product['price'];
$regular_price = $product['regular_price'] ?? null;

$wc_product_id = ! empty( $product['wc_product'] ) ? $product['id'] : 0;
$add_cart_url  = $wc_product_id ? add_query_arg( 'add-to-cart', $wc_product_id, $product['product_url'] ) : $product['product_url'];
$buy_now_url   = $wc_product_id
	? add_query_arg( array( 'add-to-cart' => $wc_product_id, 'jt_buy_now' => '1' ), home_url( '/checkout/' ) )
	: add_query_arg( 'buy_now', $product['slug'], home_url( '/checkout/' ) );
?>
<article class="jt-product-card">
	<div class="jt-product-media jt-portrait-contain">
		<a href="<?php echo esc_url( $product['product_url'] ); ?>" class="jt-product-img-wrap">
			<img src="<?php echo esc_url( $img_main ); ?>" alt="<?php echo esc_attr( $product['code'] . ' - ' . $product['name'] ); ?>" loading="lazy" />
			<?php if ( count( $product['image_urls'] ) > 1 ) : ?>
				<img src="<?php echo esc_url( $product['image_urls'][1] ); ?>" alt="" class="jt-product-hover-img" loading="lazy" />
			<?php endif; ?>
		</a>
		<div class="jt-product-badges">
			<span class="jt-badge jt-badge-new"><?php echo esc_html( $product['pieces'] ?? '3-Piece Unstitched' ); ?></span>
			<?php if ( count( $product['image_urls'] ) > 1 ) : ?>
				<span class="jt-badge jt-badge-photos"><?php echo esc_html( count( $product['image_urls'] ) ); ?> Photos</span>
			<?php endif; ?>
		</div>
		<button
			type="button"
			class="jt-wishlist-btn jt-card-wish"
			data-wishlist-slug="<?php echo esc_attr( $product['slug'] ); ?>"
			aria-label="Save to wishlist"
		>
			<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path></svg>
		</button>
	</div>

	<div class="jt-product-body">
		<div class="jt-product-meta-row">
			<a href="<?php echo esc_url( home_url( '/product-category/' . $product['category_slug'] . '/' ) ); ?>" class="jt-product-cat">
				<?php echo esc_html( $product['category'] ); ?>
			</a>
			<span class="jt-sku"><?php echo esc_html( $product['code'] ?? '' ); ?></span>
		</div>

		<h3 class="jt-product-title">
			<a href="<?php echo esc_url( $product['product_url'] ); ?>">
				<?php echo esc_html( $product['name'] ); ?>
			</a>
		</h3>

		<p class="jt-product-fabric"><?php echo esc_html( $product['fabric'] ); ?></p>

		<div class="jt-product-price-row">
			<span class="jt-price-current"><?php echo esc_html( jt_format_pkr( $price ) ); ?></span>
			<?php if ( $regular_price && $price && $regular_price > $price ) : ?>
				<span class="jt-price-old"><?php echo esc_html( jt_format_pkr( $regular_price ) ); ?></span>
			<?php endif; ?>
		</div>

		<div class="jt-product-actions">
			<?php if ( $in_stock && null !== $price ) : ?>
				<a
					href="<?php echo esc_url( $add_cart_url ); ?>"
					class="jt-btn jt-btn-gold jt-btn-sm jt-add-cart-trigger"
					data-product-id="<?php echo esc_attr( $product['id'] ); ?>"
					data-product-code="<?php echo esc_attr( $product['code'] ?? '' ); ?>"
					data-product-slug="<?php echo esc_attr( $product['slug'] ); ?>"
					data-product-name="<?php echo esc_attr( $product['name'] ); ?>"
					data-product-pieces="<?php echo esc_attr( $product['pieces'] ?? '3-Piece Unstitched' ); ?>"
					data-product-price="<?php echo esc_attr( $price ); ?>"
					data-product-image="<?php echo esc_attr( $img_main ); ?>"
					data-product-color="<?php echo esc_attr( $product['colors'][0] ?? 'As Shown' ); ?>"
					data-product-url="<?php echo esc_attr( $product['product_url'] ); ?>"
					data-wc-id="<?php echo esc_attr( $wc_product_id ); ?>"
				>
					Add to Cart
				</a>
				<a
					href="<?php echo esc_url( $buy_now_url ); ?>"
					class="jt-btn jt-btn-outline jt-btn-sm jt-buy-now-trigger"
					data-product-id="<?php echo esc_attr( $product['id'] ); ?>"
					data-product-code="<?php echo esc_attr( $product['code'] ?? '' ); ?>"
					data-product-slug="<?php echo esc_attr( $product['slug'] ); ?>"
					data-product-name="<?php echo esc_attr( $product['name'] ); ?>"
					data-product-price="<?php echo esc_attr( $price ); ?>"
					data-product-image="<?php echo esc_attr( $img_main ); ?>"
					data-product-color="<?php echo esc_attr( $product['colors'][0] ?? 'As Shown' ); ?>"
					data-wc-id="<?php echo esc_attr( $wc_product_id ); ?>"
				>
					Buy Now
				</a>
			<?php else : ?>
				<a
					href="https://wa.me/923348829157"
					target="_blank"
					rel="noreferrer"
					class="jt-btn jt-btn-gold jt-btn-sm"
					style="grid-column: span 2;"
				>
					WhatsApp for Price
				</a>
			<?php endif; ?>
		</div>
	</div>
</article>
