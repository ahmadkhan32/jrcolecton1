<?php
/**
 * Theme Header
 *
 * Renders announcement bar, JT Collections logo, WordPress Appearance -> Menus
 * primary desktop menu with dropdown support, cart indicator, and responsive
 * expandable mobile drawer.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$announcement = get_theme_mod(
	'jt_announcement_text',
	'Free Nationwide Delivery Above PKR 5,000 • New Khadar, Lelan & Dhank Luxury Suits Live Now'
);
$cart_url     = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
$account_url  = function_exists( 'wc_get_page_permalink' ) && wc_get_page_id( 'myaccount' ) > 0
	? get_permalink( wc_get_page_id( 'myaccount' ) )
	: home_url( '/my-account/' );
$cart_count   = ( class_exists( 'WooCommerce' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#jt-main"><?php esc_html_e( 'Skip to content', 'jt-collections' ); ?></a>

<div class="jt-announcement-bar">
	<div class="jt-container">
		<span><?php echo esc_html( $announcement ); ?></span>
	</div>
</div>

<header class="jt-site-header" id="jt-site-header">
	<div class="jt-container jt-header-inner">
		<!-- Brand -->
		<div class="jt-brand">
			<?php if ( has_custom_logo() ) : ?>
				<div class="jt-custom-logo"><?php the_custom_logo(); ?></div>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="jt-brand-link" rel="home">
					<img src="<?php echo esc_url( JT_THEME_URI . '/assets/images/logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="jt-brand-logo" />
					<span class="jt-brand-text">
						<strong>JT COLLECTIONS</strong>
						<small>Your Identity, Our Design</small>
					</span>
				</a>
			<?php endif; ?>
		</div>

		<!-- Primary WordPress Appearance Menu -->
		<nav class="jt-desktop-nav" aria-label="<?php esc_attr_e( 'Primary Menu', 'jt-collections' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_class'     => 'jt-nav-menu',
						'container'      => false,
						'walker'         => new JT_Desktop_Nav_Walker(),
						'fallback_cb'    => 'jt_primary_menu_fallback',
					)
				);
			} else {
				jt_primary_menu_fallback();
			}
			?>
		</nav>

		<!-- Header Utilities -->
		<div class="jt-header-actions">
			<button type="button" class="jt-icon-btn" id="jt-search-toggle" aria-label="<?php esc_attr_e( 'Search products', 'jt-collections' ); ?>" aria-expanded="false">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
			</button>

			<a href="<?php echo esc_url( $account_url ); ?>" class="jt-icon-btn jt-hide-xs" aria-label="<?php esc_attr_e( 'My Account', 'jt-collections' ); ?>">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
			</a>

			<a href="<?php echo esc_url( $cart_url ); ?>" class="jt-cart-pill" id="jt-cart-link" aria-label="<?php esc_attr_e( 'Shopping Cart', 'jt-collections' ); ?>">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path><path d="M3 6h18"></path><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
				<span class="jt-cart-label">Cart</span>
				<span class="jt-cart-count" id="jt-header-cart-count"><?php echo esc_html( $cart_count ); ?></span>
			</a>

			<button type="button" class="jt-mobile-toggle" id="jt-mobile-menu-toggle" aria-label="<?php esc_attr_e( 'Open Menu', 'jt-collections' ); ?>" aria-expanded="false" aria-controls="jt-mobile-drawer">
				<span></span><span></span><span></span>
			</button>
		</div>
	</div>

	<!-- Expandable Search Bar -->
	<div class="jt-search-bar" id="jt-search-bar" hidden>
		<div class="jt-container">
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-search-form">
				<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Search Khadar, Lelan, Dhank suits..." aria-label="Search clothing catalog" />
				<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<input type="hidden" name="post_type" value="product" />
				<?php endif; ?>
				<button type="submit" class="jt-btn jt-btn-primary jt-btn-sm">Search</button>
			</form>
		</div>
	</div>
</header>

<!-- Mobile Drawer Navigation (supports expandable dropdowns) -->
<div class="jt-mobile-overlay" id="jt-mobile-overlay" hidden></div>
<aside class="jt-mobile-drawer" id="jt-mobile-drawer" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'jt-collections' ); ?>" hidden>
	<div class="jt-mobile-drawer-head">
		<span class="jt-mobile-brand">JT COLLECTIONS</span>
		<button type="button" class="jt-mobile-close" id="jt-mobile-menu-close" aria-label="<?php esc_attr_e( 'Close Menu', 'jt-collections' ); ?>">&times;</button>
	</div>
	<nav class="jt-mobile-nav">
		<?php
		$mobile_loc = has_nav_menu( 'mobile' ) ? 'mobile' : ( has_nav_menu( 'primary' ) ? 'primary' : '' );
		if ( $mobile_loc ) {
			wp_nav_menu(
				array(
					'theme_location' => $mobile_loc,
					'menu_class'     => 'jt-mobile-menu',
					'container'      => false,
					'walker'         => new JT_Mobile_Nav_Walker(),
					'fallback_cb'    => 'jt_mobile_menu_fallback',
				)
			);
		} else {
			jt_mobile_menu_fallback();
		}
		?>
	</nav>
	<div class="jt-mobile-drawer-foot">
		<a href="<?php echo esc_url( $cart_url ); ?>" class="jt-btn jt-btn-primary jt-btn-block">View Cart</a>
		<a href="<?php echo esc_url( $account_url ); ?>" class="jt-btn jt-btn-outline jt-btn-block">My Account</a>
	</div>
</aside>

<main id="jt-main" class="jt-site-main">
