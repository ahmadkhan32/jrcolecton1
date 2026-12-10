<?php
/**
 * Template Name: JT Login & Register
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$email = get_theme_mod( 'jt_contact_email', 'tayyabjavaid71@gmail.com' );
?>
<section class="jt-section jt-section-ivory jt-has-corners">
	<?php echo jt_botanical_corner_svg( 'top-left', false ); ?>
	<?php echo jt_botanical_corner_svg( 'top-right', false ); ?>
	<div class="jt-container jt-rel-z" style="max-width:920px;">
		<div class="jt-auth-card">
			<div class="jt-auth-media">
				<img src="<?php echo esc_url( JT_THEME_URI . '/assets/images/products/aneelas-5b-dhanak-maroon.jpg' ); ?>" alt="JT Collections Unstitched" />
			</div>
			<div class="jt-auth-form-panel">
				<img src="<?php echo esc_url( function_exists( 'jt_get_brand_logo_url' ) ? jt_get_brand_logo_url() : ( JT_THEME_URI . '/assets/images/logo.png' ) ); ?>" alt="JT Collections — Your Identity, Our Design" class="jt-auth-brand-logo" />
				<span class="jt-section-kicker">Member Access</span>
				<h1 class="jt-page-title" style="font-size:2.1rem;">Welcome Back!</h1>
				<p style="font-size:13px;color:var(--jt-muted);margin:0 0 20px;">Sign in to your JT Collections account to manage orders &amp; addresses.</p>

				<form method="post" action="<?php echo esc_url( wp_login_url( home_url( '/my-account/' ) ) ); ?>" class="jt-qb-form">
					<label>Username or Email *<input type="text" name="log" required placeholder="<?php echo esc_attr( $email ); ?>" /></label>
					<label>Password *<input type="password" name="pwd" required placeholder="Enter password" /></label>
					<div style="display:flex;justify-content:space-between;align-items:center;font-size:12px;">
						<label style="display:inline-flex;align-items:center;gap:6px;text-transform:none;letter-spacing:0;"><input type="checkbox" name="rememberme" value="forever" style="width:auto;" /> Remember me</label>
						<a href="<?php echo esc_url( home_url( '/forgot-password/' ) ); ?>" style="color:var(--jt-gold-hover);font-weight:700;">Forgot password?</a>
					</div>
					<button type="submit" name="wp-submit" class="jt-btn jt-btn-gold jt-btn-block">Sign In</button>
				</form>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
