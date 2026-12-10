<?php
/**
 * Theme Header — Navy #071F35, Ivory #F8F3EA, Gold #C99A45, White #FFFFFF Redesign
 *
 * Renders top announcement bar, brand logo + centered Search + Account/Wishlist/Cart icons,
 * full-width Navy Navigation Bar + Track Order link, and expandable mobile drawer.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$announcement = get_theme_mod(
	'jt_announcement_text',
	'Free Delivery All Over Pakistan (Orders Rs. 5,000+)  |  14-Day Unstitched Fabric Exchange'
);
$phone        = get_theme_mod( 'jt_contact_phone', '+92 334 8829157' );
$wa_digits    = preg_replace( '/\D+/', '', $phone );
$email        = get_theme_mod( 'jt_contact_email', 'tayyabjavaid71@gmail.com' );
$cart_url     = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
$account_url  = function_exists( 'wc_get_page_permalink' ) && wc_get_page_id( 'myaccount' ) > 0
	? wc_get_page_permalink( 'myaccount' )
	: home_url( '/my-account/' );
$wishlist_url = home_url( '/wishlist/' );
$track_url    = home_url( '/track-order/' );
$cart_count   = ( function_exists( 'WC' ) && WC() && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="icon" type="image/png" href="<?php echo esc_url( JT_THEME_URI . '/assets/images/favicon.png' ); ?>" />
	<link rel="apple-touch-icon" href="<?php echo esc_url( JT_THEME_URI . '/assets/images/favicon.png' ); ?>" />
	<?php wp_head(); ?>
	<style id="jt-logo-inline-override">
		.jt-custom-logo,
		.jt-custom-logo .custom-logo-link,
		header .custom-logo-link {
			display: inline-flex !important;
			align-items: center !important;
			overflow: hidden !important;
		}
		@media (min-width: 1025px) {
			img.custom-logo,
			.custom-logo-link img,
			.jt-custom-logo img,
			.jt-site-header img.custom-logo,
			.jt-site-header .custom-logo-link img,
			header .custom-logo-link img,
			.jt-brand-logo-sm {
				height: 46px !important;
				max-height: 48px !important;
				width: auto !important;
				max-width: 195px !important;
				object-fit: contain !important;
				display: block !important;
				flex-shrink: 0 !important;
			}
			.jt-custom-logo,
			.jt-custom-logo .custom-logo-link,
			header .custom-logo-link {
				max-height: 48px !important;
			}
		}
	</style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#jt-main"><?php esc_html_e( 'Skip to content', 'jt-collections' ); ?></a>

<!-- Top Navy Utility Bar -->
<div class="jt-announcement-bar">
	<div class="jt-container jt-announcement-inner">
		<span><?php echo esc_html( $announcement ); ?></span>
		<span class="jt-announcement-contact">
			<a href="<?php echo esc_url( 'https://wa.me/' . ( $wa_digits ? $wa_digits : '923348829157' ) ); ?>" target="_blank" rel="noreferrer">
				WhatsApp: <?php echo esc_html( $phone ); ?>
			</a>
			&middot;
			<a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
		</span>
	</div>
</div>

<header class="jt-site-header" id="jt-site-header">
	<!-- Main White Header Row: Mobile Hamburger Left | Centered Logo | Search + Actions Right -->
	<div class="jt-container jt-header-inner jt-header-main-flex">
		<button type="button" class="jt-mobile-toggle" id="jt-mobile-menu-toggle" aria-label="<?php esc_attr_e( 'Open Menu', 'jt-collections' ); ?>" aria-expanded="false" aria-controls="jt-mobile-drawer">
			<span></span><span></span><span></span>
		</button>

		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="jt-brand-lockup" rel="home" aria-label="<?php bloginfo( 'name' ); ?>">
			<?php if ( ! get_theme_mod( 'jt_prefer_bundled_logo', false ) && has_custom_logo() ) : ?>
				<span class="jt-custom-logo"><?php the_custom_logo(); ?></span>
			<?php else : ?>
				<img src="<?php echo esc_url( JT_THEME_URI . '/assets/images/logo.png' ); ?>" alt="JT Collections — Your Identity, Our Design" class="jt-brand-logo-sm" />
			<?php endif; ?>
			<span class="screen-reader-text">JT Collections — Your Identity, Our Design</span>
		</a>

		<!-- Centered Search Form -->
		<form role="search" method="get" action="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-header-search">
			<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Search suits (AP-1512, D-6717, Dhanak, Khaddar)..." aria-label="Search unstitched catalog" />
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<input type="hidden" name="post_type" value="product" />
			<?php endif; ?>
			<button type="submit" class="jt-header-search-btn" aria-label="Search">
				<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
			</button>
		</form>

		<!-- Right Action Icons -->
		<div class="jt-header-actions">
			<a href="<?php echo esc_url( $account_url ); ?>" class="jt-icon-btn" aria-label="<?php esc_attr_e( 'My Account', 'jt-collections' ); ?>" title="My Account">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
			</a>

			<a href="<?php echo esc_url( $wishlist_url ); ?>" class="jt-icon-btn jt-wishlist-header-btn" aria-label="<?php esc_attr_e( 'Wishlist', 'jt-collections' ); ?>" title="My Wishlist">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path></svg>
				<span class="jt-wish-badge" id="jt-header-wishlist-count" hidden>0</span>
			</a>

			<a href="<?php echo esc_url( $cart_url ); ?>" class="jt-cart-pill" id="jt-cart-link" aria-label="<?php esc_attr_e( 'Shopping Cart', 'jt-collections' ); ?>">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path><path d="M3 6h18"></path><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
				<span class="jt-cart-label">Cart</span>
				<span class="jt-cart-count" id="jt-header-cart-count"><?php echo esc_html( $cart_count ); ?></span>
			</a>
		</div>
	</div>

	<!-- Dark Navy Navigation Menu Bar (Mathematically Centered Desktop Nav) -->
	<div class="jt-menubar-wrap">
		<div class="jt-container jt-menubar-flex">
			<div class="jt-menubar-spacer" aria-hidden="true"></div>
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

			<a href="<?php echo esc_url( $track_url ); ?>" class="jt-track-nav-pill">
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
				Track Order
			</a>
		</div>
	</div>

	<!-- Mobile Search Strip -->
	<div class="jt-mobile-search-bar">
		<div class="jt-container">
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-header-search jt-header-search-mobile">
				<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Search suit code or fabric..." />
				<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<input type="hidden" name="post_type" value="product" />
				<?php endif; ?>
				<button type="submit" class="jt-header-search-btn" aria-label="Search">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
				</button>
			</form>
		</div>
	</div>
</header>

<!-- Mobile Drawer Navigation -->
<div class="jt-mobile-overlay" id="jt-mobile-overlay" hidden></div>
<aside class="jt-mobile-drawer" id="jt-mobile-drawer" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'jt-collections' ); ?>" hidden>
	<div class="jt-mobile-drawer-head">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="jt-mobile-brand" aria-label="JT Collections Home">
			<img src="<?php echo esc_url( function_exists( 'jt_get_brand_logo_url' ) ? jt_get_brand_logo_url() : ( JT_THEME_URI . '/assets/images/logo.png' ) ); ?>" alt="JT Collections" class="jt-mobile-drawer-logo" />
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
		<ul class="jt-mobile-menu" style="margin-top:8px;border-top:1px solid var(--jt-border);padding-top:8px;">
			<li class="jt-mobile-item"><a href="<?php echo esc_url( $track_url ); ?>" class="jt-mobile-link">Track Order</a></li>
			<li class="jt-mobile-item"><a href="<?php echo esc_url( $wishlist_url ); ?>" class="jt-mobile-link">My Wishlist</a></li>
			<li class="jt-mobile-item"><a href="<?php echo esc_url( $account_url ); ?>" class="jt-mobile-link">My Account</a></li>
		</ul>
	</nav>
	<div class="jt-mobile-drawer-foot">
		<a href="<?php echo esc_url( $cart_url ); ?>" class="jt-btn jt-btn-primary jt-btn-block">View Cart</a>
		<a href="<?php echo esc_url( 'https://wa.me/' . ( $wa_digits ? $wa_digits : '923348829157' ) ); ?>" target="_blank" rel="noreferrer" class="jt-btn jt-btn-gold jt-btn-block">WhatsApp <?php echo esc_html( $phone ); ?></a>
		<a href="<?php echo esc_url( 'mailto:' . $email ); ?>" style="text-align:center;font-size:12px;font-weight:600;color:var(--jt-primary);"><?php echo esc_html( $email ); ?></a>
	</div>
</aside>

<main id="jt-main" class="jt-site-main">
