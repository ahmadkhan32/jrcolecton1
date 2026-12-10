<?php
/**
 * 404 Not Found Template — Matches Screen #12 Design
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="jt-section jt-section-ivory jt-has-corners" style="min-height:60vh;display:flex;align-items:center;">
	<?php echo jt_botanical_corner_svg( 'top-left', false ); ?>
	<?php echo jt_botanical_corner_svg( 'top-right', false ); ?>
	<div class="jt-container jt-rel-z" style="display:flex;justify-content:center;">
		<div class="jt-404-card">
			<div class="jt-404-icon">
				<svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path><path d="M3 6h18"></path><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
			</div>
			<span class="jt-section-kicker">Error 404</span>
			<h1 class="jt-page-title">Page Not Found</h1>
			<p class="jt-page-subtitle" style="margin:0 auto 24px;">
				The page or unstitched suit you are looking for might have been moved or is temporarily unavailable.
			</p>
			<div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="jt-btn jt-btn-gold">Back to Home</a>
				<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-btn jt-btn-outline">Browse Shop</a>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
