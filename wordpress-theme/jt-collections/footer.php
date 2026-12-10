<?php
/**
 * Theme Footer — Dark Navy #071F35 Botanical 4-Column Footer + Cart Drawer + Modals
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$phone     = get_theme_mod( 'jt_contact_phone', '+92 334 8829157' );
$wa_digits = preg_replace( '/\D+/', '', $phone );
$wa_href   = 'https://wa.me/' . ( $wa_digits ? $wa_digits : '923348829157' );
$email     = get_theme_mod( 'jt_contact_email', 'tayyabjavaid71@gmail.com' );
?>
</main>

<footer class="jt-site-footer">
	<?php echo jt_botanical_corner_svg( 'bottom-left', true ); ?>
	<?php echo jt_botanical_corner_svg( 'bottom-right', true ); ?>

	<div class="jt-container jt-footer-grid">
		<div class="jt-footer-brand-col">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="jt-footer-logo-wrap" aria-label="JT Collections — Your Identity, Our Design">
				<img src="<?php echo esc_url( function_exists( 'jt_get_brand_logo_url' ) ? jt_get_brand_logo_url() : ( JT_THEME_URI . '/assets/images/logo.png' ) ); ?>" alt="JT Collections — Your Identity, Our Design" class="jt-footer-logo" />
				<span class="screen-reader-text">JT Collections — Your Identity, Our Design</span>
			</a>
			<p class="jt-footer-tagline">
				Premium Pakistani unstitched women's clothing in Dhanak, Khaddar, Linen, and Digital Karandi — woven for timeless elegance across every season.
			</p>
			<div class="jt-footer-contact">
				<a href="<?php echo esc_url( $wa_href ); ?>" target="_blank" rel="noreferrer">WhatsApp: <?php echo esc_html( $phone ); ?></a>
				<a href="<?php echo esc_url( 'mailto:' . $email ); ?>">Email: <?php echo esc_html( $email ); ?></a>
			</div>
		</div>

		<div>
			<h4 class="jt-footer-heading">Quick Links</h4>
			<?php
			if ( has_nav_menu( 'footer_categories' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer_categories',
						'menu_class'     => 'jt-footer-menu',
						'container'      => false,
						'depth'          => 1,
					)
				);
			} else {
				?>
				<ul class="jt-footer-menu">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
					<li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Shop</a></li>
					<li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a></li>
					<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog &amp; Tips</a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact Us</a></li>
				</ul>
				<?php
			}
			?>
		</div>

		<div>
			<h4 class="jt-footer-heading">Customer Care</h4>
			<?php
			if ( has_nav_menu( 'footer_company' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer_company',
						'menu_class'     => 'jt-footer-menu',
						'container'      => false,
						'depth'          => 1,
					)
				);
			} else {
				?>
				<ul class="jt-footer-menu">
					<li><a href="<?php echo esc_url( home_url( '/track-order/' ) ); ?>">Track Order</a></li>
					<li><a href="<?php echo esc_url( home_url( '/wishlist/' ) ); ?>">My Wishlist</a></li>
					<li><a href="<?php echo esc_url( home_url( '/my-account/' ) ); ?>">My Account</a></li>
					<li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">FAQ &amp; Care Guide</a></li>
					<li><a href="<?php echo esc_url( home_url( '/shipping-policy/' ) ); ?>">Shipping Policy</a></li>
					<li><a href="<?php echo esc_url( home_url( '/returns-policy/' ) ); ?>">Returns &amp; Exchange</a></li>
					<li><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a></li>
				</ul>
				<?php
			}
			?>
		</div>

		<div>
			<h4 class="jt-footer-heading">Newsletter</h4>
			<p class="jt-footer-news-desc">Subscribe to get updates on new arrivals and exclusive offers.</p>
			<form id="jt-newsletter-form" class="jt-footer-news-form">
				<input type="email" required placeholder="Your Email Address" aria-label="Newsletter Email" />
				<button type="submit" class="jt-btn jt-btn-gold jt-btn-sm">Subscribe</button>
			</form>
			<p id="jt-newsletter-feedback" class="jt-newsletter-feedback"></p>
		</div>
	</div>

	<div class="jt-footer-bottom">
		<div class="jt-container jt-footer-bottom-inner">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> JT Collections. All Rights Reserved.</p>
			<div class="jt-footer-payments">
				<span>Cash on Delivery</span>
				<span>PKR Pricing</span>
				<span>Unstitched 2PC &amp; 3PC</span>
			</div>
		</div>
	</div>
</footer>

<div class="jt-toast" id="jt-toast" role="status" aria-live="polite" hidden></div>

<!-- Slide-Over Cart Drawer (Immediate Add to Cart + Live Qty +/- CRUD + WooCommerce Sync) -->
<div class="jt-drawer-overlay" id="jt-cart-overlay" hidden></div>
<aside class="jt-cart-drawer" id="jt-cart-drawer" hidden role="dialog" aria-modal="true" aria-label="Shopping Bag Drawer">
	<div class="jt-drawer-head">
		<div class="jt-drawer-title-wrap">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path><path d="M3 6h18"></path><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
			<h3>Your Bag (<span id="jt-drawer-count">0</span>)</h3>
		</div>
		<div class="jt-drawer-head-actions">
			<button type="button" id="jt-drawer-clear" class="jt-drawer-clear-btn" hidden>Clear All</button>
			<button type="button" id="jt-drawer-close" class="jt-drawer-close-btn" aria-label="Close shopping bag">&times;</button>
		</div>
	</div>

	<div class="jt-drawer-ship">
		<p id="jt-drawer-ship-text">Add Rs. 5,000/- more for free delivery</p>
		<div class="jt-drawer-ship-track">
			<div id="jt-drawer-ship-bar" class="jt-drawer-ship-bar" style="width:0%;"></div>
		</div>
	</div>

	<div class="jt-drawer-items" id="jt-drawer-items"></div>

	<div class="jt-drawer-footer" id="jt-drawer-footer" hidden>
		<div class="jt-drawer-totals">
			<div>
				<span>Subtotal (<span id="jt-drawer-suit-label">0 suits</span>)</span>
				<strong id="jt-drawer-subtotal">Rs. 0/-</strong>
			</div>
			<div>
				<span>Nationwide COD Delivery</span>
				<strong id="jt-drawer-shipping" style="color:#047857;">FREE</strong>
			</div>
			<div class="jt-drawer-grand-row">
				<span>Estimated Total</span>
				<strong id="jt-drawer-total">Rs. 0/-</strong>
			</div>
		</div>
		<div class="jt-drawer-cta-grid">
			<a href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ); ?>" id="jt-drawer-view-cart" class="jt-btn jt-btn-outline">View Cart</a>
			<a href="<?php echo esc_url( function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' ) ); ?>" id="jt-drawer-checkout" class="jt-btn jt-btn-gold">Proceed to Checkout &rarr;</a>
		</div>
	</div>
</aside>

<!-- Fullscreen Product Image Zoom Lightbox -->
<div class="jt-zoom-modal" id="jt-zoom-modal" hidden role="dialog" aria-modal="true" aria-label="Zoomed Product View">
	<button type="button" id="jt-zoom-close" class="jt-zoom-close" aria-label="Close zoom">&times;</button>
	<button type="button" id="jt-zoom-prev" class="jt-zoom-nav jt-zoom-prev" aria-label="Previous image" hidden>&lsaquo;</button>
	<img id="jt-zoom-img" src="" alt="" />
	<button type="button" id="jt-zoom-next" class="jt-zoom-nav jt-zoom-next" aria-label="Next image" hidden>&rsaquo;</button>
</div>

<!-- Quick Buy Now Modal (Pakistan Cash on Delivery -> WooCommerce Orders) -->
<div class="jt-qb-overlay" id="jt-quick-buy-modal" hidden role="dialog" aria-modal="true" aria-label="Quick Buy Now Order">
	<div class="jt-qb-dialog" id="jt-qb-dialog">
		<div class="jt-qb-header">
			<div>
				<span class="jt-qb-kicker">Express Cash on Delivery</span>
				<h3 class="jt-qb-title">Quick Buy Now</h3>
			</div>
			<button type="button" class="jt-qb-close" id="jt-qb-close" aria-label="Close quick buy popup">&times;</button>
		</div>

		<div class="jt-qb-body">
			<div id="jt-qb-form-view">
				<div class="jt-qb-summary">
					<img id="jt-qb-img" src="" alt="" />
					<div class="jt-qb-summary-info">
						<span id="jt-qb-code" class="jt-qb-code"></span>
						<h4 id="jt-qb-name"></h4>
						<div class="jt-qb-price-qty">
							<strong id="jt-qb-unit-price"></strong>
							<div class="jt-qb-qty-ctrl">
								<button type="button" id="jt-qb-minus" aria-label="Decrease quantity">&minus;</button>
								<span id="jt-qb-qty">1</span>
								<button type="button" id="jt-qb-plus" aria-label="Increase quantity">+</button>
							</div>
						</div>
					</div>
				</div>

				<form id="jt-qb-form" class="jt-qb-form">
					<label>
						Full Name *
						<input type="text" name="customerName" required placeholder="e.g. Ayesha Khan" />
					</label>
					<label>
						Pakistani Phone Number *
						<input type="tel" name="phone" id="jt-qb-phone" required placeholder="0334-8829157 or +92 334 8829157" />
						<span class="jt-field-error" id="jt-qb-phone-error" hidden></span>
					</label>
					<div class="jt-form-row">
						<label>
							Select State / Province (Pakistan) *
							<select name="state" id="jt-qb-state" required></select>
						</label>
						<label>
							Select City *
							<select name="city" id="jt-qb-city" required></select>
						</label>
					</div>
					<label>
						Complete Delivery Address *
						<textarea name="address" rows="2" required placeholder="House No, Street, Block / Sector, Landmark"></textarea>
					</label>

					<div class="jt-qb-totals">
						<div><span>Delivery Fee</span><strong id="jt-qb-shipping">FREE</strong></div>
						<div class="jt-qb-total-row"><span>Total Payable (COD)</span><strong id="jt-qb-total">Rs. 0/-</strong></div>
					</div>

					<button type="submit" id="jt-qb-submit" class="jt-btn jt-btn-gold jt-btn-block">
						Confirm Order — Cash on Delivery
					</button>
				</form>
			</div>

			<div id="jt-qb-success-view" hidden style="text-align:center;padding:12px 0;">
				<div style="font-size:44px;color:#059669;line-height:1;">&#10004;</div>
				<span class="jt-section-kicker" style="margin-top:8px;">Order Placed Successfully</span>
				<h4 id="jt-qb-success-title" style="font-family:'Playfair Display',serif;font-size:1.9rem;margin:4px 0 8px;">Thank You!</h4>
				<p id="jt-qb-success-desc" style="font-size:14px;color:#52525b;margin:0 0 18px;"></p>
				<button type="button" id="jt-qb-done-btn" class="jt-btn jt-btn-primary jt-btn-block">Continue Shopping</button>
			</div>
		</div>
	</div>
</div>

<!-- Floating WhatsApp Button across all WordPress pages -->
<a
	href="<?php echo esc_url( $wa_href . '?text=' . rawurlencode( 'Hello JT Collections, I would like help ordering an unstitched suit.' ) ); ?>"
	target="_blank"
	rel="noreferrer"
	class="jt-wa-float"
	aria-label="WhatsApp <?php echo esc_attr( $phone ); ?>"
>
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path></svg>
	<span class="jt-wa-label">WhatsApp <?php echo esc_html( $phone ); ?></span>
</a>

<?php wp_footer(); ?>
</body>
</html>
