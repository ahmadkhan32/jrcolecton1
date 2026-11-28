<?php
/**
 * Theme Footer
 *
 * Includes brand column and WordPress Appearance -> Menus footer columns
 * for Categories, Company, and Customer Support.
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
	<div class="jt-container jt-footer-grid">
		<div class="jt-footer-brand-col">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="jt-footer-logo-wrap">
				<img src="<?php echo esc_url( JT_THEME_URI . '/assets/images/logo.png' ); ?>" alt="JT Collections" class="jt-footer-logo" />
				<span>JT COLLECTIONS</span>
			</a>
			<p class="jt-footer-tagline">
				Your Identity, Our Design — Luxury women's clothing crafted in signature Khadar, Lelan, and Dhank seasonal collections.
			</p>
			<div class="jt-footer-contact">
				<span><?php echo esc_html( $email ); ?></span>
				<span><?php echo esc_html( $phone ); ?></span>
			</div>
			<?php
			if ( is_active_sidebar( 'jt-footer-brand' ) ) {
				dynamic_sidebar( 'jt-footer-brand' );
			}
			?>
		</div>

		<div>
			<h4 class="jt-footer-heading">Categories</h4>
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
					<li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">All Products</a></li>
					<li><a href="<?php echo esc_url( home_url( '/product-category/khadar/' ) ); ?>">Khadar</a></li>
					<li><a href="<?php echo esc_url( home_url( '/product-category/lelan/' ) ); ?>">Lelan</a></li>
					<li><a href="<?php echo esc_url( home_url( '/product-category/dhank/' ) ); ?>">Dhank</a></li>
					<li><a href="<?php echo esc_url( home_url( '/new-arrivals/' ) ); ?>">New Arrivals</a></li>
					<li><a href="<?php echo esc_url( home_url( '/best-sellers/' ) ); ?>">Best Sellers</a></li>
				</ul>
				<?php
			}
			?>
		</div>

		<div>
			<h4 class="jt-footer-heading">Company</h4>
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
					<li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a></li>
					<li><a href="<?php echo esc_url( home_url( '/our-story/' ) ); ?>">Our Story</a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact Us</a></li>
					<li><a href="<?php echo esc_url( home_url( '/my-account/' ) ); ?>">My Account</a></li>
				</ul>
				<?php
			}
			?>
		</div>

		<div>
			<h4 class="jt-footer-heading">Customer Support</h4>
			<?php
			if ( has_nav_menu( 'footer_support' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer_support',
						'menu_class'     => 'jt-footer-menu',
						'container'      => false,
						'depth'          => 1,
					)
				);
			} else {
				?>
				<ul class="jt-footer-menu">
					<li><a href="<?php echo esc_url( home_url( '/shipping-policy/' ) ); ?>">Shipping Policy</a></li>
					<li><a href="<?php echo esc_url( home_url( '/return-policy/' ) ); ?>">Return Policy</a></li>
					<li><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a></li>
					<li><a href="<?php echo esc_url( home_url( '/faqs/' ) ); ?>">FAQs</a></li>
				</ul>
				<?php
			}
			?>
		</div>
	</div>

	<div class="jt-footer-bottom">
		<div class="jt-container jt-footer-bottom-inner">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> JT Collections. All rights reserved. Luxury Fashion &amp; Clothing Ecommerce.</p>
			<div class="jt-footer-payments">
				<span>Cash on Delivery</span>
				<span>PKR Currency</span>
				<span>14-Day Returns</span>
			</div>
		</div>
	</div>
</footer>

<!-- Quick Cart Toast & Drawer (enhances non-WC fallback + quick feedback) -->
<div class="jt-toast" id="jt-toast" role="status" aria-live="polite" hidden></div>

<?php wp_footer(); ?>
</body>
</html>
