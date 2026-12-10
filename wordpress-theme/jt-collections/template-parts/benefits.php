<?php
/**
 * Dark Navy Service Benefits Band (Free Delivery, COD, Exchange, Support)
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$phone = get_theme_mod( 'jt_contact_phone', '+92 334 8829157' );
?>
<section class="jt-benefits-band">
	<div class="jt-container jt-grid-4 jt-benefits-grid-4">
		<div class="jt-benefit-item">
			<div class="jt-benefit-icon">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
			</div>
			<div>
				<h3>Free Delivery</h3>
				<p>All Over Pakistan (Rs. 5,000+)</p>
			</div>
		</div>

		<div class="jt-benefit-item">
			<div class="jt-benefit-icon">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="m9 12 2 2 4-4"></path></svg>
			</div>
			<div>
				<h3>Secure Payments</h3>
				<p>100% Verified Cash on Delivery</p>
			</div>
		</div>

		<div class="jt-benefit-item">
			<div class="jt-benefit-icon">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
			</div>
			<div>
				<h3>14-Day Exchange</h3>
				<p>Hassle-Free Unstitched Return</p>
			</div>
		</div>

		<div class="jt-benefit-item">
			<div class="jt-benefit-icon">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 18v-6a9 9 0 0 1 18 0v6"></path><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path></svg>
			</div>
			<div>
				<h3>Dedicated Support</h3>
				<p><?php echo esc_html( $phone ); ?></p>
			</div>
		</div>
	</div>
</section>
