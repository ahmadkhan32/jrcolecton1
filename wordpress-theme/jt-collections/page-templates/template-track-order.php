<?php
/**
 * Template Name: JT Track Order
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$phone        = get_theme_mod( 'jt_contact_phone', '+92 334 8829157' );
$page_media   = function_exists( 'jt_get_page_media_config' ) ? jt_get_page_media_config( 'track-order' ) : array();
$banner_style = function_exists( 'jt_get_page_banner_style' ) ? jt_get_page_banner_style( $page_media ) : '';
?>
<section class="jt-page-hero jt-has-corners" style="<?php echo esc_attr( $banner_style ); ?>">
	<?php echo jt_botanical_corner_svg( 'top-left', false ); ?>
	<?php echo jt_botanical_corner_svg( 'top-right', false ); ?>
	<div class="jt-container jt-rel-z" style="text-align:center;">
		<span class="jt-section-kicker">Nationwide Dispatch</span>
		<h1 class="jt-page-title"><?php echo esc_html( ! empty( $page_media['sectionHeading'] ) ? $page_media['sectionHeading'] : 'Track Your Order' ); ?></h1>
		<p class="jt-page-subtitle" style="margin:0 auto;"><?php echo esc_html( ! empty( $page_media['description'] ) ? $page_media['description'] : 'Enter your Order Number to view live dispatch status across Pakistan.' ); ?></p>
	</div>
</section>

<section class="jt-section">
	<div class="jt-container" style="max-width:780px;">
		<div class="jt-track-card">
			<form id="jt-track-order-form" data-track-endpoint="<?php echo esc_url( rest_url( 'jt/v1/orders/track' ) ); ?>">
				<label style="display:block;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;">
					Order Number *
					<div class="jt-track-input-row">
						<input type="text" id="jt-track-order-input" required value="JT-10025" placeholder="e.g. JT-10025 or WooCommerce Order #" />
						<button type="submit" class="jt-btn jt-btn-primary">Track Order</button>
					</div>
				</label>
			</form>

			<div id="jt-track-result-box" class="jt-track-result">
				<div class="jt-track-meta">
					<div>
						<span class="jt-section-kicker" style="font-size:10px;">Order Reference</span>
						<h3 id="jt-track-ref" style="margin:0;font-family:'Playfair Display',serif;font-size:1.6rem;">#JT-10025</h3>
						<p id="jt-track-recipient" style="margin:4px 0 0;font-size:12.5px;color:var(--jt-muted);">Ayesha Khan &middot; Lahore, Punjab</p>
					</div>
					<strong id="jt-track-total" style="font-size:1.15rem;color:var(--jt-primary-dark);">Rs. 5,500/-</strong>
				</div>

				<div class="jt-track-stepper" id="jt-track-stepper">
					<div class="jt-step is-done"><span>&#10003;</span><strong>Order Placed</strong><small>Received &amp; Confirmed</small></div>
					<div class="jt-step is-done"><span>&#10003;</span><strong>Shipped</strong><small>Dispatched from Lahore</small></div>
					<div class="jt-step is-done"><span>&#10003;</span><strong>Out for Delivery</strong><small>COD Rider En Route</small></div>
					<div class="jt-step"><span>4</span><strong>Delivered</strong><small>Parcel Completed</small></div>
				</div>

				<p style="margin:14px 0 0;font-size:12px;color:var(--jt-muted);">
					Need urgent courier support? WhatsApp <strong><?php echo esc_html( $phone ); ?></strong>.
				</p>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
