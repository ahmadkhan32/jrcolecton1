<?php
/**
 * Shared Contact Section Markup (Used by page.php on /contact/ & template-contact.php)
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$c_phone  = get_theme_mod( 'jt_contact_phone', '+92 334 8829157' );
$c_digits = preg_replace( '/\D+/', '', $c_phone );
$c_email  = get_theme_mod( 'jt_contact_email', 'tayyabjavaid71@gmail.com' );
?>
<div class="jt-contact-layout">
	<div class="jt-contact-info-card">
		<div class="jt-contact-info-row">
			<span class="jt-contact-badge-icon">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
			</span>
			<div>
				<strong>Our Address</strong>
				<span>Lahore, Pakistan — Nationwide Cash on Delivery</span>
			</div>
		</div>

		<a href="<?php echo esc_url( 'mailto:' . $c_email ); ?>" class="jt-contact-info-row">
			<span class="jt-contact-badge-icon">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
			</span>
			<div>
				<strong>Email Us</strong>
				<span><?php echo esc_html( $c_email ); ?></span>
			</div>
		</a>

		<a href="<?php echo esc_url( 'tel:' . preg_replace( '/\s+/', '', $c_phone ) ); ?>" class="jt-contact-info-row">
			<span class="jt-contact-badge-icon">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
			</span>
			<div>
				<strong>Call Us</strong>
				<span><?php echo esc_html( $c_phone ); ?> (Mon–Sat, 10am–8pm PKT)</span>
			</div>
		</a>

		<a href="<?php echo esc_url( 'https://wa.me/' . ( $c_digits ? $c_digits : '923348829157' ) ); ?>" target="_blank" rel="noreferrer" class="jt-contact-wa-highlight">
			<div>
				<strong>WhatsApp Direct Orders</strong>
				<span><?php echo esc_html( $c_phone ); ?> &mdash; Instant suit photos &amp; COD orders</span>
			</div>
		</a>
	</div>

	<div class="jt-contact-form-card">
		<h2>Send us a Message</h2>
		<form class="jt-contact-form" id="jt-contact-form" data-contact-endpoint="<?php echo esc_url( rest_url( 'jt/v1/contact' ) ); ?>">
			<div class="jt-form-row">
				<label>Full Name *<input type="text" name="name" required placeholder="Ayesha Khan" /></label>
				<label>WhatsApp / Phone *<input type="tel" name="phone" required placeholder="<?php echo esc_attr( $c_phone ); ?>" /></label>
			</div>
			<div class="jt-form-row">
				<label>Email<input type="email" name="email" placeholder="<?php echo esc_attr( $c_email ); ?>" /></label>
				<label>Design Code / Subject *<input type="text" name="subject" required placeholder="e.g. AP-1512, D-6717" /></label>
			</div>
			<label>Message *<textarea name="message" rows="4" required placeholder="Ask about unstitched suits or delivery..."></textarea></label>
			<button type="submit" class="jt-btn jt-btn-gold">Send Message</button>
			<p class="jt-form-status" id="jt-contact-status" hidden style="color:#047857;font-weight:700;">Thank you! Your inquiry has been forwarded to <?php echo esc_html( $c_email ); ?>.</p>
		</form>
	</div>
</div>
