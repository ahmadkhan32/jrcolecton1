<?php
/**
 * Newsletter Subscription Section
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="jt-section" id="newsletter">
	<div class="jt-container">
		<div class="jt-newsletter-box">
			<div class="jt-newsletter-copy">
				<span class="jt-section-kicker jt-kicker-gold">Private List</span>
				<h2 class="jt-newsletter-title">Join the JT Collections Atelier List</h2>
				<p class="jt-newsletter-desc">Receive early previews for new Khadar, Lelan, and Dhank drops plus exclusive seasonal invitations.</p>
			</div>
			<form class="jt-newsletter-form" id="jt-newsletter-form">
				<label for="jt-newsletter-email" class="screen-reader-text">Email Address</label>
				<input type="email" id="jt-newsletter-email" name="email" placeholder="Enter your email address" required />
				<button type="submit" class="jt-btn jt-btn-gold">Subscribe</button>
			</form>
			<p class="jt-newsletter-feedback" id="jt-newsletter-feedback" aria-live="polite"></p>
		</div>
	</div>
</section>
