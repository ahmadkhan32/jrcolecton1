<?php
/**
 * Single Unstitched Product Detail Template (/product/product-slug/)
 *
 * Matches JT Collections React storefront product design:
 * Photos + Showcase Video Gallery + Zoom Lightbox, Color swatches,
 * Inline Quantity stepper + Add to Cart (opens Cart Drawer immediately) + Buy Now,
 * Comprehensive Unstitched Specifications + Spec tags + Trust bar,
 * Interactive Customer Reviews & Related Unstitched Suits.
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

$gallery    = ! empty( $product_data['image_urls'] ) ? $product_data['image_urls'] : array( JT_THEME_URI . '/assets/images/products/ap-1512-dhanak-ivory-blue.jpg' );
$video_url  = ! empty( $product_data['video_url'] ) ? $product_data['video_url'] : ( JT_THEME_URI . '/assets/videos/jt-fashion-showcase.mp4' );
$reviews    = ! empty( $product_data['reviews'] ) ? $product_data['reviews'] : jt_get_starter_reviews();
$colors     = ! empty( $product_data['colors'] ) ? $product_data['colors'] : array( 'As Shown' );
$specs_list = ! empty( $product_data['fabric_specs'] ) ? $product_data['fabric_specs'] : array( $product_data['pieces'], $product_data['fabric'], 'Custom Tailoring Ready' );
$wc_id      = ( $wc_product instanceof WC_Product ) ? $wc_product->get_id() : 0;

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
<section class="jt-section jt-single-section">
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
			<!-- Media Gallery (Pictures + Showcase Video + Lightbox Zoom) -->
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
						alt="<?php echo esc_attr( $product_data['code'] . ' — ' . $product_data['name'] ); ?>"
					/>

					<?php if ( count( $gallery ) > 1 ) : ?>
						<button type="button" id="jt-gallery-prev" class="jt-gallery-nav jt-gallery-prev" aria-label="Previous image">&lsaquo;</button>
						<button type="button" id="jt-gallery-next" class="jt-gallery-nav jt-gallery-next" aria-label="Next image">&rsaquo;</button>
					<?php endif; ?>

					<button
						type="button"
						id="jt-gallery-zoom-btn"
						class="jt-zoom-btn"
						aria-label="Zoom product image"
						data-gallery="<?php echo esc_attr( wp_json_encode( array_values( $gallery ) ) ); ?>"
					>
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 3 21 3 21 9"></polyline><polyline points="9 21 3 21 3 15"></polyline><line x1="21" y1="3" x2="14" y2="10"></line><line x1="3" y1="21" x2="10" y2="14"></line></svg>
					</button>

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
							data-index="<?php echo esc_attr( $idx ); ?>"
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

			<!-- Unstitched Details, Live Qty/Cart CRUD & Specifications -->
			<div class="jt-single-info">
				<div class="jt-single-badges">
					<span class="jt-badge jt-badge-new"><?php echo esc_html( $product_data['pieces'] ); ?></span>
					<span class="jt-badge jt-badge-cat"><?php echo esc_html( $product_data['category'] ); ?></span>
					<span class="jt-badge <?php echo ! empty( $product_data['in_stock'] ) ? 'jt-badge-stock' : 'jt-badge-out'; ?>">
						<?php echo esc_html( $product_data['availability'] ); ?>
					</span>
				</div>

				<h1 class="jt-single-title"><?php echo esc_html( $product_data['name'] ); ?></h1>

				<div class="jt-single-meta-row">
					<p class="jt-sku">
						Design Code: <strong><?php echo esc_html( $product_data['code'] ); ?></strong> &middot; Collection: <strong class="jt-collection-label"><?php echo esc_html( $product_data['collection'] ); ?></strong>
					</p>
					<a href="#jt-product-reviews" class="jt-badge jt-badge-rating">
						&#9733; <?php echo esc_html( number_format( $avg_rating, 1 ) ); ?> (<?php echo esc_html( count( $reviews ) ); ?> Reviews)
					</a>
				</div>

				<div class="jt-single-price jt-single-price-divider">
					<span class="jt-price-current jt-single-price-num"><?php echo esc_html( jt_format_pkr( $product_data['price'] ) ); ?></span>
					<?php if ( ! empty( $product_data['regular_price'] ) ) : ?>
						<span class="jt-price-old"><?php echo esc_html( jt_format_pkr( $product_data['regular_price'] ) ); ?></span>
					<?php endif; ?>
				</div>

				<p class="jt-single-desc"><?php echo esc_html( $product_data['description'] ); ?></p>

				<?php if ( ! empty( $colors ) ) : ?>
					<div class="jt-var-group">
						<label>Available Colors: <span id="jt-selected-color-name" class="jt-selected-color-text"><?php echo esc_html( $colors[0] ); ?></span></label>
						<div class="jt-var-options" data-var-group="color">
							<?php foreach ( $colors as $i => $color ) : ?>
								<button type="button" class="jt-var-btn <?php echo 0 === $i ? 'is-selected' : ''; ?>" data-value="<?php echo esc_attr( $color ); ?>">
									<span class="jt-color-check">&#10003;</span>
									<?php echo esc_html( $color ); ?>
								</button>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $product_data['in_stock'] ) && null !== $product_data['price'] ) : ?>
					<div class="jt-single-action-bar">
						<div class="jt-single-qty-pill" data-unit-price="<?php echo esc_attr( $product_data['price'] ); ?>">
							<button type="button" id="jt-single-qty-minus" aria-label="Decrease quantity">&minus;</button>
							<span id="jt-single-qty-val">1</span>
							<button type="button" id="jt-single-qty-plus" aria-label="Increase quantity">+</button>
						</div>

						<button
							type="button"
							id="jt-single-add-btn"
							class="jt-btn jt-btn-primary jt-add-cart-trigger"
							data-wc-id="<?php echo esc_attr( $wc_id ); ?>"
							data-product-id="<?php echo esc_attr( $wc_id ? $wc_id : $product_data['id'] ); ?>"
							data-product-code="<?php echo esc_attr( $product_data['code'] ); ?>"
							data-product-slug="<?php echo esc_attr( $product_data['slug'] ); ?>"
							data-product-name="<?php echo esc_attr( $product_data['name'] ); ?>"
							data-product-pieces="<?php echo esc_attr( $product_data['pieces'] ); ?>"
							data-product-price="<?php echo esc_attr( $product_data['price'] ); ?>"
							data-product-image="<?php echo esc_attr( $gallery[0] ); ?>"
							data-product-url="<?php echo esc_attr( $product_data['product_url'] ); ?>"
							data-single-source="1"
						>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path><path d="M3 6h18"></path><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
							Add to Cart &bull; <span id="jt-single-btn-total"><?php echo esc_html( jt_format_pkr( $product_data['price'] ) ); ?></span>
						</button>

						<button
							type="button"
							class="jt-btn jt-btn-gold jt-buy-now-trigger"
							data-product-id="<?php echo esc_attr( $wc_id ? $wc_id : $product_data['id'] ); ?>"
							data-product-code="<?php echo esc_attr( $product_data['code'] ); ?>"
							data-product-slug="<?php echo esc_attr( $product_data['slug'] ); ?>"
							data-product-name="<?php echo esc_attr( $product_data['name'] ); ?>"
							data-product-price="<?php echo esc_attr( $product_data['price'] ); ?>"
							data-product-image="<?php echo esc_attr( $gallery[0] ); ?>"
							data-product-color="<?php echo esc_attr( $colors[0] ?? 'As Shown' ); ?>"
							data-wc-id="<?php echo esc_attr( $wc_id ); ?>"
						>
							Buy Now &rarr;
						</button>
					</div>

					<div
						id="jt-in-bag-banner"
						class="jt-in-bag-banner"
						data-track-slug="<?php echo esc_attr( $product_data['slug'] ); ?>"
						hidden
					>
						<span id="jt-in-bag-text">Currently in your bag</span>
						<div class="jt-in-bag-links">
							<button type="button" class="jt-link-btn jt-open-drawer-btn">Open Cart Drawer &rarr;</button>
							<a href="<?php echo esc_url( function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' ) ); ?>">Checkout</a>
						</div>
					</div>
				<?php else : ?>
					<div style="margin-top:20px;margin-bottom:24px;">
						<a
							href="https://wa.me/923348829157?text=<?php echo rawurlencode( 'Hello JT Collections, I would like to inquire about unstitched suit ' . $product_data['code'] . ' (' . $product_data['name'] . ').' ); ?>"
							target="_blank"
							rel="noreferrer"
							class="jt-btn jt-btn-gold jt-btn-block"
						>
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
					<div class="jt-spec-pills">
						<?php foreach ( $specs_list as $spec ) : ?>
							<span class="jt-spec-pill"><?php echo esc_html( $spec ); ?></span>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="jt-trust-grid">
					<div class="jt-trust-card">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
						<span>Nationwide COD Delivery (2–4 Days)</span>
					</div>
					<div class="jt-trust-card">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="m9 12 2 2 4-4"></path></svg>
						<span>14-Day Unstitched Fabric Exchange</span>
					</div>
				</div>

				<?php
				$p_phone  = get_theme_mod( 'jt_contact_phone', '+92 334 8829157' );
				$p_digits = preg_replace( '/\D+/', '', $p_phone );
				$p_email  = get_theme_mod( 'jt_contact_email', 'tayyabjavaid71@gmail.com' );
				?>
				<div class="jt-product-support-bar">
					<a href="<?php echo esc_url( 'https://wa.me/' . ( $p_digits ? $p_digits : '923348829157' ) . '?text=' . rawurlencode( 'Hello JT Collections, I want to ask about ' . $product_data['code'] . ' (' . $product_data['name'] . ').' ) ); ?>" target="_blank" rel="noreferrer" class="jt-support-wa">
						WhatsApp: <?php echo esc_html( $p_phone ); ?>
					</a>
					<a href="<?php echo esc_url( 'mailto:' . $p_email ); ?>" class="jt-support-email">
						<?php echo esc_html( $p_email ); ?>
					</a>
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
								<input type="text" name="author" required placeholder="e.g. Sana Tariq" />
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
						<h2 class="jt-section-title">Related <?php echo esc_html( $product_data['category'] ); ?> Unstitched Suits</h2>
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
