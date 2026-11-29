<?php
/**
 * Single Unstitched Product Detail Template (/product/product-slug/)
 *
 * Includes Photos + Showcase Video Gallery, original & sale prices, fabric & collection,
 * shirt/trouser/dupatta details, embroidery & printing specs, colors,
 * care instructions, Add to Cart, Buy Now, Customer Reviews & Ratings, and related products.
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
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			global $post, $product;
			if ( function_exists( 'wc_setup_product_data' ) && $post ) {
				wc_setup_product_data( $post );
			}
			$wc_product = ( isset( $post->ID ) && function_exists( 'wc_get_product' ) ) ? wc_get_product( $post->ID ) : null;
			if ( $wc_product instanceof WC_Product ) {
				$product      = $wc_product;
				$product_data = jt_normalize_wc_product( $wc_product );
			}
		}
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

$gallery   = ! empty( $product_data['image_urls'] ) ? $product_data['image_urls'] : array( JT_THEME_URI . '/assets/images/products/ap-1512-dhanak-ivory-blue.jpg' );
$video_url = ! empty( $product_data['video_url'] ) ? $product_data['video_url'] : ( JT_THEME_URI . '/assets/videos/jt-fashion-showcase.mp4' );
$reviews   = ! empty( $product_data['reviews'] ) ? $product_data['reviews'] : jt_get_starter_reviews();

$rating_sum = 0;
foreach ( $reviews as $rev ) {
	$rating_sum += (int) ( $rev['rating'] ?? 5 );
}
$avg_rating = count( $reviews ) > 0 ? round( $rating_sum / count( $reviews ), 1 ) : 5.0;

$related = jt_get_catalog_products( array( 'category' => $product_data['category_slug'], 'limit' => 5 ) );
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
			<span><?php echo esc_html( $product_data['code'] ); ?></span>
		</nav>

		<div class="jt-single-grid">
			<!-- Media Gallery (Pictures + Showcase Video) -->
			<div class="jt-single-gallery">
				<div class="jt-gallery-main jt-portrait-contain">
					<div class="jt-media-tabs">
						<button type="button" class="jt-media-tab is-active" data-media-mode="image">
							Photos (<?php echo esc_html( count( $gallery ) ); ?>)
						</button>
						<button type="button" class="jt-media-tab" data-media-mode="video">
							&#9654; Video
						</button>
					</div>

					<img
						id="jt-main-product-img"
						src="<?php echo esc_url( $gallery[0] ); ?>"
						alt="<?php echo esc_attr( $product_data['name'] ); ?>"
					/>

					<div id="jt-main-video-wrap" class="jt-video-wrap" hidden>
						<video
							id="jt-main-product-video"
							src="<?php echo esc_url( $video_url ); ?>"
							poster="<?php echo esc_url( $gallery[0] ); ?>"
							controls
							playsinline
							preload="metadata"
						></video>
					</div>
				</div>

				<div class="jt-gallery-thumbs">
					<?php foreach ( $gallery as $idx => $img_url ) : ?>
						<button
							type="button"
							class="jt-thumb-btn <?php echo 0 === $idx ? 'is-active' : ''; ?>"
							data-img="<?php echo esc_url( $img_url ); ?>"
						>
							<img src="<?php echo esc_url( $img_url ); ?>" alt="" />
						</button>
					<?php endforeach; ?>

					<button type="button" class="jt-thumb-btn jt-video-thumb-btn" data-media-mode="video">
						<span class="jt-video-play-icon">&#9654;</span>
						<span>Collection<br />Video</span>
					</button>
				</div>
			</div>

			<!-- Unstitched Details & Order Actions -->
			<div class="jt-single-info">
				<div class="jt-single-badges">
					<span class="jt-badge jt-badge-new"><?php echo esc_html( $product_data['pieces'] ); ?></span>
					<span class="jt-badge <?php echo ! empty( $product_data['in_stock'] ) ? 'jt-badge-stock' : 'jt-badge-out'; ?>">
						<?php echo esc_html( $product_data['availability'] ); ?>
					</span>
					<a href="#jt-product-reviews" class="jt-badge jt-badge-rating">
						&#9733; <?php echo esc_html( number_format( $avg_rating, 1 ) ); ?> (<?php echo esc_html( count( $reviews ) ); ?> Reviews)
					</a>
				</div>

				<h1 class="jt-single-title"><?php echo esc_html( $product_data['name'] ); ?></h1>
				<p class="jt-sku" style="margin-bottom:14px;">
					Design Code: <strong><?php echo esc_html( $product_data['code'] ); ?></strong> &middot; Collection: <strong><?php echo esc_html( $product_data['collection'] ); ?></strong>
				</p>

				<div class="jt-single-price">
					<span class="jt-price-current" style="font-size:1.85rem;"><?php echo esc_html( jt_format_pkr( $product_data['price'] ) ); ?></span>
					<?php if ( ! empty( $product_data['regular_price'] ) ) : ?>
						<span class="jt-price-old"><?php echo esc_html( jt_format_pkr( $product_data['regular_price'] ) ); ?></span>
					<?php endif; ?>
				</div>

				<p class="jt-single-desc"><?php echo esc_html( $product_data['description'] ); ?></p>

				<?php if ( ! empty( $product_data['colors'] ) ) : ?>
					<div class="jt-var-group">
						<label>Available Colors</label>
						<div class="jt-var-options" data-var-group="color">
							<?php foreach ( $product_data['colors'] as $i => $color ) : ?>
								<button type="button" class="jt-var-btn <?php echo 0 === $i ? 'is-selected' : ''; ?>" data-value="<?php echo esc_attr( $color ); ?>">
									<?php echo esc_html( $color ); ?>
								</button>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( ( $wc_product instanceof WC_Product ) && class_exists( 'WooCommerce' ) ) : ?>
					<div class="jt-wc-native-cart">
						<?php
						if ( $wc_product->is_purchasable() && function_exists( 'woocommerce_template_single_add_to_cart' ) ) {
							woocommerce_template_single_add_to_cart();
						}
						?>
						<?php if ( $wc_product->is_in_stock() && $wc_product->is_type( 'simple' ) && null !== $product_data['price'] ) : ?>
							<button
								type="button"
								class="jt-btn jt-btn-gold jt-buy-now-trigger"
								style="margin-top:12px;"
								data-product-id="<?php echo esc_attr( $wc_product->get_id() ); ?>"
								data-product-code="<?php echo esc_attr( $product_data['code'] ); ?>"
								data-product-slug="<?php echo esc_attr( $product_data['slug'] ); ?>"
								data-product-name="<?php echo esc_attr( $product_data['name'] ); ?>"
								data-product-price="<?php echo esc_attr( $product_data['price'] ); ?>"
								data-product-image="<?php echo esc_attr( $gallery[0] ); ?>"
								data-product-color="<?php echo esc_attr( $product_data['colors'][0] ?? 'As Shown' ); ?>"
								data-wc-id="<?php echo esc_attr( $wc_product->get_id() ); ?>"
							>
								Quick Buy Now &rarr;
							</button>
						<?php endif; ?>
					</div>
				<?php elseif ( ! empty( $product_data['in_stock'] ) && null !== $product_data['price'] ) : ?>
					<div class="jt-single-cta-row">
						<button
							type="button"
							class="jt-btn jt-btn-primary jt-add-cart-trigger"
							data-product-code="<?php echo esc_attr( $product_data['code'] ); ?>"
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
							data-product-id="<?php echo esc_attr( $product_data['id'] ); ?>"
							data-product-code="<?php echo esc_attr( $product_data['code'] ); ?>"
							data-product-slug="<?php echo esc_attr( $product_data['slug'] ); ?>"
							data-product-name="<?php echo esc_attr( $product_data['name'] ); ?>"
							data-product-price="<?php echo esc_attr( $product_data['price'] ); ?>"
							data-product-image="<?php echo esc_attr( $gallery[0] ); ?>"
							data-product-color="<?php echo esc_attr( $product_data['colors'][0] ?? 'As Shown' ); ?>"
						>
							Quick Buy Now &rarr;
						</button>
					</div>
				<?php else : ?>
					<div style="margin-top:20px;">
						<a href="https://wa.me/923001234567" target="_blank" rel="noreferrer" class="jt-btn jt-btn-gold jt-btn-block">
							Order / Price Inquiry on WhatsApp
						</a>
					</div>
				<?php endif; ?>

				<!-- Full Unstitched Specifications -->
				<div class="jt-unstitched-specs">
					<h3>Unstitched Suit Specifications</h3>
					<dl class="jt-specs-dl">
						<div><dt>Fabric &amp; Type</dt><dd><?php echo esc_html( $product_data['fabric'] . ' — ' . $product_data['pieces'] ); ?></dd></div>
						<div><dt>Shirt Details</dt><dd><?php echo esc_html( $product_data['shirt_details'] ); ?></dd></div>
						<div><dt>Trouser Details</dt><dd><?php echo esc_html( $product_data['trouser_details'] ); ?></dd></div>
						<div><dt>Dupatta / Shawl</dt><dd><?php echo esc_html( $product_data['dupatta_details'] ); ?></dd></div>
						<div><dt>Embroidery</dt><dd><?php echo esc_html( $product_data['embroidery_details'] ); ?></dd></div>
						<div><dt>Printing</dt><dd><?php echo esc_html( $product_data['printing_details'] ); ?></dd></div>
						<div><dt>Care Instructions</dt><dd><?php echo esc_html( $product_data['care_instructions'] ); ?></dd></div>
					</dl>
				</div>
			</div>
		</div>

		<!-- Customer Reviews & Interactive Review Form -->
		<div id="jt-product-reviews" class="jt-reviews-section">
			<div class="jt-reviews-grid">
				<div>
					<span class="jt-section-kicker">Verified Buyer Feedback</span>
					<h2 class="jt-section-title">Customer Reviews (<span id="jt-review-count"><?php echo esc_html( count( $reviews ) ); ?></span>)</h2>

					<div class="jt-rating-summary">
						<div class="jt-rating-score">
							<strong><?php echo esc_html( number_format( $avg_rating, 1 ) ); ?></strong>
							<div class="jt-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
							<span>Out of 5.0</span>
						</div>
						<p>Verified quality ratings for unstitched embroidery, dye fastness, and winter weave.</p>
					</div>

					<form
						id="jt-product-review-form"
						class="jt-review-form"
						data-review-endpoint="<?php echo esc_url( rest_url( 'jt/v1/products/' . $product_data['slug'] . '/reviews' ) ); ?>"
					>
						<h3>Write a Review</h3>
						<div class="jt-form-row">
							<label>
								Your Name *
								<input type="text" name="author" required placeholder="e.g. Ayesha Khan" />
							</label>
							<label>
								City
								<input type="text" name="city" placeholder="e.g. Lahore" />
							</label>
						</div>
						<label>
							Rating
							<select name="rating">
								<option value="5">5 Stars — Excellent Quality</option>
								<option value="4">4 Stars — Very Good</option>
								<option value="3">3 Stars — Good</option>
								<option value="2">2 Stars — Fair</option>
								<option value="1">1 Star — Needs Improvement</option>
							</select>
						</label>
						<label>
							Your Review *
							<textarea name="comment" rows="3" required placeholder="Share feedback about embroidery, stitching fabric quality &amp; colors..."></textarea>
						</label>
						<button type="submit" class="jt-btn jt-btn-primary">Submit Review</button>
					</form>
				</div>

				<div id="jt-reviews-list" class="jt-reviews-list">
					<?php foreach ( $reviews as $rev ) : ?>
						<article class="jt-review-card">
							<div class="jt-review-head">
								<div>
									<strong><?php echo esc_html( $rev['author'] ); ?></strong>
									<span class="jt-verified-pill">Verified Buyer</span>
									<div class="jt-review-meta">
										<?php echo ! empty( $rev['city'] ) ? esc_html( $rev['city'] . ' · ' ) : ''; ?>
										<?php echo esc_html( $rev['date'] ); ?>
									</div>
								</div>
								<div class="jt-stars" aria-label="<?php echo esc_attr( $rev['rating'] ); ?> out of 5 stars">
									<?php echo esc_html( str_repeat( '★', (int) $rev['rating'] ) . str_repeat( '☆', max( 0, 5 - (int) $rev['rating'] ) ) ); ?>
								</div>
							</div>
							<p><?php echo esc_html( $rev['comment'] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</div>

		<?php if ( ! empty( $related ) ) : ?>
			<div style="margin-top:72px;">
				<div class="jt-section-head">
					<div>
						<span class="jt-section-kicker">More in <?php echo esc_html( $product_data['category'] ); ?></span>
						<h2 class="jt-section-title">Related Unstitched Suits</h2>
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
