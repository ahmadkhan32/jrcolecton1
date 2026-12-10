<?php
/**
 * Single Blog Article Template (single.php)
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="jt-section">
		<div class="jt-container" style="max-width:820px;">
			<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="jt-link-arrow" style="display:inline-block;margin-bottom:16px;">&larr; Back to Blog</a>
			<span class="jt-section-kicker"><?php echo esc_html( get_the_date() ); ?></span>
			<h1 class="jt-page-title"><?php the_title(); ?></h1>
			<?php if ( has_post_thumbnail() ) : ?>
				<div style="margin:24px 0;border-radius:16px;overflow:hidden;border:1px solid var(--jt-border);">
					<?php the_post_thumbnail( 'large' ); ?>
				</div>
			<?php endif; ?>
			<div class="jt-prose-card" style="max-width:none;">
				<?php the_content(); ?>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
