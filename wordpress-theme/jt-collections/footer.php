<?php
/**
 * Theme Footer
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$phone = get_theme_mod( 'jt_contact_phone', '+92 300 1234567' );
$email = get_theme_mod( 'jt_contact_email', 'concierge@jtcolections.com' );
?>
</main>

<footer class="jt-site-footer">
	<div class="jt-container jt-footer-grid jt-footer-grid-3">
		<div class="jt-footer-brand-col">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="jt-footer-logo-wrap">
				<img src="<?php echo esc_url( JT_THEME_URI . '/assets/images/logo.png' ); ?>" alt="JT Collections" class="jt-footer-logo" />
				<span>JT COLLECTIONS</span>
			</a>
			<p class="jt-footer-tagline">
				Your Identity, Our Design — Unstitched 2-piece &amp; 3-piece women's clothing in Dhanak, Khaddar, Linen, and Karandi.
			</p>
			<div class="jt-footer-contact">
				<span>WhatsApp: <?php echo esc_html( $phone ); ?></span>
				<span>Email: <?php echo esc_html( $email ); ?></span>
			</div>
		</div>

		<div>
			<h4 class="jt-footer-heading">Unstitched Collections</h4>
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
					<li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">All Unstitched Suits</a></li>
					<li><a href="<?php echo esc_url( home_url( '/product-category/dhanak/' ) ); ?>">Dhanak Collection</a></li>
					<li><a href="<?php echo esc_url( home_url( '/product-category/khaddar/' ) ); ?>">Khaddar Collection</a></li>
					<li><a href="<?php echo esc_url( home_url( '/product-category/linen/' ) ); ?>">Linen Collection</a></li>
					<li><a href="<?php echo esc_url( home_url( '/product-category/karandi/' ) ); ?>">Karandi &amp; Winter</a></li>
				</ul>
				<?php
			}
			?>
		</div>

		<div>
			<h4 class="jt-footer-heading">Store &amp; Orders</h4>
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
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
					<li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Shop</a></li>
					<li><a href="<?php echo esc_url( home_url( '/cart/' ) ); ?>">Cart</a></li>
					<li><a href="<?php echo esc_url( home_url( '/checkout/' ) ); ?>">Checkout</a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact &amp; WhatsApp</a></li>
				</ul>
				<?php
			}
			?>
		</div>
	</div>

	<div class="jt-footer-bottom">
		<div class="jt-container jt-footer-bottom-inner">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> JT Collections — All Unstitched Clothing. All rights reserved.</p>
			<div class="jt-footer-payments">
				<span>Cash on Delivery</span>
				<span>PKR Pricing</span>
				<span>Unstitched 2PC &amp; 3PC</span>
			</div>
		</div>
	</div>
</footer>

<div class="jt-toast" id="jt-toast" role="status" aria-live="polite" hidden></div>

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
						<input type="tel" name="phone" id="jt-qb-phone" required placeholder="0300-1234567 or +92 300 1234567" />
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
				<h4 id="jt-qb-success-title" style="font-family:'Cormorant Garamond',serif;font-size:1.9rem;margin:4px 0 8px;">Thank You!</h4>
				<p id="jt-qb-success-desc" style="font-size:14px;color:#52525b;margin:0 0 18px;"></p>
				<button type="button" id="jt-qb-done-btn" class="jt-btn jt-btn-primary jt-btn-block">Continue Shopping</button>
			</div>
		</div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
