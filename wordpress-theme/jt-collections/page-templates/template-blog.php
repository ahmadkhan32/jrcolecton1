<?php
/**
 * Template Name: JT Blog Archive
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="jt-page-hero jt-has-corners">
	<?php echo jt_botanical_corner_svg( 'top-left', false ); ?>
	<?php echo jt_botanical_corner_svg( 'top-right', false ); ?>
	<div class="jt-container jt-rel-z" style="text-align:center;">
		<span class="jt-section-kicker">Fashion Tips &amp; Latest Trends</span>
		<h1 class="jt-page-title">Our Blog</h1>
		<p class="jt-page-subtitle" style="margin:0 auto;">Care guides, seasonal styling inspiration, and fabric spotlights for JT Collections.</p>
	</div>
</section>

<section class="jt-section">
	<div class="jt-container">
		<?php
		$blog_q = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 9 ) );
		if ( $blog_q->have_posts() ) :
			?>
			<div class="jt-grid-3">
				<?php
				while ( $blog_q->have_posts() ) :
					$blog_q->the_post();
					?>
					<article <?php post_class( 'jt-post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" class="jt-post-thumb"><?php the_post_thumbnail( 'medium_large' ); ?></a>
						<?php endif; ?>
						<div class="jt-post-body">
							<span class="jt-section-kicker" style="font-size:10px;"><?php echo esc_html( get_the_date() ); ?></span>
							<h2 class="jt-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<div class="jt-post-excerpt"><?php the_excerpt(); ?></div>
							<a href="<?php the_permalink(); ?>" class="jt-link-arrow">Read More &rarr;</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php
			wp_reset_postdata();
		else :
			get_template_part( 'page-templates/partials-blog-fallback' );
		endif;
		?>
	</div>
</section>
<?php
get_footer();
