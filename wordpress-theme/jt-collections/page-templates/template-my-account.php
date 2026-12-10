<?php
/**
 * Template Name: JT My Account
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$phone = get_theme_mod( 'jt_contact_phone', '+92 334 8829157' );
$email = get_theme_mod( 'jt_contact_email', 'tayyabjavaid71@gmail.com' );
$user         = is_user_logged_in() ? wp_get_current_user() : null;
$page_media   = function_exists( 'jt_get_page_media_config' ) ? jt_get_page_media_config( 'my-account' ) : array();
$banner_style = function_exists( 'jt_get_page_banner_style' ) ? jt_get_page_banner_style( $page_media ) : '';
?>
<section class="jt-page-hero jt-has-corners" style="<?php echo esc_attr( $banner_style ); ?>">
	<?php echo jt_botanical_corner_svg( 'top-left', false ); ?>
	<?php echo jt_botanical_corner_svg( 'top-right', false ); ?>
	<div class="jt-container jt-rel-z" style="text-align:center;">
		<span class="jt-section-kicker">Customer Portal</span>
		<h1 class="jt-page-title"><?php echo esc_html( ! empty( $page_media['sectionHeading'] ) ? $page_media['sectionHeading'] : 'My Account' ); ?></h1>
		<p class="jt-page-subtitle" style="margin:0 auto;"><?php echo esc_html( ! empty( $page_media['description'] ) ? $page_media['description'] : 'Manage your orders, addresses, and saved wishlist items.' ); ?></p>
	</div>
</section>

<section class="jt-section">
	<div class="jt-container">
		<?php if ( class_exists( 'WooCommerce' ) && shortcode_exists( 'woocommerce_my_account' ) ) : ?>
			<div class="jt-prose-card jt-prose-wide" style="margin:0 auto;">
				<?php echo do_shortcode( '[woocommerce_my_account]' ); ?>
			</div>
		<?php else : ?>
			<div class="jt-account-grid">
				<aside class="jt-account-nav">
					<a href="<?php echo esc_url( home_url( '/my-account/' ) ); ?>" class="is-active">Dashboard</a>
					<a href="<?php echo esc_url( home_url( '/track-order/' ) ); ?>">Orders &amp; Tracking</a>
					<a href="<?php echo esc_url( home_url( '/wishlist/' ) ); ?>">My Wishlist</a>
					<a href="<?php echo esc_url( home_url( '/login/' ) ); ?>">Sign In / Register</a>
					<a href="<?php echo esc_url( home_url( '/forgot-password/' ) ); ?>">Forgot Password</a>
				</aside>
				<div class="jt-account-main">
					<div class="jt-account-welcome">
						<h2>Welcome, <?php echo esc_html( $user ? $user->display_name : 'JT Shopper' ); ?></h2>
						<p>Email: <?php echo esc_html( $user ? $user->user_email : $email ); ?> &middot; WhatsApp: <?php echo esc_html( $phone ); ?></p>
					</div>
					<div class="jt-grid-3 jt-stats-grid-3">
						<div class="jt-stat-card"><span>Recent Orders</span><strong>Active COD Support</strong></div>
						<div class="jt-stat-card"><span>Saved Wishlist</span><strong id="jt-acc-wish-count">0 Suits</strong></div>
						<div class="jt-stat-card"><span>Customer Care</span><strong><?php echo esc_html( $phone ); ?></strong></div>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
