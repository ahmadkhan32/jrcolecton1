<?php
/**
 * Template Name: JT Forgot Password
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
				<img src="<?php echo esc_url( JT_THEME_URI . '/assets/images/products/d-6739-khaddar-olive-gold.jpg' ); ?>" alt="JT Collections Khaddar" />
			</div>
			<div class="jt-auth-form-panel">
				<img src="<?php echo esc_url( function_exists( 'jt_get_brand_logo_url' ) ? jt_get_brand_logo_url() : ( JT_THEME_URI . '/assets/images/logo.png' ) ); ?>" alt="JT Collections — Your Identity, Our Design" class="jt-auth-brand-logo" />
				<span class="jt-section-kicker">Password Recovery</span>
				<h1 class="jt-page-title" style="font-size:2.1rem;">Forgot Password?</h1>
				<p style="font-size:13px;color:var(--jt-muted);margin:0 0 20px;">Enter your email address below and we will send reset instructions.</p>

				<form method="post" action="<?php echo esc_url( network_site_url( 'wp-login.php?action=lostpassword', 'login_post' ) ); ?>" class="jt-qb-form">
					<label>Username or Email Address *<input type="text" name="user_login" required placeholder="<?php echo esc_attr( $email ); ?>" /></label>
					<button type="submit" class="jt-btn jt-btn-gold jt-btn-block">Reset Password</button>
					<div style="text-align:center;margin-top:8px;">
						<a href="<?php echo esc_url( home_url( '/login/' ) ); ?>" style="font-size:12.5px;font-weight:700;color:var(--jt-primary);">&larr; Back to Login</a>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
