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

<?php wp_footer(); ?>
</body>
</html>
