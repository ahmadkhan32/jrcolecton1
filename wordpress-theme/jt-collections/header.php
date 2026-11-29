<?php
/**
 * Theme Header
 *
 * Renders announcement bar, centered proportional JT Collections logo header,
 * dedicated WordPress Appearance -> Menus navigation bar directly under the logo row,
 * utilities (Search / Contact / Cart), and responsive expandable mobile drawer.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$announcement = get_theme_mod(
	'jt_announcement_text',
	'JT Collections · Unstitched Winter & Luxury Fabrics · Nationwide Cash on Delivery'
);
$phone        = get_theme_mod( 'jt_contact_phone', '+92 334 8829157' );
$wa_digits    = preg_replace( '/\D+/', '', $phone );
$email        = get_theme_mod( 'jt_contact_email', 'tayyabjavaid71@gmail.com' );
$cart_url     = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
$account_url  = home_url( '/contact/' );
$cart_count   = ( function_exists( 'WC' ) && WC() && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
	<?php /* Emergency inline logo-size cap — overrides Customizer & WP core */ ?>
	<style id="jt-logo-inline-override">
		/* Catch every selector WordPress or Customizer might inject */
		img.custom-logo,
		.custom-logo-link img,
		.jt-custom-logo img,
		.jt-custom-logo .custom-logo,
		.jt-site-header img.custom-logo,
		.jt-site-header .custom-logo-link img,
		header .custom-logo-link img,
		.site-branding img.custom-logo {
			height: 72px !important;
			max-height: 72px !important;
			width: auto !important;
			max-width: 220px !important;
			object-fit: contain !important;
			display: block !important;
			flex-shrink: 0 !important;
		}
		.jt-custom-logo,
		.jt-custom-logo .custom-logo-link,
		header .custom-logo-link {
			display: inline-flex !important;
			align-items: center !important;
			justify-content: center !important;
			max-height: 72px !important;
			overflow: hidden !important;
		}
		@media (max-width: 1024px) {
			img.custom-logo,
			.custom-logo-link img,
			.jt-custom-logo img,
			header .custom-logo-link img {
				height: 60px !important;
				max-height: 60px !important;
				max-width: 190px !important;
			}
		}
		@media (max-width: 640px) {
			img.custom-logo,
			.custom-logo-link img,
			.jt-custom-logo img,
			header .custom-logo-link img {
				height: 50px !important;
				max-height: 50px !important;
				max-width: 160px !important;
			}
		}
	</style>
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
	<!-- Top Brand Header Band: Left Utility / Mobile Toggle | Centered Logo | Right Actions -->
	<div class="jt-container jt-header-inner jt-header-top-grid">
		<div class="jt-header-left">
			<button type="button" class="jt-mobile-toggle" id="jt-mobile-menu-toggle" aria-label="<?php esc_attr_e( 'Open Menu', 'jt-collections' ); ?>" aria-expanded="false" aria-controls="jt-mobile-drawer">
				<span></span><span></span><span></span>
			</button>
			<a href="<?php echo esc_url( 'https://wa.me/' . ( $wa_digits ? $wa_digits : '923348829157' ) ); ?>" target="_blank" rel="noreferrer" class="jt-header-helpline">
				Pakistan COD &middot; <?php echo esc_html( $phone ); ?>
			</a>
		</div>

		<!-- Centered JT Collections Brand Logo -->
		<div class="jt-brand jt-brand-centered">
			<?php if ( has_custom_logo() ) : ?>
				<div class="jt-custom-logo"><?php the_custom_logo(); ?></div>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="jt-brand-link" rel="home" aria-label="<?php bloginfo( 'name' ); ?>">
					<img src="<?php echo esc_url( JT_THEME_URI . '/assets/images/logo.png' ); ?>" alt="JT Collections — Your Identity, Our Design" class="jt-brand-logo" />
				</a>
			<?php endif; ?>
		</div>

		<!-- Right Header Utilities -->
		<div class="jt-header-actions">
			<button type="button" class="jt-icon-btn" id="jt-search-toggle" aria-label="<?php esc_attr_e( 'Search products', 'jt-collections' ); ?>" aria-expanded="false">
				<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
			</button>

			<a href="<?php echo esc_url( $account_url ); ?>" class="jt-icon-btn jt-hide-xs" aria-label="<?php esc_attr_e( 'Contact', 'jt-collections' ); ?>">
				<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
			</a>

			<a href="<?php echo esc_url( $cart_url ); ?>" class="jt-cart-pill" id="jt-cart-link" aria-label="<?php esc_attr_e( 'Shopping Cart', 'jt-collections' ); ?>">
				<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path><path d="M3 6h18"></path><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
				<span class="jt-cart-label">Cart</span>
				<span class="jt-cart-count" id="jt-header-cart-count"><?php echo esc_html( $cart_count ); ?></span>
			</a>
		</div>
	</div>

	<!-- Primary Navigation Menu Bar directly under Logo Header Band -->
	<div class="jt-menubar-wrap">
		<div class="jt-container">
			<nav class="jt-desktop-nav jt-desktop-nav-centered" aria-label="<?php esc_attr_e( 'Primary Menu', 'jt-collections' ); ?>">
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
		</div>
	</div>

	<!-- Expandable Search Bar -->
	<div class="jt-search-bar" id="jt-search-bar" hidden>
		<div class="jt-container">
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-search-form">
				<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Search by code (AP-1512, D-6739), Dhanak, Khaddar, Linen..." aria-label="Search unstitched catalog" />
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
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="jt-mobile-logo-link">
			<?php if ( has_custom_logo() ) : ?>
				<span class="jt-custom-logo"><?php the_custom_logo(); ?></span>
			<?php else : ?>
				<img src="<?php echo esc_url( JT_THEME_URI . '/assets/images/logo.png' ); ?>" alt="JT Collections" class="jt-mobile-logo" />
			<?php endif; ?>
		</a>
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
		<a href="<?php echo esc_url( 'https://wa.me/' . ( $wa_digits ? $wa_digits : '923348829157' ) ); ?>" target="_blank" rel="noreferrer" class="jt-btn jt-btn-outline jt-btn-block">WhatsApp <?php echo esc_html( $phone ); ?></a>
		<a href="<?php echo esc_url( 'mailto:' . $email ); ?>" style="text-align:center;font-size:12px;font-weight:600;color:var(--jt-primary);"><?php echo esc_html( $email ); ?></a>
	</div>
</aside>

<main id="jt-main" class="jt-site-main">
